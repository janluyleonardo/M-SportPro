<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StorePaymentRequest;
use App\Models\Payment;
use App\Models\Student;
use App\Models\AttendanceSlot;
use App\Models\PsychologicalEvaluation;
use App\Services\CustomLogger;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $user = auth()->user();
        $pendingVouchersCount = Payment::whereNotNull('voucher')
            ->where('voucher_status', 'pending')
            ->count();

        // Seguridad y UX: Si no es Admin, SubAdmin ni Profesor, manejar redirección directa
        if (!$user->hasRole(['Admin', 'SubAdmin', 'Profesor'])) {
            $doc = $user->documento_deportista;

            if (!$doc) {
                return view('payments.index', [
                    'students' => Student::where('id', 0)->paginate(6),
                    'search' => $search,
                    'error_message' => 'Tu cuenta no tiene un número de documento vinculado. Contacta al administrador.'
                ]);
            }

            $student = Student::where('numDocumento', $doc)->first();

            if (!$student) {
                return view('payments.index', [
                    'students' => Student::where('id', 0)->paginate(6),
                    'search' => $search,
                    'error_message' => "No se encontró ningún deportista con el documento $doc. Verifica la información con el club."
                ]);
            }

            // Si existe, lo llevamos directo a su línea de tiempo
            return redirect()->route('payments.show', $student->id);
        }

        $query = Student::query();
        // (El resto de la lógica para Admin/Profesor sigue igual...)
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nomDeportista', 'LIKE', "%$search%")
                  ->orWhere('numDocumento', 'LIKE', "%$search%");
            });
        }

        $students = $query->orderBy('nomDeportista', 'asc')->paginate(6);
        $students->getCollection()->each->updateBalance();

        return view('payments.index', compact('students', 'search', 'pendingVouchersCount'));
    }

    public function pendingVouchers()
    {
        $payments = Payment::with('student')
            ->whereNotNull('voucher')
            ->where('voucher_status', 'pending')
            ->orderBy('created_at')
            ->paginate(10);

        return view('payments.pending-vouchers', compact('payments'));
    }

    public function show(Student $student)
    {
        $user = auth()->user();

        // Seguridad: Si no es Admin, SubAdmin ni Profesor, verificar que sea su registro vinculado
        if (!$user->hasRole(['Admin', 'SubAdmin', 'Profesor'])) {
            if ((string)$user->documento_deportista !== (string)$student->numDocumento) {
                abort(403, 'No tienes permiso para ver esta información.');
            }
        }

        $payments = $student->payments()->with('user')->orderBy('year', 'desc')->orderBy('month', 'desc')->get();
        $student->updateBalance();
        $monthStatuses = $student->getPaymentStatusByMonth();
        $attendanceSlots = $student->attendanceSlots;
        $sharedPsychologicalConclusionsByMonth = collect();
        if ($user->hasRole('Padre')) {
            $sharedPsychologicalConclusionsByMonth = PsychologicalEvaluation::query()
                ->where('student_id', $student->id)
                ->where('share_conclusion_with_parent', true)
                ->whereNotNull('conclusions')
                ->where('conclusions', '!=', '')
                ->get()
                ->sortByDesc('evaluated_on')
                ->groupBy(fn (PsychologicalEvaluation $evaluation) => $evaluation->evaluated_on->format('Y-m'));
        }

        return view('payments.show', compact(
            'student',
            'payments',
            'monthStatuses',
            'attendanceSlots',
            'sharedPsychologicalConclusionsByMonth'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function store(StorePaymentRequest $request)
    {
        $validated = $request->validated();

        // Si se exonera el recargo, la observación es obligatoria
        if ($request->boolean('waive_late_fee') && empty($request->notes)) {
            return back()->withInput()->with('error', 'La observación es obligatoria al exonerar el pago tardío.');
        }

        // Si viene una fecha manual, la parseamos y le ponemos la hora actual
        // Si no viene fecha, usamos el momento exacto (ahora)
        $paidAt = $request->paid_at
            ? \Carbon\Carbon::parse($request->paid_at)->setTimeFrom(now())
            : now();

        $validated['status']        = 'paid';
        $validated['paid_at']       = $paidAt;
        $validated['user_id']       = auth()->id();
        $validated['waive_late_fee'] = $request->boolean('waive_late_fee');

        try {
            $payment = Payment::create($validated);

            // Registrar ingreso en Tesorería
            \App\Models\Transaction::create([
                'type'        => 'income',
                'category'    => 'monthly_payment',
                'amount'      => $payment->amount,
                'date'        => now()->format('Y-m-d'),
                'description' => "Pago manual mensualidad {$payment->month}/{$payment->year} - {$payment->student->nomDeportista}" .
                                 ($payment->waive_late_fee ? ' [PAGO TARDÍO EXONERADO]' : ''),
                'student_id'  => $payment->student_id,
                'reference_id' => $payment->id,
            ]);

            $student = Student::find($validated['student_id']);
            $student->updateBalance();

            return redirect()->route('payments.show', $validated['student_id'])
                ->with('success', 'Pago registrado y contabilizado en tesorería.');
        } catch (\Throwable $th) {
            CustomLogger::logException($th);
            return back()->withInput()->with('error', 'No se pudo registrar el pago: ' . $th->getMessage());
        }
    }
    public function update(Request $request, $id)
    {
        if ($request->has('increment_classes')) {
            try {
                $slot = AttendanceSlot::findOrFail($id);
                if ($slot->classes_used < $slot->classes_allowed) {
                    $slot->increment('classes_used');
                    return back()->with('success', 'Asistencia registrada correctamente.');
                }
                return back()->with('error', 'El estudiante ya cumplió sus clases de este mes.');
            } catch (\Throwable $th) {
                CustomLogger::logException($th);
                return back()->with('error', 'No se pudo registrar la asistencia: ' . $th->getMessage());
            }
        }

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payment $payment)
    {
        try {
            $studentId = $payment->student_id;
            $payment->delete();
            Student::find($studentId)->updateBalance();
            return back()->with('success', 'Pago eliminado correctamente.');
        } catch (\Throwable $th) {
            CustomLogger::logException($th);
            return back()->with('error', 'No se pudo eliminar el pago: ' . $th->getMessage());
        }
    }

    public function uploadVoucher(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'month' => 'required|integer',
            'year' => 'required|integer',
            'amount' => 'required|numeric',
            'voucher' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        try {
            $file = $request->file('voucher');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('vouchers'), $filename);

            Payment::create([
                'student_id' => $request->student_id,
                'month' => $request->month,
                'year' => $request->year,
                'amount' => $request->amount,
                'status' => 'pending',
                'voucher' => 'vouchers/' . $filename,
                'voucher_status' => 'pending',
                'notes' => $request->notes,
                'user_id' => auth()->id(),
                'paid_at' => null,
                'classes_available' => 8,
                'classes_used' => 0,
            ]);

            return back()->with('success', 'Comprobante subido correctamente. Pendiente de verificación por el administrador.');
        } catch (\Throwable $th) {
            CustomLogger::logException($th);
            return back()->withInput()->with('error', 'No se pudo subir el comprobante: ' . $th->getMessage());
        }
    }

    public function verifyVoucher(Payment $payment)
    {
        try {
            $payment->update([
                'status' => 'paid',
                'voucher_status' => 'approved',
                'paid_at' => now(),
            ]);

            // Registrar ingreso en Tesorería
            \App\Models\Transaction::create([
                'type' => 'income',
                'category' => 'monthly_payment',
                'amount' => $payment->amount,
                'date' => now()->format('Y-m-d'),
                'description' => "Mensualidad {$payment->month}/{$payment->year} - {$payment->student->nomDeportista}",
                'student_id' => $payment->student_id,
                'reference_id' => $payment->id,
            ]);

            $payment->student->updateBalance();

            return back()->with('success', 'Pago verificado y registrado en tesorería.');
        } catch (\Throwable $th) {
            CustomLogger::logException($th);
            return back()->with('error', 'No se pudo verificar el pago: ' . $th->getMessage());
        }
    }

    public function rejectVoucher(Request $request, Payment $payment)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:255',
        ]);

        try {
            $payment->update([
                'voucher_status' => 'rejected',
                'rejection_reason' => $request->rejection_reason,
            ]);

            return back()->with('warning', 'Comprobante rechazado.');
        } catch (\Throwable $th) {
            CustomLogger::logException($th);
            return back()->with('error', 'No se pudo rechazar el comprobante: ' . $th->getMessage());
        }
    }
}
