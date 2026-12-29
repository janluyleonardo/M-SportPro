<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Navigation Links (Desktop) -->
                <div class="hidden space-x-1 sm:-my-px sm:ms-10 sm:flex items-center">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ auth()->user()->hasRole('Admin') || auth()->user()->is_super_admin ? __('Dashboard') : __('Gallery') }}
                    </x-nav-link>

                    @if(auth()->user()->hasRole('Admin') && !auth()->user()->is_super_admin)
                    <x-nav-link :href="route('gallery.manage.index')" :active="request()->routeIs('gallery.manage.*')">
                        {{ __('Manage Gallery') }}
                    </x-nav-link>
                    @endif

                    @module('financial')
                    <x-nav-link :href="route('payments.index')" :active="request()->routeIs('payments.*')">
                        {{ __('Monthly Fees') }}
                    </x-nav-link>
                    @endmodule

                    @role('Padre')
                    <x-nav-link :href="route('my-student.documents.index')" :active="request()->routeIs('my-student.documents.*')">
                        {{ __('Documents') }}
                    </x-nav-link>
                    @endrole

                    @module('classes')
                    <x-nav-link :href="route('schedules.index')" :active="request()->routeIs('schedules.*')">
                        {{ __('Schedules') }}
                    </x-nav-link>
                    @endmodule

                    @module('tournaments')
                    <x-nav-link :href="route('programming.index')" :active="request()->routeIs('programming.*')">
                        {{ __('Matches') }}
                    </x-nav-link>
                    @endmodule

                    @if(!auth()->user()->is_super_admin && auth()->user()->hasRole('Psicólogo'))
                        @module('psychological-followup')
                        <x-nav-link :href="route('psychological-followups.index')" :active="request()->routeIs('psychological-followups.*')">
                            {{ __('Psychological Follow-up') }}
                        </x-nav-link>
                        @endmodule
                    @endif

                    @role('Admin')
                    @endrole

                    {{-- Dropdown de Gestión: visible para Admin, Profesor y SuperAdmin --}}
                    @if(auth()->user()->hasAnyRole(['Admin', 'SubAdmin', 'Profesor']) || auth()->user()->is_super_admin)
                        <div class="relative" x-data="{ openGestion: false }" @click.outside="openGestion = false">
                            <button
                                @click="openGestion = !openGestion"
                                :class="openGestion ? 'text-gray-900 border-club-primary' : 'text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300'"
                                class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out focus:outline-none h-16"
                            >
                                <i class="bi bi-shield-lock-fill mr-1.5 text-xs"></i>
                                {{ __('Management') }}
                                <svg class="ml-1.5 h-4 w-4 transition-transform duration-200" :class="{ 'rotate-180': openGestion }" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>

                            <!-- Dropdown Panel -->
                            <div
                                x-show="openGestion"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                                class="absolute left-0 top-full mt-1 w-52 bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden z-50"
                                style="display: none;"
                            >
                                <div class="px-4 py-2.5 bg-club-primary flex items-center space-x-2">
                                    <i class="bi bi-grid-3x3-gap-fill text-white/80 text-xs"></i>
                                    <span class="text-[10px] font-black text-white uppercase tracking-widest">{{ __('Management Panel') }}</span>
                                </div>

                                <div class="py-1.5">
                                    <a href="{{ route('students.index') }}"
                                       class="flex items-center px-4 py-2.5 text-sm font-semibold transition-colors
                                              {{ request()->routeIs('students.*') ? 'bg-blue-50 text-club-primary' : 'text-gray-700 hover:bg-gray-50' }}">
                                        <span class="w-7 h-7 rounded-lg flex items-center justify-center mr-3
                                                     {{ request()->routeIs('students.*') ? 'bg-club-primary text-white' : 'bg-gray-100 text-gray-500' }}">
                                            <i class="bi bi-person-badge text-xs"></i>
                                        </span>
                                        {{ __('Athletes') }}
                                    </a>

                                    @role('Admin|SubAdmin')
                                    <a href="{{ route('student-documents.pending') }}"
                                       class="flex items-center px-4 py-2.5 text-sm font-semibold transition-colors
                                              {{ request()->routeIs('student-documents.*') ? 'bg-blue-50 text-club-primary' : 'text-gray-700 hover:bg-gray-50' }}">
                                        <span class="w-7 h-7 rounded-lg flex items-center justify-center mr-3
                                                     {{ request()->routeIs('student-documents.*') ? 'bg-club-primary text-white' : 'bg-gray-100 text-gray-500' }}">
                                            <i class="bi bi-file-earmark-check text-xs"></i>
                                        </span>
                                        {{ __('Pending Documents') }}
                                    </a>
                                    @endrole

                                    @module('classes')
                                    <a href="{{ route('attendances.index') }}"
                                       class="flex items-center px-4 py-2.5 text-sm font-semibold transition-colors
                                              {{ request()->routeIs('attendances.*') ? 'bg-blue-50 text-club-primary' : 'text-gray-700 hover:bg-gray-50' }}">
                                        <span class="w-7 h-7 rounded-lg flex items-center justify-center mr-3
                                                     {{ request()->routeIs('attendances.*') ? 'bg-club-primary text-white' : 'bg-gray-100 text-gray-500' }}">
                                            <i class="bi bi-clipboard2-check text-xs"></i>
                                        </span>
                                        {{ __('Attendance') }}
                                    </a>
                                    @endmodule

                                    @module('tournaments')
                                    <a href="{{ route('tournaments.index') }}"
                                       class="flex items-center px-4 py-2.5 text-sm font-semibold transition-colors
                                              {{ request()->routeIs('tournaments.*') ? 'bg-blue-50 text-club-primary' : 'text-gray-700 hover:bg-gray-50' }}">
                                        <span class="w-7 h-7 rounded-lg flex items-center justify-center mr-3
                                                     {{ request()->routeIs('tournaments.*') ? 'bg-club-primary text-white' : 'bg-gray-100 text-gray-500' }}">
                                            <i class="bi bi-flag text-xs"></i>
                                        </span>
                                        {{ __('Tournaments') }}
                                    </a>
                                    @endmodule

                                    @if(!auth()->user()->is_super_admin && auth()->user()->hasRole('Admin'))
                                        @module('psychological-followup')
                                        <a href="{{ route('psychological-followups.index') }}"
                                           class="flex items-center px-4 py-2.5 text-sm font-semibold transition-colors
                                                  {{ request()->routeIs('psychological-followups.*') ? 'bg-blue-50 text-club-primary' : 'text-gray-700 hover:bg-gray-50' }}">
                                            <span class="w-7 h-7 rounded-lg flex items-center justify-center mr-3
                                                         {{ request()->routeIs('psychological-followups.*') ? 'bg-club-primary text-white' : 'bg-gray-100 text-gray-500' }}">
                                                <i class="bi bi-heart-pulse text-xs"></i>
                                            </span>
                                            {{ __('Psychological Follow-up') }}
                                        </a>
                                        @endmodule
                                    @endif

                                    @role('Admin|SubAdmin')
                                        <div class="border-t border-gray-100 my-1.5"></div>
                                        <a href="{{ route('users.index') }}"
                                           class="flex items-center px-4 py-2.5 text-sm font-semibold transition-colors
                                                  {{ request()->routeIs('users.*') ? 'bg-yellow-50 text-gray-900' : 'text-gray-700 hover:bg-gray-50' }}">
                                            <span class="w-7 h-7 rounded-lg flex items-center justify-center mr-3
                                                         {{ request()->routeIs('users.*') ? 'bg-club-secondary text-gray-900' : 'bg-gray-100 text-gray-500' }}">
                                                <i class="bi bi-people-fill text-xs"></i>
                                            </span>
                                            {{ __('Users') }}
                                            <span class="ml-auto text-[9px] font-black bg-indigo-600 text-white px-1.5 py-0.5 rounded-full border border-indigo-700 shadow-sm uppercase">Admin</span>
                                        </a>
                                        @module('locations')
                                        <a href="{{ route('locations.index') }}"
                                           class="flex items-center px-4 py-2.5 text-sm font-semibold transition-colors
                                                  {{ request()->routeIs('locations.*') ? 'bg-yellow-50 text-gray-900' : 'text-gray-700 hover:bg-gray-50' }}">
                                            <span class="w-7 h-7 rounded-lg flex items-center justify-center mr-3
                                                         {{ request()->routeIs('locations.*') ? 'bg-club-secondary text-gray-900' : 'bg-gray-100 text-gray-500' }}">
                                                <i class="bi bi-geo-alt-fill text-xs"></i>
                                            </span>
                                            {{ __('Courts') }}
                                            <span class="ml-auto text-[9px] font-black bg-indigo-600 text-white px-1.5 py-0.5 rounded-full border border-indigo-700 shadow-sm uppercase">Admin</span>
                                        </a>
                                        @endmodule

                                        @module('inventory')
                                        <div class="border-t border-gray-100 my-1.5"></div>
                                        <a href="{{ route('products.index') }}"
                                           class="flex items-center px-4 py-2.5 text-sm font-semibold transition-colors
                                                  {{ request()->routeIs('products.*') ? 'bg-blue-50 text-club-primary' : 'text-gray-700 hover:bg-gray-50' }}">
                                            <span class="w-7 h-7 rounded-lg flex items-center justify-center mr-3
                                                         {{ request()->routeIs('products.*') ? 'bg-club-primary text-white' : 'bg-gray-100 text-gray-500' }}">
                                                <i class="bi bi-box-seam text-xs"></i>
                                            </span>
                                            {{ __('Inventory') }}
                                            <span class="ml-auto text-[9px] font-black bg-indigo-600 text-white px-1.5 py-0.5 rounded-full border border-indigo-700 shadow-sm uppercase tracking-tighter">Stock</span>
                                        </a>
                                        @endmodule

                                        @module('treasury')
                                        <a href="{{ route('treasury.index') }}"
                                           class="flex items-center px-4 py-2.5 text-sm font-semibold transition-colors
                                                  {{ request()->routeIs('treasury.index') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }}">
                                            <span class="w-7 h-7 rounded-lg flex items-center justify-center mr-3
                                                         {{ request()->routeIs('treasury.index') ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-500' }}">
                                                <i class="bi bi-bank2 text-xs"></i>
                                            </span>
                                            {{ __('Treasury') }}
                                            <span class="ml-auto text-[9px] font-black bg-indigo-600 text-white px-1.5 py-0.5 rounded-full border border-indigo-700 shadow-sm uppercase">{{ __('Cash') }}</span>
                                        </a>
                                        @endmodule

                                        @module('payroll')
                                        <a href="{{ route('treasury.salaries') }}"
                                           class="flex items-center px-4 py-2.5 text-sm font-semibold transition-colors
                                                  {{ request()->routeIs('treasury.salaries') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }}">
                                            <span class="w-7 h-7 rounded-lg flex items-center justify-center mr-3
                                                         {{ request()->routeIs('treasury.salaries') ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-500' }}">
                                                <i class="bi bi-cash-stack text-xs"></i>
                                            </span>
                                            {{ __('Payroll') }}
                                            <span class="ml-auto text-[9px] font-black bg-indigo-600 text-white px-1.5 py-0.5 rounded-full border border-indigo-700 shadow-sm uppercase">{{ __('Salaries') }}</span>
                                        </a>
                                        @endmodule
                                    @endrole

                                    @superadmin
                                        <div class="border-t border-gray-100 my-1.5"></div>
                                        <a href="{{ route('superadmin.clubs.index') }}"
                                           class="flex items-center px-4 py-2.5 text-sm font-semibold transition-colors
                                                  {{ request()->routeIs('superadmin.clubs.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700 hover:bg-gray-50' }}">
                                            <span class="w-7 h-7 rounded-lg flex items-center justify-center mr-3
                                                         {{ request()->routeIs('superadmin.clubs.*') ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-500' }}">
                                                <i class="bi bi-gear-fill text-xs"></i>
                                            </span>
                                            {{ __('Modules (SaaS)') }}
                                            <span class="ml-auto text-[9px] font-black bg-indigo-100 text-indigo-600 px-1.5 py-0.5 rounded-full uppercase">SaaS</span>
                                        </a>
                                    @endsuperadmin
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown (Desktop) -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger (Mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = true" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- ── Mobile Slide-In Panel ─────────────────────────────────── -->
    <!-- Backdrop -->
    <div
        x-show="open"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40 sm:hidden"
        @click="open = false"
        style="display: none;"
    ></div>

    <!-- Panel -->
    <div
        x-show="open"
        x-transition:enter="transform transition ease-out duration-300"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transform transition ease-in duration-200"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed inset-y-0 right-0 w-72 bg-white shadow-2xl z-50 flex flex-col sm:hidden"
        style="display: none;"
    >
        <!-- Header del panel -->
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 bg-club-primary">
            <div class="flex items-center space-x-2">
                <x-application-logo class="block h-7 w-auto" />
                <span class="text-sm font-black text-white uppercase tracking-wider">{{ __('Menu') }}</span>
            </div>
            <button @click="open = false" class="p-1.5 rounded-lg bg-white/20 text-white hover:bg-white/30 transition-colors">
                <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Links principales -->
        <div class="flex-1 overflow-y-auto py-3">
            <div class="px-3 space-y-1">
                <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-club-primary border-l-4 border-club-primary' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="bi bi-images mr-3 text-base {{ request()->routeIs('dashboard') ? 'text-club-primary' : 'text-gray-400' }}"></i>
                    {{ auth()->user()->hasRole('Admin') || auth()->user()->is_super_admin ? __('Dashboard') : __('Gallery') }}
                </a>

                @if(auth()->user()->hasRole('Admin') && !auth()->user()->is_super_admin)
                <a href="{{ route('gallery.manage.index') }}" class="flex items-center px-3 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('gallery.manage.*') ? 'bg-blue-50 text-club-primary border-l-4 border-club-primary' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="bi bi-images mr-3 text-base {{ request()->routeIs('gallery.manage.*') ? 'text-club-primary' : 'text-gray-400' }}"></i>
                    {{ __('Manage Gallery') }}
                </a>
                @endif

                @module('financial')
                <a href="{{ route('payments.index') }}" class="flex items-center px-3 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('payments.*') ? 'bg-blue-50 text-club-primary border-l-4 border-club-primary' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="bi bi-cash-coin mr-3 text-base {{ request()->routeIs('payments.*') ? 'text-club-primary' : 'text-gray-400' }}"></i>
                    {{ __('Monthly Fees') }}
                </a>
                @endmodule

                @role('Padre')
                <a href="{{ route('my-student.documents.index') }}" class="flex items-center px-3 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('my-student.documents.*') ? 'bg-blue-50 text-club-primary border-l-4 border-club-primary' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="bi bi-file-earmark-text mr-3 text-base {{ request()->routeIs('my-student.documents.*') ? 'text-club-primary' : 'text-gray-400' }}"></i>
                    {{ __('Documents') }}
                </a>
                @endrole

                @module('classes')
                <a href="{{ route('schedules.index') }}" class="flex items-center px-3 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('schedules.*') ? 'bg-blue-50 text-club-primary border-l-4 border-club-primary' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="bi bi-calendar-week mr-3 text-base {{ request()->routeIs('schedules.*') ? 'text-club-primary' : 'text-gray-400' }}"></i>
                    {{ __('Schedules') }}
                </a>
                @endmodule

                @module('tournaments')
                <a href="{{ route('programming.index') }}" class="flex items-center px-3 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('programming.*') ? 'bg-blue-50 text-club-primary border-l-4 border-club-primary' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="bi bi-trophy mr-3 text-base {{ request()->routeIs('programming.*') ? 'text-club-primary' : 'text-gray-400' }}"></i>
                    {{ __('Matches') }}
                </a>
                @endmodule

                @if(!auth()->user()->is_super_admin && auth()->user()->hasAnyRole(['Admin', 'Psicólogo']))
                    @module('psychological-followup')
                    <a href="{{ route('psychological-followups.index') }}" class="flex items-center px-3 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('psychological-followups.*') ? 'bg-blue-50 text-club-primary border-l-4 border-club-primary' : 'text-gray-700 hover:bg-gray-50' }}">
                        <i class="bi bi-heart-pulse mr-3 text-base {{ request()->routeIs('psychological-followups.*') ? 'text-club-primary' : 'text-gray-400' }}"></i>
                        {{ __('Psychological Follow-up') }}
                    </a>
                    @endmodule
                @endif

                @hasanyrole('Admin|Profesor')
                @endhasanyrole

                    @role('Admin')
                    @endrole
            </div>

            {{-- Sección de Gestión en móvil --}}
            @if(auth()->user()->hasAnyRole(['Admin', 'SubAdmin', 'Profesor']) || auth()->user()->is_super_admin)
                <div class="mt-4 px-3">
                    <div class="px-3 py-2 text-[10px] font-black text-gray-400 uppercase tracking-widest flex items-center border-t border-gray-100 pt-4">
                        <i class="bi bi-shield-lock-fill mr-1.5 text-club-primary"></i> {{ __('Management') }}
                    </div>

                    <div class="space-y-1 mt-1">
                        <a href="{{ route('students.index') }}" class="flex items-center px-3 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('students.*') ? 'bg-blue-50 text-club-primary border-l-4 border-club-primary' : 'text-gray-700 hover:bg-gray-50' }}">
                            <i class="bi bi-person-badge mr-3 text-base {{ request()->routeIs('students.*') ? 'text-club-primary' : 'text-gray-400' }}"></i>
                            {{ __('Athletes') }}
                        </a>

                        @role('Admin|SubAdmin')
                        <a href="{{ route('student-documents.pending') }}" class="flex items-center px-3 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('student-documents.*') ? 'bg-blue-50 text-club-primary border-l-4 border-club-primary' : 'text-gray-700 hover:bg-gray-50' }}">
                            <i class="bi bi-file-earmark-check mr-3 text-base {{ request()->routeIs('student-documents.*') ? 'text-club-primary' : 'text-gray-400' }}"></i>
                            {{ __('Pending Documents') }}
                        </a>
                        @endrole

                        @module('classes')
                        <a href="{{ route('attendances.index') }}" class="flex items-center px-3 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('attendances.*') ? 'bg-blue-50 text-club-primary border-l-4 border-club-primary' : 'text-gray-700 hover:bg-gray-50' }}">
                            <i class="bi bi-clipboard2-check mr-3 text-base {{ request()->routeIs('attendances.*') ? 'text-club-primary' : 'text-gray-400' }}"></i>
                            {{ __('Attendance') }}
                        </a>
                        @endmodule

                        @module('tournaments')
                        <a href="{{ route('tournaments.index') }}" class="flex items-center px-3 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('tournaments.*') ? 'bg-blue-50 text-club-primary border-l-4 border-club-primary' : 'text-gray-700 hover:bg-gray-50' }}">
                            <i class="bi bi-flag mr-3 text-base {{ request()->routeIs('tournaments.*') ? 'text-club-primary' : 'text-gray-400' }}"></i>
                            {{ __('Tournaments') }}
                        </a>
                        @endmodule

                        @role('Admin|SubAdmin')
                            <a href="{{ route('users.index') }}" class="flex items-center px-3 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('users.*') ? 'bg-blue-50 text-club-primary border-l-4 border-club-primary' : 'text-gray-700 hover:bg-gray-50' }}">
                                <i class="bi bi-people-fill mr-3 text-base {{ request()->routeIs('users.*') ? 'text-club-primary' : 'text-gray-400' }}"></i>
                                {{ __('Users') }}
                                <span class="ml-auto text-[9px] font-black bg-indigo-600 text-white px-1.5 py-0.5 rounded-full border border-indigo-700 shadow-sm uppercase">Admin</span>
                            </a>

                            @module('locations')
                            <a href="{{ route('locations.index') }}" class="flex items-center px-3 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('locations.*') ? 'bg-blue-50 text-club-primary border-l-4 border-club-primary' : 'text-gray-700 hover:bg-gray-50' }}">
                                 <i class="bi bi-geo-alt-fill mr-3 text-base {{ request()->routeIs('locations.*') ? 'text-club-primary' : 'text-gray-400' }}"></i>
                                {{ __('Courts') }}
                                <span class="ml-auto text-[9px] font-black bg-indigo-600 text-white px-1.5 py-0.5 rounded-full border border-indigo-700 shadow-sm uppercase">Admin</span>
                            </a>
                            @endmodule

                            @module('inventory')
                            <a href="{{ route('products.index') }}" class="flex items-center px-3 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('products.*') ? 'bg-blue-50 text-club-primary border-l-4 border-club-primary' : 'text-gray-700 hover:bg-gray-50' }}">
                                <i class="bi bi-box-seam mr-3 text-base {{ request()->routeIs('products.*') ? 'text-club-primary' : 'text-gray-400' }}"></i>
                                {{ __('Inventory') }}
                            </a>
                            @endmodule

                            @module('treasury')
                            <div class="border-t border-gray-100 my-2"></div>
                            <a href="{{ route('treasury.index') }}" class="flex items-center px-3 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('treasury.index') ? 'bg-blue-50 text-club-primary border-l-4 border-club-primary' : 'text-gray-700 hover:bg-gray-50' }}">
                                <i class="bi bi-bank2 mr-3 text-base {{ request()->routeIs('treasury.index') ? 'text-club-primary' : 'text-gray-400' }}"></i>
                                {{ __('Treasury') }}
                            </a>
                            @endmodule

                            @module('payroll')
                            <a href="{{ route('treasury.salaries') }}" class="flex items-center px-3 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('treasury.salaries') ? 'bg-blue-50 text-club-primary border-l-4 border-club-primary' : 'text-gray-700 hover:bg-gray-50' }}">
                                <i class="bi bi-cash-stack mr-3 text-base {{ request()->routeIs('treasury.salaries') ? 'text-club-primary' : 'text-gray-400' }}"></i>
                                {{ __('Payroll') }}
                            </a>
                            @endmodule
                        @endrole

                        @superadmin
                            <div class="border-t border-gray-100 my-2"></div>
                            <a href="{{ route('superadmin.clubs.index') }}" class="flex items-center px-3 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('superadmin.clubs.*') ? 'bg-blue-50 text-club-primary border-l-4 border-club-primary' : 'text-gray-700 hover:bg-gray-50' }}">
                                <i class="bi bi-gear-fill mr-3 text-base {{ request()->routeIs('superadmin.clubs.*') ? 'text-club-primary' : 'text-gray-400' }}"></i>
                                {{ __('Modules (SaaS)') }}
                                <span class="ml-auto text-[9px] font-black bg-club-secondary text-gray-900 px-1.5 py-0.5 rounded-full uppercase">SaaS</span>
                            </a>
                        @endsuperadmin
                    </div>
                </div>
            @endif
        </div>

        <!-- Footer: Usuario -->
        <div class="border-t border-gray-100 p-4 bg-gray-50">
            <div class="flex items-center space-x-3 mb-3">
                <div class="w-10 h-10 bg-club-primary rounded-xl flex items-center justify-center text-white font-black text-sm">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-gray-400 truncate">{{ Auth::user()->email }}</p>
                </div>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('profile.edit') }}" class="flex-1 text-center py-2 text-xs font-bold text-gray-600 bg-white rounded-xl border border-gray-200 hover:bg-gray-100 transition-all">
                    <i class="bi bi-person-gear mr-1"></i> {{ __('Profile') }}
                </a>
                <form method="POST" action="{{ route('logout') }}" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full py-2 text-xs font-bold text-red-500 bg-white rounded-xl border border-gray-200 hover:bg-red-50 transition-all">
                        <i class="bi bi-box-arrow-right mr-1"></i> {{ __('Log Out') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
    <!-- ─────────────────────────────────────────────────────────── -->
</nav>
