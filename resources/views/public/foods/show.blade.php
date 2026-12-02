@extends('layouts.app')

@section('title', $food->name.' — Gizi-Kita')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="{{ route('foods.index') }}" class="text-sm font-medium text-emerald-700 hover:underline">&larr; Kembali ke daftar makanan</a>

    <div class="mt-4 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">{{ $food->category->name }}</span>
        <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $food->name }}</h1>
        <p class="mt-1 text-sm text-slate-500">Informasi nilai gizi per {{ number_format($food->serving_size_g, 0) }} gram bahan makanan.</p>

        <div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-center">
                <div class="text-xs text-slate-500 uppercase font-semibold">Kalori</div>
                <div class="mt-1 text-2xl font-extrabold text-emerald-700">{{ number_format($food->calories, 1) }}</div>
                <div class="text-xs text-slate-500">kkal</div>
            </div>
            <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-center">
                <div class="text-xs text-slate-500 uppercase font-semibold">Protein</div>
                <div class="mt-1 text-2xl font-extrabold text-slate-900">{{ number_format($food->protein, 1) }}</div>
                <div class="text-xs text-slate-500">gram</div>
            </div>
            <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-center">
                <div class="text-xs text-slate-500 uppercase font-semibold">Karbohidrat</div>
                <div class="mt-1 text-2xl font-extrabold text-slate-900">{{ number_format($food->carbohydrate, 1) }}</div>
                <div class="text-xs text-slate-500">gram</div>
            </div>
            <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-center">
                <div class="text-xs text-slate-500 uppercase font-semibold">Lemak</div>
                <div class="mt-1 text-2xl font-extrabold text-slate-900">{{ number_format($food->fat, 1) }}</div>
                <div class="text-xs text-slate-500">gram</div>
            </div>
        </div>
    </div>
</div>
@endsection
