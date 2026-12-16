<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Gizi-Kita</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-gizi-kita.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-900 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl p-8 shadow-2xl">
        <div class="mb-6">
            <img src="{{ asset('images/logo-gizi-kita.png') }}" alt="Gizi-Kita" class="h-12 w-auto object-contain mb-3">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Portal Admin Gizi-Kita</h1>
                <p class="text-xs text-slate-500">Khusus pengelola konten &amp; data aplikasi</p>
            </div>
        </div>

        <x-flash-alerts class="mb-4" />

        <form method="POST" action="{{ route('admin.login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nama atau Email Admin</label>
                <input type="text" name="login" value="{{ old('login', old('email')) }}" placeholder="Masukkan nama atau email admin" required autofocus class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
            </div>
            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 text-white font-semibold text-sm hover:bg-slate-800 transition cursor-pointer">
                Masuk sebagai Admin
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('home') }}" class="text-xs text-slate-500 hover:text-emerald-700">&larr; Kembali ke beranda publik</a>
        </div>
    </div>
</body>
</html>
