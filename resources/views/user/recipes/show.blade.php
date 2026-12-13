@extends('layouts.app')

@section('title', $recipe->name.' — Resep Gizi-Kita')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <a href="{{ route('recipes.index') }}" class="text-sm font-medium text-emerald-700 hover:underline">&larr; Kembali ke daftar resep</a>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-5">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">{{ $recipe->name }}</h1>
                <p class="text-sm text-slate-500">Total {{ $recipe->servings }} porsi</p>
            </div>
            <a href="{{ route('recipes.edit', $recipe) }}" class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">Edit Resep</a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
            <div class="rounded-xl bg-emerald-50/70 border border-emerald-200 p-3">
                <div class="text-xs text-emerald-700 font-semibold">Kalori / Porsi</div>
                <div class="text-xl font-extrabold text-emerald-800">{{ number_format($perServing['calories'], 0) }} kkal</div>
            </div>
            <div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
                <div class="text-xs text-slate-500 font-semibold">Karbo</div>
                <div class="text-xl font-extrabold text-slate-900">{{ $perServing['carbohydrate'] }} g</div>
            </div>
            <div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
                <div class="text-xs text-slate-500 font-semibold">Protein</div>
                <div class="text-xl font-extrabold text-slate-900">{{ $perServing['protein'] }} g</div>
            </div>
            <div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
                <div class="text-xs text-slate-500 font-semibold">Lemak</div>
                <div class="text-xl font-extrabold text-slate-900">{{ $perServing['fat'] }} g</div>
            </div>
        </div>

        <div>
            <h2 class="text-sm font-bold text-slate-800 mb-2">Komposisi Bahan</h2>
            <ul class="divide-y divide-slate-100 border border-slate-200 rounded-xl text-sm">
                @foreach($recipe->items as $item)
                    <li class="px-4 py-2.5 flex justify-between">
                        <span class="text-slate-800">{{ $item->food?->name }}</span>
                        <span class="font-semibold text-slate-600">{{ number_format($item->quantity_g, 0) }} g</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <form method="POST" action="{{ route('recipes.add-to-diary', $recipe) }}" class="pt-4 border-t border-slate-200 grid sm:grid-cols-4 gap-3 items-end">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal</label>
                <input type="date" name="logged_at" value="{{ date('Y-m-d') }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Waktu Makan</label>
                <select name="meal_type" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    @foreach(\App\Services\DailySummaryService::MEAL_TYPES as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Porsi</label>
                <input type="number" step="0.25" min="0.25" max="20" name="portions" value="1" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="py-2 px-4 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 cursor-pointer">
                + Masukkan ke Diary
            </button>
        </form>
    </div>
</div>
@endsection
