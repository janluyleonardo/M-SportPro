<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        (function () {
            try {
                const storedTheme = localStorage.getItem('msp-theme');
                const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                const theme = storedTheme ? storedTheme : (prefersDark ? 'dark' : 'light');
                document.documentElement.setAttribute('data-theme', theme);
            } catch (error) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>

    <title>{{ config('app.name', 'Jackeline F.S.') }}</title>

    <!-- Favicon -->
    @php
        $faviconUrl = asset('images/logo/LOGO.png');
        if (auth()->check() && !auth()->user()->is_super_admin && auth()->user()->club && auth()->user()->club->logo) {
            $faviconUrl = asset(auth()->user()->club->logo);
        }
    @endphp
    <link rel="icon" href="{{ $faviconUrl . '?v=' . now()->format('H.s') }}" type="image/png">


    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Dynamic Club Colors -->
    @php
        $clubPrimary = auth()->check() && auth()->user()->club && auth()->user()->club->primary_color
            ? auth()->user()->club->primary_color
            : (env('CLUB_COLOR_PRIMARY') ?: 'rgb(' . trim(env('CLUB_COLOR_PRIMARY_RGB', '0, 74, 173')) . ')');

        $clubSecondary = auth()->check() && auth()->user()->club && auth()->user()->club->secondary_color
            ? auth()->user()->club->secondary_color
            : (env('CLUB_COLOR_SECONDARY') ?: 'rgb(' . trim(env('CLUB_COLOR_SECONDARY_RGB', '255, 222, 89')) . ')');
    @endphp

    <style>
        :root {
            --club-primary: {{ $clubPrimary }};
            --club-secondary: {{ $clubSecondary }};
        }

        html:not([data-theme='dark']) .text-gray-200,
        html:not([data-theme='dark']) .text-gray-300,
        html:not([data-theme='dark']) .text-gray-400,
        html:not([data-theme='dark']) .text-slate-200,
        html:not([data-theme='dark']) .text-slate-300,
        html:not([data-theme='dark']) .text-slate-400,
        html:not([data-theme='dark']) .text-zinc-200,
        html:not([data-theme='dark']) .text-zinc-300,
        html:not([data-theme='dark']) .text-zinc-400,
        html:not([data-theme='dark']) .text-neutral-200,
        html:not([data-theme='dark']) .text-neutral-300,
        html:not([data-theme='dark']) .text-neutral-400 {
            color: #475569 !important;
        }

        html[data-theme='dark'] {
            color-scheme: dark;
        }

        html[data-theme='dark'] body {
            background-color: #0b1220;
            color: #e5e7eb;
        }

        html[data-theme='dark'] .bg-white,
        html[data-theme='dark'] .bg-gray-50,
        html[data-theme='dark'] .bg-gray-100,
        html[data-theme='dark'] .bg-gray-200,
        html[data-theme='dark'] .bg-indigo-50,
        html[data-theme='dark'] .bg-slate-50,
        html[data-theme='dark'] .bg-slate-100,
        html[data-theme='dark'] .bg-slate-200,
        html[data-theme='dark'] .bg-slate-300,
        html[data-theme='dark'] .bg-zinc-50,
        html[data-theme='dark'] .bg-neutral-50,
        html[data-theme='dark'] [class*='bg-white'],
        html[data-theme='dark'] [class*='bg-gray-'],
        html[data-theme='dark'] [class*='bg-slate-'],
        html[data-theme='dark'] [class*='bg-zinc-'],
        html[data-theme='dark'] [class*='bg-neutral-'] {
            background-color: #111827 !important;
        }

        html[data-theme='dark'] [class*='bg-gradient-to-'][class~='from-gray-50'][class~='to-white'],
        html[data-theme='dark'] [class*='bg-gradient-to-'][class~='from-blue-50'][class~='to-white'] {
            background-color: #111827 !important;
            background-image: none !important;
        }

        html[data-theme='dark'] .calendar-days-grid {
            background-color: #475569 !important;
        }

        html[data-theme='dark'] .text-gray-950,
        html[data-theme='dark'] .text-gray-900,
        html[data-theme='dark'] .text-gray-800,
        html[data-theme='dark'] .text-gray-700,
        html[data-theme='dark'] .text-gray-600,
        html[data-theme='dark'] .text-gray-500,
        html[data-theme='dark'] .text-gray-400,
        html[data-theme='dark'] .text-slate-900,
        html[data-theme='dark'] .text-slate-800,
        html[data-theme='dark'] .text-slate-700,
        html[data-theme='dark'] .text-slate-600,
        html[data-theme='dark'] .text-slate-500,
        html[data-theme='dark'] .text-slate-400,
        html[data-theme='dark'] .text-slate-300,
        html[data-theme='dark'] .text-zinc-900,
        html[data-theme='dark'] .text-zinc-800,
        html[data-theme='dark'] .text-zinc-700,
        html[data-theme='dark'] .text-zinc-600,
        html[data-theme='dark'] .text-zinc-500,
        html[data-theme='dark'] .text-zinc-400,
        html[data-theme='dark'] .text-neutral-900,
        html[data-theme='dark'] .text-neutral-800,
        html[data-theme='dark'] .text-neutral-700,
        html[data-theme='dark'] .text-neutral-600,
        html[data-theme='dark'] .text-neutral-500,
        html[data-theme='dark'] .text-neutral-400 {
            color: #f8fafc !important;
        }

        html[data-theme='dark'] .text-gray-500,
        html[data-theme='dark'] .text-gray-400,
        html[data-theme='dark'] .text-slate-500,
        html[data-theme='dark'] .text-slate-400,
        html[data-theme='dark'] .text-slate-300,
        html[data-theme='dark'] .text-zinc-500,
        html[data-theme='dark'] .text-zinc-400,
        html[data-theme='dark'] .text-neutral-500,
        html[data-theme='dark'] .text-neutral-400 {
            color: #cbd5e1 !important;
        }

        html[data-theme='dark'] .border-gray-100,
        html[data-theme='dark'] .border-gray-200,
        html[data-theme='dark'] .border-gray-300,
        html[data-theme='dark'] .border-slate-200,
        html[data-theme='dark'] .border-slate-300,
        html[data-theme='dark'] .border-slate-400,
        html[data-theme='dark'] .border-slate-500,
        html[data-theme='dark'] [class*='border-gray-'],
        html[data-theme='dark'] [class*='border-slate-'],
        html[data-theme='dark'] [class*='border-zinc-'],
        html[data-theme='dark'] [class*='border-neutral-'] {
            border-color: rgba(148, 163, 184, 0.35) !important;
        }

        html[data-theme='dark'] input,
        html[data-theme='dark'] textarea,
        html[data-theme='dark'] select {
            background-color: #0f172a !important;
            color: #f8fafc !important;
            border-color: rgba(148, 163, 184, 0.35) !important;
        }

        html[data-theme='dark'] input::placeholder,
        html[data-theme='dark'] textarea::placeholder {
            color: #94a3b8 !important;
        }

        html[data-theme='dark'] .shadow-sm,
        html[data-theme='dark'] .shadow-md,
        html[data-theme='dark'] .shadow-lg,
        html[data-theme='dark'] .shadow-xl {
            box-shadow: 0 0 0 1px rgba(148, 163, 184, 0.12) !important;
        }

        html[data-theme='dark'] nav {
            background-color: #0f172a !important;
            border-color: rgba(148, 163, 184, 0.35) !important;
        }

        html[data-theme='dark'] header {
            background-color: #0f172a !important;
            border-color: rgba(148, 163, 184, 0.35) !important;
        }

        html[data-theme='dark'] nav .text-gray-900,
        html[data-theme='dark'] nav .text-gray-800,
        html[data-theme='dark'] nav .text-gray-700,
        html[data-theme='dark'] nav .text-gray-600,
        html[data-theme='dark'] nav .text-gray-500,
        html[data-theme='dark'] nav .text-gray-400,
        html[data-theme='dark'] nav .text-gray-300 {
            color: #f8fafc !important;
        }

        html[data-theme='dark'] nav .text-gray-500,
        html[data-theme='dark'] nav .text-gray-400 {
            color: #cbd5e1 !important;
        }

        html[data-theme='dark'] nav a.bg-yellow-50.text-gray-900,
        html[data-theme='dark'] nav a.bg-yellow-50.text-gray-900 .text-gray-900 {
            color: #111827 !important;
        }

        html[data-theme='dark'] nav .rounded-full.bg-club-secondary.text-gray-900 {
            color: #111827 !important;
        }

        html[data-theme='dark'] #toast-container .toast-message {
            color: #374151 !important;
        }

        html[data-theme='dark'] #toast-container .toast-close {
            color: #64748b !important;
        }

        .theme-toggle-button {
            background: rgba(255, 255, 255, 0.92);
            border-color: rgba(148, 163, 184, 0.35);
            color: #475569;
        }

        .theme-toggle-button:hover {
            color: #0f172a;
        }

        .theme-version-badge {
            background: rgba(255, 255, 255, 0.9);
            color: #1f2937;
            border-color: rgba(148, 163, 184, 0.35);
        }

        html[data-theme='dark'] .theme-toggle-button {
            background: rgba(15, 23, 42, 0.85);
            border-color: rgba(148, 163, 184, 0.4);
            color: #f8fafc;
        }

        html[data-theme='dark'] .theme-toggle-button:hover {
            color: #ffffff;
        }

        html[data-theme='dark'] .theme-version-badge {
            background: rgba(15, 23, 42, 0.85);
            color: #f8fafc;
            border-color: rgba(148, 163, 184, 0.4);
        }

        html[data-theme='dark'] .primary-action-button {
            background-color: #334155 !important;
            border-color: #64748b !important;
            color: #f8fafc !important;
        }

        html[data-theme='dark'] .primary-action-button:hover,
        html[data-theme='dark'] .primary-action-button:focus {
            background-color: #475569 !important;
        }

        html[data-theme='dark'] .primary-action-button:active {
            background-color: #1f2937 !important;
        }

        html[data-theme='dark'] .header-back-button {
            background-color: #334155 !important;
            border: 1px solid #64748b !important;
            color: #f8fafc !important;
        }

        html[data-theme='dark'] .header-back-button:hover,
        html[data-theme='dark'] .header-back-button:focus-visible {
            background-color: #475569 !important;
        }

        [x-cloak] {
            display: none !important;
        }

        .bg-club-primary {
            background-color: var(--club-primary);
        }

        .bg-club-secondary {
            background-color: var(--club-secondary);
        }

        .text-club-primary {
            color: var(--club-primary);
        }

        .club-admin-link {
            color: #1d4ed8 !important;
        }

        html[data-theme='dark'] .club-admin-link {
            color: #93c5fd !important;
        }

        html[data-theme='dark'] .club-admin-dashboard-icon {
            background-color: #312e81 !important;
            color: #c7d2fe !important;
        }

        .border-club-primary {
            border-color: var(--club-primary);
        }

        .gradient-club {
            background: linear-gradient(135deg, var(--club-primary) 0%, var(--club-secondary) 100%);
        }

        /* Toast animations */
        @keyframes toast-in {
            from {
                opacity: 0;
                transform: translateX(100%) scale(0.95);
            }

            to {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
        }

        @keyframes toast-out {
            from {
                opacity: 1;
                transform: translateX(0) scale(1);
                max-height: 100px;
                margin-bottom: 0.75rem;
            }

            to {
                opacity: 0;
                transform: translateX(100%) scale(0.95);
                max-height: 0;
                margin-bottom: 0;
            }
        }

        @keyframes progress-bar {
            from {
                width: 100%;
            }

            to {
                width: 0%;
            }
        }

        .toast-enter {
            animation: toast-in 0.35s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }

        .toast-leave {
            animation: toast-out 0.3s ease-in forwards;
        }

        .toast-progress {
            animation: progress-bar 8s linear forwards;
        }
    </style>
</head>

<body class="font-sans antialiased text-gray-900 bg-gray-50">
    <!-- Global Page Loader -->
    <div id="global-loader"
        class="fixed inset-0 z-[10000] flex items-center justify-center bg-white/60 backdrop-blur-sm transition-opacity duration-300 pointer-events-none opacity-0">
        <div class="flex flex-col items-center">
            <div class="relative w-16 h-16">
                <div class="absolute inset-0 border-4 border-club-primary/20 rounded-full"></div>
                <div
                    class="absolute inset-0 border-4 border-club-primary rounded-full border-t-transparent animate-spin">
                </div>
            </div>
            <p class="mt-4 text-[10px] font-black text-gray-700 tracking-[0.2em] uppercase animate-pulse">Cargando...
            </p>
        </div>
    </div>

    <div class="min-h-screen flex flex-col">
        @include('layouts.navigation')

        <!-- Page Heading -->
        @isset($header)
            <header class="bg-white shadow-sm border-b border-gray-100">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                    <div>
                        {{ $header }}
                    </div>
                    <div class="flex items-center gap-2">
                        <button
                            id="theme-toggle"
                            type="button"
                            class="theme-toggle-button inline-flex items-center justify-center h-8 w-8 rounded-full border transition-colors"
                            aria-label="Cambiar tema"
                            title="Cambiar tema"
                        >
                            <i id="theme-toggle-icon" class="bi bi-moon-stars-fill text-sm"></i>
                        </button>

                        <span class="theme-version-badge inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border">
                            v{{ config('app.version') }}
                        </span>
                    </div>
                </div>
            </header>
        @endisset

        <main class="flex-1">
            {{ $slot }}
        </main>

        <x-footer-main />
    </div>

    <script>
        (function () {
            const root = document.documentElement;
            const button = document.getElementById('theme-toggle');
            const icon = document.getElementById('theme-toggle-icon');

            function applyTheme(theme) {
                root.setAttribute('data-theme', theme);
                localStorage.setItem('msp-theme', theme);

                if (icon) {
                    icon.classList.remove('bi-moon-stars-fill', 'bi-sun-fill');
                    icon.classList.add(theme === 'dark' ? 'bi-sun-fill' : 'bi-moon-stars-fill');
                }

                if (button) {
                    button.setAttribute('aria-label', theme === 'dark' ? 'Cambiar a tema claro' : 'Cambiar a tema oscuro');
                    button.setAttribute('title', theme === 'dark' ? 'Cambiar a tema claro' : 'Cambiar a tema oscuro');
                }
            }

            const initialTheme = root.getAttribute('data-theme') || 'light';
            applyTheme(initialTheme);

            if (button) {
                button.addEventListener('click', function () {
                    const nextTheme = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                    applyTheme(nextTheme);
                });
            }
        })();
    </script>

    <!-- ── Toast Notification System ──────────────────────────────── -->
    <div id="toast-container" x-data="{
                toasts: [],
                add(toast) {
                    const id = Date.now();
                    this.toasts.push({ id, ...toast, leaving: false });
                    setTimeout(() => this.remove(id), 8000);
                },
                remove(id) {
                    const t = this.toasts.find(t => t.id === id);
                    if (t) {
                        t.leaving = true;
                        setTimeout(() => { this.toasts = this.toasts.filter(t => t.id !== id); }, 300);
                    }
                }
            }" x-init="
                @if(session('success'))
                    add({ type: 'success', message: @js(session('success')) });
                @endif
                @if(session('error'))
                    add({ type: 'error', message: @js(session('error')) });
                @endif
                @if(session('warning'))
                    add({ type: 'warning', message: @js(session('warning')) });
                @endif
                @if($errors->any())
                    add({ type: 'error', message: @js($errors->first()) });
                @endif
            " @toast-notify.window="add($event.detail)"
        class="fixed bottom-6 right-6 z-[9999] flex flex-col items-end space-y-3 pointer-events-none"
        style="min-width: 0;">
        <template x-for="toast in toasts" :key="toast.id">
            <div :class="toast.leaving ? 'toast-leave' : 'toast-enter'"
                class="pointer-events-auto w-80 rounded-2xl shadow-2xl overflow-hidden" :style="
                        toast.type === 'success' ? 'background:#fff; border: 1.5px solid #bbf7d0;' :
                        toast.type === 'error'   ? 'background:#fff; border: 1.5px solid #fecaca;' :
                                                   'background:#fff; border: 1.5px solid #fde68a;'
                    ">
                <div class="flex items-start p-4 gap-3">
                    <!-- Icono -->
                    <div class="flex-shrink-0 w-9 h-9 rounded-xl flex items-center justify-center" :class="
                                 toast.type === 'success' ? 'bg-green-100 text-green-600' :
                                 toast.type === 'error'   ? 'bg-red-100 text-red-500' :
                                                            'bg-yellow-100 text-yellow-600'
                             ">
                        <i class="text-base" :class="
                                   toast.type === 'success' ? 'bi bi-check-circle-fill' :
                                   toast.type === 'error'   ? 'bi bi-x-circle-fill' :
                                                              'bi bi-exclamation-triangle-fill'
                               "></i>
                    </div>

                    <!-- Mensaje -->
                    <div class="flex-1 pt-0.5">
                        <p class="text-xs font-black uppercase tracking-widest mb-0.5" :class="
                                   toast.type === 'success' ? 'text-green-700' :
                                   toast.type === 'error'   ? 'text-red-600' :
                                                              'text-yellow-700'
                               " x-text="
                                   toast.type === 'success' ? '¡Éxito!' :
                                   toast.type === 'error'   ? 'Error' :
                                                              'Atención'
                               "></p>
                        <p class="toast-message text-sm font-medium text-gray-700 leading-snug" x-text="toast.message"></p>
                    </div>

                    <!-- Cerrar -->
                    <button @click="remove(toast.id)"
                        class="toast-close flex-shrink-0 text-gray-300 hover:text-gray-500 transition-colors mt-0.5">
                        <i class="bi bi-x-lg text-sm"></i>
                    </button>
                </div>

                <!-- Barra de progreso -->
                <div class="h-1 w-full" :class="
                             toast.type === 'success' ? 'bg-green-50' :
                             toast.type === 'error'   ? 'bg-red-50' :
                                                        'bg-yellow-50'
                         ">
                    <div class="h-full toast-progress rounded-full" :class="
                                 toast.type === 'success' ? 'bg-green-400' :
                                 toast.type === 'error'   ? 'bg-red-400' :
                                                            'bg-yellow-400'
                             "></div>
                </div>
            </div>
        </template>
    </div>
    <!-- ── Confirm Dialog (reemplaza confirm() nativo) ─────────── -->
    <div id="confirm-dialog" x-data="{
                show: false,
                title: '',
                message: '',
                type: 'danger',
                formToSubmit: null,
                callbackFn: null,
                open(opts) {
                    this.title   = opts.title   || '¿Estás seguro?';
                    this.message = opts.message  || 'Esta acción no se puede deshacer.';
                    this.type    = opts.type     || 'danger';
                    this.formToSubmit = opts.form || null;
                    this.callbackFn  = opts.callback || null;
                    this.show = true;
                },
                accept() {
                    this.show = false;
                    if (this.formToSubmit) {
                        showFormLoading(this.formToSubmit);
                        this.formToSubmit.submit();
                    }
                    if (this.callbackFn) {
                        this.callbackFn();
                    }
                    window.dispatchEvent(new CustomEvent('confirm-action-accepted'));
                },
                cancel() {
                    this.show = false;
                    this.formToSubmit = null;
                    this.callbackFn = null;
                }
            }" x-show="show" x-cloak @confirm-action.window="open($event.detail)"
        class="fixed inset-0 z-[10000] flex items-center justify-center p-4" style="display: none;">
        <!-- Backdrop -->
        <div x-show="show" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-150"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="absolute inset-0 bg-black/40 backdrop-blur-sm" @click="cancel()"></div>

        <!-- Dialog -->
        <div x-show="show" x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-90 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0" x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-90 translate-y-4"
            class="relative bg-white rounded-3xl shadow-2xl w-full max-w-sm overflow-hidden">

            <div class="p-8 text-center">
                <!-- Icono -->
                <div class="w-16 h-16 mx-auto mb-5 rounded-2xl flex items-center justify-center"
                    :class="type === 'warning' ? 'bg-yellow-50' : 'bg-red-50'">
                    <i class="text-3xl"
                        :class="type === 'warning' ? 'bi bi-exclamation-triangle-fill text-yellow-500' : 'bi bi-trash-fill text-red-400'"></i>
                </div>

                <h3 class="text-lg font-black text-gray-900 mb-2" x-text="title"></h3>
                <p class="text-sm text-gray-500 leading-relaxed mb-8" x-text="message"></p>

                <div class="flex gap-3">
                    <button @click="cancel()"
                        class="flex-1 py-3.5 bg-gray-100 text-gray-600 rounded-2xl font-bold text-sm hover:bg-gray-200 transition-all">
                        Cancelar
                    </button>
                    <button @click="accept()"
                        class="flex-1 py-3.5 rounded-2xl font-black text-sm uppercase tracking-wider shadow-lg transition-all active:scale-95"
                        :class="type === 'warning' ? 'bg-yellow-500 hover:bg-yellow-600 text-white shadow-yellow-100' : 'bg-red-500 hover:bg-red-600 text-white shadow-red-100'">
                        <i class="bi mr-1" :class="type === 'warning' ? 'bi-check-lg' : 'bi-trash-fill'"></i>
                        <span x-text="type === 'warning' ? 'Sí, continuar' : 'Eliminar'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- ─────────────────────────────────────────────────────────── -->

    <script>
        function confirmAction(form, title, message, type) {
            window.dispatchEvent(new CustomEvent('confirm-action', {
                detail: { form, title, message, type: type || 'danger' }
            }));
        }

        function showToast(message, type = 'success') {
            window.dispatchEvent(new CustomEvent('toast-notify', {
                detail: { type, message }
            }));
        }

        function showFormLoading(form) {
            if (!form || form.dataset.noLoader === 'true' || form.dataset.loading === 'true') {
                return;
            }

            form.dataset.loading = 'true';

            form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((button) => {
                button.disabled = true;
                button.setAttribute('aria-busy', 'true');
                button.classList.add('opacity-75', 'cursor-not-allowed');

                if (!button.querySelector('.global-submit-spinner')) {
                    const spinner = document.createElement('i');
                    spinner.className = 'global-submit-spinner bi bi-arrow-repeat animate-spin mr-2';
                    spinner.setAttribute('aria-hidden', 'true');
                    button.prepend(spinner);
                }
            });

            const loader = document.getElementById('global-loader');
            if (loader) {
                loader.classList.remove('pointer-events-none', 'opacity-0');
                loader.classList.add('opacity-100');
            }
        }

        document.addEventListener('submit', function (e) {
            if (e.defaultPrevented) {
                return;
            }

            showFormLoading(e.target);
        });

        // Global Loader Logic
        // Eliminamos el listener de 'beforeunload' porque causaba que el cargador se quedara pegado en las descargas.
        // El sistema de clic de abajo es suficiente y más inteligente.

        document.addEventListener('click', function (e) {
            const link = e.target.closest('a');
            if (link) {
                const hrefAttr = link.getAttribute('href');
                if (hrefAttr && (hrefAttr.startsWith('#') || hrefAttr.startsWith('javascript:'))) {
                    return;
                }
                if (link.href &&
                    !link.target &&
                    link.hostname === window.location.hostname &&
                    !link.hasAttribute('data-no-loader') &&
                    link.getAttribute('data-no-loader') !== 'true' &&
                    !link.href.includes('template') &&
                    !link.href.includes('export') &&
                    !e.metaKey && !e.ctrlKey && !e.shiftKey && !e.altKey) {

                    setTimeout(() => {
                        const loader = document.getElementById('global-loader');
                        if (loader) {
                            loader.classList.remove('pointer-events-none', 'opacity-0');
                            loader.classList.add('opacity-100');
                        }
                    }, 50);
                }
            }
        });

        // Ocultar el cargador cuando la página se muestra (especialmente al usar el botón 'atrás' del navegador)
        window.addEventListener('pageshow', function (event) {
            const loader = document.getElementById('global-loader');
            if (loader) {
                loader.classList.add('pointer-events-none', 'opacity-0');
                loader.classList.remove('opacity-100');
            }
        });
    </script>
</body>

</html>
