<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <div class="rounded-xl bg-indigo-50 p-2.5 text-indigo-600">
                    <i class="bi bi-speedometer2 text-xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold leading-tight text-gray-900">Panel de control</h2>
                    <p class="mt-0.5 text-sm text-gray-500">{{ $club->name }} · Resumen de actividad del club</p>
                </div>
            </div>
            <a href="{{ route('gallery.manage.index') }}"
               class="inline-flex items-center justify-center rounded-xl bg-club-primary px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:opacity-90">
                <i class="bi bi-images mr-2"></i>Administrar galería
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <article class="club-admin-card rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-semibold text-slate-500">Deportistas activos</p>
                            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ number_format($activeStudentCount) }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ number_format($inactiveStudentCount) }} inactivos</p>
                        </div>
                        <span class="rounded-xl bg-blue-50 p-3 text-blue-600"><i class="bi bi-people-fill text-xl"></i></span>
                    </div>
                </article>

                <article class="club-admin-card rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-semibold text-slate-500">Nuevas inscripciones</p>
                            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ number_format($newStudentsThisMonth) }}</p>
                            <p class="mt-1 text-xs text-slate-500">Este mes</p>
                        </div>
                        <span class="rounded-xl bg-violet-50 p-3 text-violet-600"><i class="bi bi-person-plus-fill text-xl"></i></span>
                    </div>
                </article>

                @if($hasFinancial)
                    <article class="club-admin-card rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-semibold text-slate-500">Recaudo del mes</p>
                                <p class="mt-2 text-3xl font-extrabold text-slate-900">$ {{ number_format($monthlyRevenue, 0, ',', '.') }}</p>
                                <p class="mt-1 text-xs text-slate-500">Pagos registrados este mes</p>
                            </div>
                            <span class="rounded-xl bg-emerald-50 p-3 text-emerald-600"><i class="bi bi-cash-stack text-xl"></i></span>
                        </div>
                    </article>

                    <article class="club-admin-card rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-semibold text-slate-500">Mensualidades pendientes</p>
                                <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ number_format($pendingPaymentCount) }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ number_format($pendingVoucherCount) }} comprobantes por revisar</p>
                            </div>
                            <span class="rounded-xl bg-amber-50 p-3 text-amber-600"><i class="bi bi-receipt text-xl"></i></span>
                        </div>
                    </article>
                @endif

                @if($hasClasses)
                    <article class="club-admin-card rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-semibold text-slate-500">Asistencia del mes</p>
                                <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $attendanceRate }}%</p>
                                <p class="mt-1 text-xs text-slate-500">{{ number_format($attendancePresent) }} de {{ number_format($attendanceTotal) }} asistencias</p>
                            </div>
                            <span class="rounded-xl bg-cyan-50 p-3 text-cyan-600"><i class="bi bi-clipboard2-check-fill text-xl"></i></span>
                        </div>
                    </article>
                @endif

                @if($hasTournaments)
                    <article class="club-admin-card rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-semibold text-slate-500">Torneos registrados</p>
                                <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ number_format($tournamentCount) }}</p>
                                <p class="mt-1 text-xs text-slate-500">En el club</p>
                            </div>
                            <span class="rounded-xl bg-orange-50 p-3 text-orange-600"><i class="bi bi-trophy-fill text-xl"></i></span>
                        </div>
                    </article>
                @endif

                @if($hasInventory)
                    <article class="club-admin-card rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-semibold text-slate-500">Inventario</p>
                                <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ number_format($inventoryProductCount) }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ number_format($inventoryUnitCount) }} unidades disponibles</p>
                            </div>
                            <span class="rounded-xl bg-fuchsia-50 p-3 text-fuchsia-600"><i class="bi bi-box-seam-fill text-xl"></i></span>
                        </div>
                    </article>
                @endif
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                @if($hasFinancial)
                    <section class="club-admin-card rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                        <div class="mb-6 flex items-start justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-slate-900">Recaudo mensual</h3>
                                <p class="mt-1 text-sm text-slate-500">Ingresos registrados durante los últimos seis meses</p>
                            </div>
                            <span class="rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">COP</span>
                        </div>

                        <div class="flex h-56 items-end justify-around gap-3 border-b border-slate-100 px-2">
                            @foreach($paymentTrend as $month)
                                @php
                                    $barHeight = $month['amount'] > 0
                                        ? max(8, ($month['amount'] / $maxPaymentAmount) * 100)
                                        : 2;
                                @endphp
                                <div class="flex h-full min-w-0 flex-1 flex-col items-center justify-end gap-2">
                                    <span class="truncate text-[10px] font-semibold text-slate-500">
                                        {{ $month['amount'] > 0 ? '$' . number_format($month['amount'] / 1000, 0) . 'k' : '' }}
                                    </span>
                                    <div class="w-full max-w-12 rounded-t-lg bg-gradient-to-t from-indigo-600 to-blue-400 transition-all"
                                         style="height: {{ $barHeight }}%"></div>
                                    <span class="pb-2 text-xs font-semibold capitalize text-slate-500">{{ $month['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4 flex items-center justify-between">
                            <span class="text-sm text-slate-500">Total del mes actual</span>
                            <span class="text-lg font-extrabold text-slate-900">$ {{ number_format($monthlyRevenue, 0, ',', '.') }}</span>
                        </div>
                    </section>
                @endif

                <section class="club-admin-card rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                    <div class="mb-5">
                        <h3 class="text-lg font-bold text-slate-900">Deportistas por categoría</h3>
                        <p class="mt-1 text-sm text-slate-500">Distribución de deportistas activos</p>
                    </div>

                    @forelse($studentsByCategory as $category)
                        <div class="mb-4 last:mb-0">
                            <div class="mb-1.5 flex items-center justify-between gap-3 text-sm">
                                <span class="truncate font-semibold text-slate-700">{{ $category->Categoria }}</span>
                                <span class="shrink-0 font-bold text-slate-500">{{ number_format($category->total) }}</span>
                            </div>
                            <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-gradient-to-r from-blue-500 to-indigo-500"
                                     style="width: {{ max(5, ($category->total / $largestCategory) * 100) }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="rounded-xl bg-slate-50 px-4 py-8 text-center text-sm text-slate-500">
                            Aún no hay categorías para mostrar.
                        </p>
                    @endforelse
                </section>
            </div>

            @if($hasClasses || $hasFinancial)
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            @if($hasClasses)
                <section class="club-admin-card overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
                    <div class="flex flex-col gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">Próximas clases</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ number_format($upcomingScheduleCount) }} clases programadas en los próximos 7 días</p>
                        </div>
                        <a href="{{ route('schedules.index') }}" class="text-sm font-semibold text-club-primary hover:underline">
                            Ver horarios <i class="bi bi-arrow-right ml-1"></i>
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Fecha</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Horario</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Categoría</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Profesor</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Lugar</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($upcomingSchedules as $schedule)
                                    <tr>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-slate-800">{{ $schedule->date->format('d/m/Y') }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">{{ $schedule->category }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">{{ $schedule->teacher?->name ?? 'Sin asignar' }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">{{ $schedule->location ?: 'Sin lugar asignado' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-8 text-center text-sm text-slate-500">No hay clases próximas programadas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif

            @if($hasFinancial)
                <section class="club-admin-card overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">Pagos recientes</h3>
                            <p class="mt-1 text-sm text-slate-500">Últimos recaudos registrados en el club</p>
                        </div>
                        <a href="{{ route('payments.index') }}" class="text-sm font-semibold text-club-primary hover:underline">
                            Ver mensualidades <i class="bi bi-arrow-right ml-1"></i>
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Deportista</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Fecha</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Periodo</th>
                                    <th class="px-6 py-3 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Valor</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($recentPayments as $payment)
                                    <tr>
                                        <td class="px-6 py-4 text-sm font-semibold text-slate-800">{{ $payment->student?->nomDeportista ?? 'Deportista no disponible' }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">{{ $payment->paid_at?->format('d/m/Y') ?? 'Sin fecha' }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">{{ str_pad((string) $payment->month, 2, '0', STR_PAD_LEFT) }}/{{ $payment->year }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-bold text-slate-800">$ {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-8 text-center text-sm text-slate-500">Aún no hay pagos registrados.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif
            </div>
            @endif

            <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <a href="{{ route('students.index') }}" class="club-admin-card flex items-center gap-3 rounded-xl border border-slate-100 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <span class="rounded-lg bg-blue-50 p-2.5 text-blue-600"><i class="bi bi-people-fill"></i></span>
                    <span class="text-sm font-bold text-slate-700">Gestionar deportistas</span>
                </a>
                @if($hasFinancial)
                    <a href="{{ route('payments.index') }}" class="club-admin-card flex items-center gap-3 rounded-xl border border-slate-100 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <span class="rounded-lg bg-emerald-50 p-2.5 text-emerald-600"><i class="bi bi-cash-stack"></i></span>
                        <span class="text-sm font-bold text-slate-700">Gestionar mensualidades</span>
                    </a>
                @endif
                @if($hasClasses)
                    <a href="{{ route('schedules.index') }}" class="club-admin-card flex items-center gap-3 rounded-xl border border-slate-100 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <span class="rounded-lg bg-cyan-50 p-2.5 text-cyan-600"><i class="bi bi-calendar-week-fill"></i></span>
                        <span class="text-sm font-bold text-slate-700">Gestionar horarios</span>
                    </a>
                @endif
                @if($hasInventory)
                    <a href="{{ route('products.index') }}" class="club-admin-card flex items-center gap-3 rounded-xl border border-slate-100 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <span class="rounded-lg bg-fuchsia-50 p-2.5 text-fuchsia-600"><i class="bi bi-box-seam-fill"></i></span>
                        <span class="text-sm font-bold text-slate-700">Gestionar inventario</span>
                    </a>
                @endif
                @if($hasTournaments)
                    <a href="{{ route('tournaments.index') }}" class="club-admin-card flex items-center gap-3 rounded-xl border border-slate-100 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <span class="rounded-lg bg-orange-50 p-2.5 text-orange-600"><i class="bi bi-trophy-fill"></i></span>
                        <span class="text-sm font-bold text-slate-700">Gestionar torneos</span>
                    </a>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
