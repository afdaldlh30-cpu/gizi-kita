@extends('layouts.admin')

@section('title', 'Dashboard Admin — Gizi-Kita')
@section('header', 'Dashboard Ringkas')

@section('content')
<div class="space-y-6">
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold uppercase text-slate-500">Total Pengguna</div>
            <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['users'] }}</div>
            <div class="mt-1 text-xs text-emerald-700">{{ $stats['active_users'] }} terverifikasi</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold uppercase text-slate-500">Total Artikel</div>
            <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['articles'] }}</div>
            <div class="mt-1 text-xs text-emerald-700">{{ $stats['published_articles'] }} terbit</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold uppercase text-slate-500">Data Makanan</div>
            <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['foods'] }}</div>
            <div class="mt-1 text-xs text-slate-500">Entri gizi per 100 g</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold uppercase text-slate-500">Catatan Pengukuran</div>
            <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['measurements'] }}</div>
            <div class="mt-1 text-xs text-slate-500">Total riwayat pengguna</div>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-slate-900">Artikel Terbaru</h2>
                <a href="{{ route('admin.artikel.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline">Kelola &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100 text-sm">
                @foreach($latestArticles as $article)
                    <div class="py-2.5 flex items-center justify-between gap-3">
                        <div>
                            <div class="font-semibold text-slate-800">{{ $article->title }}</div>
                            <div class="text-xs text-slate-500">{{ $article->category->name }}</div>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $article->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                            {{ $article->is_published ? 'Terbit' : 'Draft' }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-slate-900">Pengguna Terbaru</h2>
                <a href="{{ route('admin.pengguna.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline">Kelola &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100 text-sm">
                @foreach($latestUsers as $user)
                    <div class="py-2.5 flex items-center justify-between gap-3">
                        <div>
                            <div class="font-semibold text-slate-800">{{ $user->name }}</div>
                            <div class="text-xs text-slate-500">{{ $user->email }}</div>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $user->email_verified_at ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                            {{ $user->email_verified_at ? 'Terverifikasi' : 'Belum Verifikasi' }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
