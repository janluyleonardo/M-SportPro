<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\ClassSchedule;
use App\Models\Club;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Student;
use App\Models\Tournament;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ClubDashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        abort_unless($user && $user->hasRole('Admin') && !$user->is_super_admin && $user->club_id, 403);

        $club = Club::with('modules')->findOrFail($user->club_id);
        $moduleSlugs = $club->modules
            ->where('is_active', true)
            ->pluck('slug')
            ->all();
        $hasFinancial = in_array('financial', $moduleSlugs, true);
        $hasClasses = in_array('classes', $moduleSlugs, true);
        $hasTournaments = in_array('tournaments', $moduleSlugs, true);
        $hasInventory = in_array('inventory', $moduleSlugs, true);

        $today = now();
        $monthStart = $today->copy()->startOfMonth();
        $activeStudentQuery = Student::query()
            ->where('club_id', $club->id)
            ->active();

        $activeStudentCount = (clone $activeStudentQuery)->count();
        $inactiveStudentCount = Student::query()
            ->where('club_id', $club->id)
            ->where('activo', false)
            ->count();
        $newStudentsThisMonth = Student::query()
            ->where('club_id', $club->id)
            ->active()
            ->whereBetween('fechaInscripcion', [$monthStart->toDateString(), $today->toDateString()])
            ->count();
        $studentsByCategory = (clone $activeStudentQuery)
            ->whereNotNull('Categoria')
            ->where('Categoria', '!=', '')
            ->select('Categoria', DB::raw('COUNT(*) as total'))
            ->groupBy('Categoria')
            ->orderByDesc('total')
            ->limit(6)
            ->get();
        $largestCategory = max(1, (int) $studentsByCategory->max('total'));

        $paymentTrend = collect();
        $monthlyRevenue = 0;
        $maxPaymentAmount = 1;
        $pendingPaymentCount = 0;
        $pendingVoucherCount = 0;
        $recentPayments = collect();

        if ($hasFinancial) {
            $periods = collect(range(5, 0))
                ->map(fn (int $monthsAgo) => $monthStart->copy()->subMonths($monthsAgo));
            $paidPayments = Payment::query()
                ->where('club_id', $club->id)
                ->where('status', 'paid')
                ->whereNotNull('paid_at')
                ->whereBetween('paid_at', [$periods->first(), $today])
                ->get(['amount', 'paid_at']);
            $revenueByMonth = $paidPayments
                ->groupBy(fn (Payment $payment) => $payment->paid_at->format('Y-m'))
                ->map(fn ($payments) => (float) $payments->sum('amount'));
            $paymentTrend = $periods
                ->map(fn (Carbon $period) => [
                    'key' => $period->format('Y-m'),
                    'label' => $period->copy()->locale('es')->translatedFormat('M'),
                    'amount' => $revenueByMonth->get($period->format('Y-m'), 0),
                ])
                ->values();
            $monthlyRevenue = $revenueByMonth->get($monthStart->format('Y-m'), 0);
            $maxPaymentAmount = max(1, (float) $paymentTrend->max('amount'));
            $pendingPaymentCount = Payment::query()
                ->where('club_id', $club->id)
                ->where('status', 'pending')
                ->count();
            $pendingVoucherCount = Payment::query()
                ->where('club_id', $club->id)
                ->whereNotNull('voucher')
                ->where('voucher_status', 'pending')
                ->count();
            $recentPayments = Payment::query()
                ->with('student')
                ->where('club_id', $club->id)
                ->where('status', 'paid')
                ->orderByDesc('paid_at')
                ->limit(5)
                ->get();
        }

        $attendanceTotal = 0;
        $attendancePresent = 0;
        $attendanceRate = 0;
        $upcomingSchedules = collect();
        $upcomingScheduleCount = 0;

        if ($hasClasses) {
            $attendanceQuery = Attendance::query()
                ->whereBetween('date', [$monthStart->toDateString(), $today->toDateString()])
                ->whereHas('classSchedule', fn ($query) => $query->where('club_id', $club->id));
            $attendanceTotal = (clone $attendanceQuery)->count();
            $attendancePresent = (clone $attendanceQuery)->where('status', 'present')->count();
            $attendanceRate = $attendanceTotal > 0
                ? (int) round($attendancePresent * 100 / $attendanceTotal)
                : 0;
            $upcomingSchedules = ClassSchedule::query()
                ->with('teacher')
                ->where('club_id', $club->id)
                ->where('active', true)
                ->whereDate('date', '>=', $today->toDateString())
                ->orderBy('date')
                ->orderBy('start_time')
                ->limit(6)
                ->get();
            $upcomingScheduleCount = ClassSchedule::query()
                ->where('club_id', $club->id)
                ->where('active', true)
                ->whereBetween('date', [$today->toDateString(), $today->copy()->addDays(7)->toDateString()])
                ->count();
        }

        $tournamentCount = $hasTournaments
            ? Tournament::query()->where('club_id', $club->id)->count()
            : 0;
        $inventoryProductCount = $hasInventory
            ? Product::query()->where('club_id', $club->id)->count()
            : 0;
        $inventoryUnitCount = $hasInventory
            ? (int) Product::query()->where('club_id', $club->id)->sum('stock')
            : 0;

        return view('dashboard.club-admin', compact(
            'club',
            'hasFinancial',
            'hasClasses',
            'hasTournaments',
            'hasInventory',
            'activeStudentCount',
            'inactiveStudentCount',
            'newStudentsThisMonth',
            'studentsByCategory',
            'largestCategory',
            'paymentTrend',
            'monthlyRevenue',
            'maxPaymentAmount',
            'pendingPaymentCount',
            'pendingVoucherCount',
            'recentPayments',
            'attendanceTotal',
            'attendancePresent',
            'attendanceRate',
            'upcomingSchedules',
            'upcomingScheduleCount',
            'tournamentCount',
            'inventoryProductCount',
            'inventoryUnitCount'
        ));
    }
}
