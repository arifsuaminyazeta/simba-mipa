<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SIMBA-MIPA') }} - @yield('title', 'Sistem Informasi Beasiswa FMIPA')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#f8fafc] text-slate-900 selection:bg-blue-100 selection:text-blue-700 flex flex-col min-h-screen">

    <div class="bg-blue-700 text-white text-[11px] font-medium py-2 px-4 sm:px-6">
        <div class="w-full flex flex-wrap justify-between items-center gap-2">
            <div class="flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-blue-300 shrink-0"></span>
                <span>Fakultas Matematika dan Ilmu Pengetahuan Alam · Universitas Lampung</span>
            </div>
            <div class="text-blue-100 hidden sm:block">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>
    </div>

    <header class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-xs">
        <div class="w-full pl-3 pr-4 lg:pl-3 lg:pr-6 h-16 sm:h-20 flex items-center justify-between gap-3">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                <img src="{{ asset('images/logo.png') }}" alt="Logo SIMBA-MIPA" class="w-9 h-9 sm:w-11 sm:h-11 object-contain rounded-xl shrink-0">
                <div class="min-w-0">
                    <h1 class="text-sm sm:text-base font-bold text-slate-800 tracking-tight leading-tight truncate">SIMBA-MIPA</h1>
                    <p class="text-[10px] sm:text-[11px] font-semibold text-blue-600 uppercase tracking-wider truncate">Portal Beasiswa & Alumni</p>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-xs font-semibold text-slate-600">
                <a href="{{ url('/') }}" class="hover:text-blue-600 transition-colors {{ request()->is('/') ? 'text-blue-600' : '' }}">
                    Beranda
                </a>
                <a href="{{ route('beasiswa.katalog') }}" class="hover:text-blue-600 transition-colors {{ request()->routeIs('beasiswa.katalog', 'mahasiswa.beasiswa.katalog', 'demo.beasiswa.katalog') ? 'text-blue-600' : '' }}">
                    Katalog Beasiswa
                </a>
                <a href="{{ route('announcements.index') }}" class="hover:text-blue-600 transition-colors {{ request()->routeIs('announcements.index', 'demo.announcements.index') ? 'text-blue-600' : '' }}">
                    Pengumuman
                </a>
                <a href="{{ route('tracer.index') }}" class="hover:text-blue-600 transition-colors {{ request()->routeIs('tracer.*', 'demo.tracer.*') ? 'text-blue-600' : '' }}">
                    Tracer Alumni
                </a>
            </nav>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                @auth
                    <a href="{{ route(auth()->user()->role === 'admin' ? 'dashboard.admin' : (auth()->user()->role === 'dosen_pa' ? 'dashboard.dosen' : (auth()->user()->role === 'tim_penilai' ? 'dashboard.penilai' : 'dashboard.mahasiswa'))) }}" class="inline-flex items-center gap-2 px-3 sm:px-4 py-2 rounded-xl bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 shadow-xs transition-all">
                        <span>Dashboard</span>
                        <svg class="w-3.5 h-3.5 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-4 py-2 rounded-xl border border-slate-200 text-slate-600 text-xs font-semibold hover:bg-slate-50 transition-all">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-3 sm:px-4 py-2 rounded-xl bg-blue-50 border border-blue-200 text-blue-700 text-xs font-semibold hover:bg-blue-600 hover:text-white transition-all">
                        <span>Masuk Portal</span>
                    </a>
                @endauth

                <button type="button" id="guest-menu-btn" aria-label="Buka Menu Navigasi" aria-expanded="false"
                        class="md:hidden inline-flex items-center justify-center p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 transition-colors">
                    <svg id="guest-icon-open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg id="guest-icon-close" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <div id="guest-mobile-menu" class="hidden md:hidden border-t border-slate-100 bg-white px-4 py-3 space-y-1 text-xs font-semibold text-slate-600">
            <a href="{{ url('/') }}" class="block px-3 py-2.5 rounded-xl transition-colors {{ request()->is('/') ? 'bg-blue-50 text-blue-600 font-bold' : 'hover:bg-slate-50 hover:text-blue-600' }}">
                Beranda
            </a>
            <a href="{{ route('beasiswa.katalog') }}" class="block px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('beasiswa.katalog', 'mahasiswa.beasiswa.katalog', 'demo.beasiswa.katalog') ? 'bg-blue-50 text-blue-600 font-bold' : 'hover:bg-slate-50 hover:text-blue-600' }}">
                Katalog Beasiswa
            </a>
            <a href="{{ route('announcements.index') }}" class="block px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('announcements.index', 'demo.announcements.index') ? 'bg-blue-50 text-blue-600 font-bold' : 'hover:bg-slate-50 hover:text-blue-600' }}">
                Pengumuman
            </a>
            <a href="{{ route('tracer.index') }}" class="block px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('tracer.*', 'demo.tracer.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'hover:bg-slate-50 hover:text-blue-600' }}">
                Tracer Alumni
            </a>
            @auth
                <form method="POST" action="{{ route('logout') }}" class="sm:hidden pt-2 mt-2 border-t border-slate-100">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2.5 rounded-xl text-rose-600 hover:bg-rose-50 transition-colors">
                        Keluar
                    </button>
                </form>
            @endauth
        </div>
    </header>

    <main class="flex-1 flex flex-col">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 py-6 text-center text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p>&copy; {{ date('Y') }} SIMBA-MIPA FMIPA Unila. Hak cipta dilindungi.</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('guest-menu-btn');
            const menu = document.getElementById('guest-mobile-menu');
            const iconOpen = document.getElementById('guest-icon-open');
            const iconClose = document.getElementById('guest-icon-close');

            if (!btn || !menu) return;

            btn.addEventListener('click', function () {
                const isHidden = menu.classList.toggle('hidden');
                btn.setAttribute('aria-expanded', String(!isHidden));
                iconOpen?.classList.toggle('hidden', !isHidden);
                iconClose?.classList.toggle('hidden', isHidden);
            });
        });
    </script>

</body>
</html>