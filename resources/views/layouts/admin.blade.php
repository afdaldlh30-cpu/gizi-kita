<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel — Gizi-Kita')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-gizi-kita.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <div class="min-h-screen flex flex-col md:flex-row">
        <aside class="w-full md:w-64 bg-slate-900 text-slate-200 flex-shrink-0 flex flex-col">
            <div class="h-16 px-5 flex items-center justify-between border-b border-slate-800">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 font-bold text-white">
                    <span class="inline-flex items-center rounded-lg bg-white px-2 py-1">
                        <img src="{{ asset('images/logo-gizi-kita.png') }}" alt="Gizi-Kita" class="h-7 w-auto object-contain">
                    </span>
                    <span class="text-xs font-semibold uppercase tracking-wider text-emerald-400">Admin</span>
                </a>
            </div>

            <nav class="flex-1 p-4 space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-300' }}">Dashboard</a>
                <a href="{{ route('admin.artikel.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.artikel.*') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-300' }}">Artikel Gizi</a>
                <a href="{{ route('admin.kategori-artikel.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.kategori-artikel.*') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-300' }}">Kategori Artikel</a>
                <a href="{{ route('admin.makanan.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.makanan.*') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-300' }}">Data Makanan</a>
                <a href="{{ route('admin.usulan-makanan.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.usulan-makanan.*') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-300' }}">Usulan Makanan</a>
                <a href="{{ route('admin.makanan-impor.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.makanan-impor.*') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-300' }}">Impor CSV Makanan</a>
                <a href="{{ route('admin.kategori-makanan.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.kategori-makanan.*') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-300' }}">Kategori Makanan</a>
                <a href="{{ route('admin.olahraga.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.olahraga.*') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-300' }}">Data Olahraga (MET)</a>
                <a href="{{ route('admin.pengguna.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.pengguna.*') ? 'bg-emerald-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-300' }}">Kelola Pengguna</a>
            </nav>

            <div class="p-4 border-t border-slate-800 text-xs space-y-2">
                <div class="text-slate-400">Masuk sebagai <strong class="text-white">{{ auth('admin')->user()->name }}</strong></div>
                <div class="flex gap-2">
                    <a href="{{ route('home') }}" class="flex-1 text-center px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200">Lihat Situs</a>
                    <form method="POST" action="{{ route('admin.logout') }}" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full px-2.5 py-1.5 rounded-lg bg-rose-600/20 hover:bg-rose-600/30 text-rose-300 cursor-pointer">Keluar</button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-slate-200 px-6 flex items-center justify-between">
                <h1 class="text-lg font-semibold text-slate-900">@yield('header', 'Dashboard Admin')</h1>
            </header>

            <main class="flex-1 p-6">
                <x-flash-alerts class="mb-4" />

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
