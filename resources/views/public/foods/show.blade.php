@extends('layouts.app')

@section('title', $food->name.' — Gizi-Kita')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <a href="{{ route('foods.index') }}" class="text-sm font-medium text-emerald-700 hover:underline">&larr; Kembali ke daftar makanan</a>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">{{ $food->category->name }}</span>
                <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $food->name }}</h1>
                <p class="mt-1 text-sm text-slate-500">Informasi nilai gizi per {{ number_format($food->serving_size_g, 0) }} gram bahan makanan.</p>
            </div>

            @auth('web')
                <form method="POST" action="{{ $isFavorite ? route('favorites.destroy', $food) : route('favorites.store', $food) }}">
                    @csrf
                    @if($isFavorite) @method('DELETE') @endif
                    <button type="submit" class="px-4 py-2 rounded-xl text-sm font-semibold border transition cursor-pointer {{ $isFavorite ? 'bg-amber-50 border-amber-300 text-amber-800' : 'border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                        {{ $isFavorite ? '★ Favorit' : '☆ Tambah Favorit' }}
                    </button>
                </form>
            @endauth
        </div>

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

        @if($food->fiber !== null || $food->sugar !== null || $food->sodium !== null)
            <div class="mt-4 grid grid-cols-3 gap-4 text-center">
                <div class="rounded-xl bg-slate-50/70 border border-slate-200 p-3">
                    <div class="text-xs text-slate-500">Serat</div>
                    <div class="font-bold text-slate-800">{{ $food->fiber !== null ? number_format($food->fiber, 1).' g' : '-' }}</div>
                </div>
                <div class="rounded-xl bg-slate-50/70 border border-slate-200 p-3">
                    <div class="text-xs text-slate-500">Gula</div>
                    <div class="font-bold text-slate-800">{{ $food->sugar !== null ? number_format($food->sugar, 1).' g' : '-' }}</div>
                </div>
                <div class="rounded-xl bg-slate-50/70 border border-slate-200 p-3">
                    <div class="text-xs text-slate-500">Natrium</div>
                    <div class="font-bold text-slate-800">{{ $food->sodium !== null ? number_format($food->sodium, 1).' mg' : '-' }}</div>
                </div>
            </div>
        @endif

        @auth('web')
            <form method="POST" action="{{ route('diary.store') }}" class="mt-6 pt-6 border-t border-slate-200 grid sm:grid-cols-4 gap-3 items-end">
                @csrf
                <input type="hidden" name="food_id" value="{{ $food->id }}">
                <input type="hidden" name="logged_at" value="{{ date('Y-m-d') }}">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Waktu Makan</label>
                    <select name="meal_type" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        @foreach(\App\Services\DailySummaryService::MEAL_TYPES as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Jumlah (gram)</label>
                    <input type="number" step="0.1" min="1" max="5000" name="quantity_g" value="{{ number_format($food->serving_size_g, 0, '.', '') }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="w-full py-2 px-4 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition cursor-pointer">
                        + Tambah ke Diary Hari Ini
                    </button>
                </div>
            </form>
        @endauth
    </div>

    @if(isset($relatedArticles) && $relatedArticles->isNotEmpty())
        <div>
            <h2 class="text-lg font-bold text-slate-900 mb-3">Artikel Edukasi Terkait</h2>
            <div class="grid sm:grid-cols-3 gap-4">
                @foreach($relatedArticles as $article)
                    <a href="{{ route('articles.show', $article->slug) }}" class="bg-white rounded-2xl border border-slate-200 p-4 hover:border-emerald-300 transition">
                        <span class="text-xs font-semibold text-emerald-700">{{ $article->category->name }}</span>
                        <h3 class="mt-1 font-bold text-sm text-slate-900 line-clamp-2">{{ $article->title }}</h3>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
