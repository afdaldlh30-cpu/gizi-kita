<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Gizi-Kita — Edukasi Gizi & Pemantauan IMT')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-800 antialiased">
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-bold text-xl text-emerald-700">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-600 text-white text-sm font-extrabold shadow-sm">GK</span>
                    <span>Gizi-Kita</span>
                </a>

                <nav class="hidden md:flex items-center gap-1 text-sm font-medium">
                    <a href="{{ route('home') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('home') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100' }}">Beranda</a>
                    <a href="{{ route('articles.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('articles.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100' }}">Artikel</a>
                    <a href="{{ route('foods.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('foods.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100' }}">Makanan</a>
                    <a href="{{ route('bmi.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('bmi.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100' }}">Kalkulator IMT</a>
                    @auth('web')
                        <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100' }}">Dashboard</a>
                        <a href="{{ route('diary.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('diary.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100' }}">Diary</a>
                        <a href="{{ route('exercise.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('exercise.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100' }}">Olahraga</a>
                        <a href="{{ route('my-foods.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('my-foods.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100' }}">Makanan Saya</a>
                        <a href="{{ route('recipes.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('recipes.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100' }}">Resep</a>
                        <a href="{{ route('targets.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('targets.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100' }}">Target Kalori</a>
                        <a href="{{ route('reports.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('reports.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100' }}">Laporan</a>
                        <a href="{{ route('pemantauan.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('pemantauan.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100' }}">Pemantauan</a>
                        <a href="{{ route('profile.edit') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('profile.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100' }}">Profil</a>
                    @endauth
                </nav>

                <div class="hidden md:flex items-center gap-2">
                    @auth('web')
                        <span class="text-xs text-slate-500 mr-1">Halo, <strong class="text-slate-700">{{ auth('web')->user()->name }}</strong></span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-3 py-2 text-sm font-medium rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-3.5 py-2 text-sm font-medium rounded-lg text-slate-700 hover:bg-slate-100 transition">Masuk</a>
                        <a href="{{ route('register') }}" class="px-3.5 py-2 text-sm font-semibold rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 shadow-sm transition">Daftar</a>
                    @endauth
                </div>

                <button type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="md:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100" aria-label="Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1 text-sm">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100">Beranda</a>
            <a href="{{ route('articles.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100">Artikel</a>
            <a href="{{ route('foods.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100">Makanan</a>
            <a href="{{ route('bmi.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100">Kalkulator IMT</a>
            @auth('web')
                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100">Dashboard</a>
                <a href="{{ route('diary.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100">Diary</a>
                <a href="{{ route('exercise.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100">Olahraga</a>
                <a href="{{ route('my-foods.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100">Makanan Saya</a>
                <a href="{{ route('recipes.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100">Resep</a>
                <a href="{{ route('targets.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100">Target Kalori</a>
                <a href="{{ route('reports.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100">Laporan</a>
                <a href="{{ route('pemantauan.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100">Pemantauan</a>
                <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100">Profil</a>
                <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t border-slate-100">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-rose-600 hover:bg-rose-50">Keluar</button>
                </form>
            @else
                <div class="pt-2 border-t border-slate-100 flex gap-2">
                    <a href="{{ route('login') }}" class="flex-1 text-center px-3 py-2 rounded-lg border border-slate-200">Masuk</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center px-3 py-2 rounded-lg bg-emerald-600 text-white">Daftar</a>
                </div>
            @endauth
        </div>
    </header>

    <main class="flex-1">
        <x-flash-alerts class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4" />

        @yield('content')
    </main>

    <footer class="mt-16 border-t border-slate-200 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-500">
            <p>&copy; {{ date('Y') }} <span class="font-semibold text-emerald-700">Gizi-Kita</span>. Edukasi gizi seimbang &amp; pemantauan IMT.</p>
            <div class="flex items-center gap-4">
                <a href="{{ route('articles.index') }}" class="hover:text-emerald-700">Artikel Gizi</a>
                <a href="{{ route('foods.index') }}" class="hover:text-emerald-700">Data Makanan</a>
                <a href="{{ route('bmi.index') }}" class="hover:text-emerald-700">Kalkulator IMT</a>
                <a href="{{ route('admin.login') }}" class="hover:text-emerald-700">Portal Admin</a>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
