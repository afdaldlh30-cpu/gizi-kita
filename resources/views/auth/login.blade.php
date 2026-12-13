@extends('layouts.app')

@section('title', 'Masuk Akun — Gizi-Kita')

@section('content')
<div class="max-w-md mx-auto px-4 py-14">
    <div class="bg-white rounded-2xl border border-slate-200 p-7 shadow-sm">
        <h1 class="text-2xl font-bold text-slate-900">Masuk ke Gizi-Kita</h1>
        <p class="mt-1 text-sm text-slate-500">Pantau berat badan, tinggi badan, dan IMT Anda.</p>

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Pengguna atau Email</label>
                <input type="text" name="login" value="{{ old('login', old('email')) }}" placeholder="Masukkan nama atau email" required autofocus class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                <span>Ingat saya</span>
            </label>

            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 text-white font-semibold text-sm hover:bg-emerald-700 transition cursor-pointer">
                Masuk
            </button>
        </form>

        <p class="mt-5 text-center text-sm text-slate-500">
            Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-emerald-700 hover:underline">Daftar sekarang</a>
        </p>
    </div>
</div>
@endsection
