@extends('layouts.app')

@section('title', 'Artikel Edukasi Gizi — Gizi-Kita')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Artikel Edukasi Gizi</h1>
            <p class="mt-1 text-slate-600 text-sm">Temukan panduan gizi seimbang, pola makan sehat, dan tips kesehatan harian.</p>
        </div>

        <form method="GET" action="{{ route('articles.index') }}" class="flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari artikel..." class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none">
            <select name="kategori" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->slug }}" @selected(request('kategori') === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 cursor-pointer">Filter</button>
        </form>
    </div>

    <div class="grid md:grid-cols-3 gap-6">
        @forelse($articles as $article)
            <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm flex flex-col">
                @if($thumbnailUrl = $article->thumbnailUrl())
                    <div class="h-44 w-full bg-white border-b border-slate-100 flex items-center justify-center overflow-hidden p-3">
                        <img src="{{ $thumbnailUrl }}" alt="{{ $article->title }}" class="h-full w-full object-contain">
                    </div>
                @else
                    <div class="h-44 bg-gradient-to-br from-emerald-100 to-teal-50 flex items-center justify-center text-emerald-700 font-semibold text-sm">
                        {{ $article->category->name }}
                    </div>
                @endif
                <div class="p-5 flex-1 flex flex-col">
                    <div class="flex items-center justify-between text-xs text-slate-500">
                        <span class="font-semibold text-emerald-700">{{ $article->category->name }}</span>
                        <span>{{ $article->published_at?->format('d M Y') }}</span>
                    </div>
                    <h2 class="mt-2 text-lg font-bold text-slate-900">
                        <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-emerald-700">{{ $article->title }}</a>
                    </h2>
                    <p class="mt-2 text-sm text-slate-600 flex-1">{{ $article->excerpt }}</p>
                    <a href="{{ route('articles.show', $article->slug) }}" class="mt-4 text-sm font-semibold text-emerald-700 hover:underline">Baca selengkapnya &rarr;</a>
                </div>
            </article>
        @empty
            <div class="col-span-3 rounded-2xl bg-white border border-slate-200 p-8 text-center text-slate-500">
                Tidak ada artikel yang sesuai dengan pencarian Anda.
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $articles->links() }}
    </div>
</div>
@endsection
