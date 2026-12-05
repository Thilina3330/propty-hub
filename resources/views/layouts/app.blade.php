<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Property Hub — Real Estate Listing Management')</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-800 antialiased">
    {{-- Top Navigation --}}
    <header class="bg-white/95 backdrop-blur border-b border-slate-200 sticky top-0 z-30">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                {{-- Brand --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-emerald-600 text-white shadow-sm group-hover:bg-emerald-700 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z" />
                        </svg>
                    </span>
                    <div>
                        <span class="text-lg font-bold tracking-tight text-slate-900">Property<span class="text-emerald-600">Hub</span></span>
                        <span class="hidden sm:block text-[11px] text-slate-400 leading-none">Real Estate Portal</span>
                    </div>
                </a>

                {{-- Desktop Navigation Links --}}
                <div class="hidden md:flex items-center gap-2">
                    @auth
                        <a href="{{ route('properties.index') }}"
                           class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('properties.index') || request()->routeIs('properties.show') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            All Listings
                        </a>
                        <a href="{{ route('properties.my') }}"
                           class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('properties.my') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            My Listings
                        </a>
                        <a href="{{ route('properties.create') }}"
                           class="ml-1 inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-semibold bg-emerald-600 text-white hover:bg-emerald-700 shadow-sm transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                            Post Property
                        </a>

                        <div class="h-6 w-px bg-slate-200 mx-2"></div>

                        <div class="flex items-center gap-3">
                            <div class="flex items-center gap-2 text-sm text-slate-700">
                                <span class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 font-semibold flex items-center justify-center uppercase">
                                    {{ mb_substr(Auth::user()->name, 0, 1) }}
                                </span>
                                <span class="font-medium max-w-[140px] truncate">{{ Auth::user()->name }}</span>
                            </div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="px-3 py-1.5 rounded-lg text-sm font-medium text-rose-600 hover:bg-rose-50 border border-rose-200 transition cursor-pointer">
                                    Logout
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('home') }}"
                           class="px-3.5 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('home') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100' }}">
                            Home
                        </a>
                        <a href="{{ route('login') }}"
                           class="px-3.5 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('login') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100' }}">
                            Login
                        </a>
                        <a href="{{ route('register') }}"
                           class="ml-1 px-4 py-2 rounded-lg text-sm font-semibold bg-emerald-600 text-white hover:bg-emerald-700 shadow-sm transition">
                            Register
                        </a>
                    @endauth
                </div>

                {{-- Mobile Menu Toggle --}}
                <button type="button" id="mobile-menu-btn"
                        class="md:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 focus:outline-none"
                        aria-label="Toggle navigation">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            {{-- Mobile Menu --}}
            <div id="mobile-menu" class="hidden md:hidden pb-4 border-t border-slate-100 pt-3 space-y-1">
                @auth
                    <div class="px-3 py-2 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Signed in as {{ Auth::user()->name }}
                    </div>
                    <a href="{{ route('properties.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100">All Listings</a>
                    <a href="{{ route('properties.my') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100">My Listings</a>
                    <a href="{{ route('properties.create') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-emerald-700 bg-emerald-50">Post Property</a>
                    <form method="POST" action="{{ route('logout') }}" class="pt-1">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-sm font-medium text-rose-600 hover:bg-rose-50">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100">Home</a>
                    <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100">Login</a>
                    <a href="{{ route('register') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-emerald-700 bg-emerald-50">Register</a>
                @endauth
            </div>
        </nav>
    </header>

    {{-- Flash Messages --}}
    <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-4">
        @if (session('success'))
            <div class="mb-4 flex items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-xs" role="alert">
                <div class="flex items-center gap-2.5">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 font-bold px-1">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 flex items-center justify-between gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-xs" role="alert">
                <div class="flex items-center gap-2.5">
                    <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-800 font-bold px-1">&times;</button>
            </div>
        @endif
    </div>

    {{-- Main Content --}}
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t border-slate-200 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row justify-between items-center gap-2 text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} <span class="font-semibold text-slate-700">Property Hub</span> — Real Estate Listing Management Website.</p>
            <p> Creat by thilina madushan wijesekara (Laravel {{ app()->version() }})</p>
        </div>
    </footer>

    {{-- Delete Confirmation Modal --}}
    <div id="delete-modal" class="hidden fixed inset-0 z-50 items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-slate-900">Delete Property Listing?</h3>
                    <p class="mt-1 text-sm text-slate-600">
                        Are you sure you want to permanently delete <span id="delete-modal-title" class="font-semibold text-slate-900"></span>? This action cannot be undone.
                    </p>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <button type="button" id="delete-modal-cancel"
                        class="px-4 py-2 rounded-lg text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 transition cursor-pointer">
                    Cancel
                </button>
                <button type="button" id="delete-modal-confirm"
                        class="px-4 py-2 rounded-lg text-sm font-semibold text-white bg-rose-600 hover:bg-rose-700 transition cursor-pointer">
                    Yes, Delete Listing
                </button>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('mobile-menu-btn')?.addEventListener('click', () => {
            document.getElementById('mobile-menu')?.classList.toggle('hidden');
        });

        let pendingDeleteForm = null;
        const deleteModal = document.getElementById('delete-modal');
        const deleteTitle = document.getElementById('delete-modal-title');

        document.addEventListener('click', (event) => {
            const trigger = event.target.closest('[data-delete-trigger]');
            if (!trigger) return;

            event.preventDefault();
            pendingDeleteForm = trigger.closest('form');
            deleteTitle.textContent = trigger.getAttribute('data-property-title') || 'this listing';
            deleteModal.classList.remove('hidden');
            deleteModal.classList.add('flex');
        });

        document.getElementById('delete-modal-cancel')?.addEventListener('click', () => {
            pendingDeleteForm = null;
            deleteModal.classList.add('hidden');
            deleteModal.classList.remove('flex');
        });

        document.getElementById('delete-modal-confirm')?.addEventListener('click', () => {
            if (pendingDeleteForm) {
                pendingDeleteForm.submit();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
