@extends('layouts.app')

@section('title', $article->title.' — Gizi-Kita')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="{{ route('articles.index') }}" class="text-sm font-medium text-emerald-700 hover:underline">&larr; Kembali ke daftar artikel</a>

    <article class="mt-4 bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        @if($article->thumbnail)
            <img src="{{ asset('storage/'.$article->thumbnail) }}" alt="{{ $article->title }}" class="w-full max-h-96 object-cover">
        @endif
        <div class="p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500">
                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-semibold">{{ $article->category->name }}</span>
                <span>Ditulis oleh {{ $article->admin->name }}</span>
                <span>&bull;</span>
                <span>{{ $article->published_at?->format('d F Y') }}</span>
            </div>

            <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $article->title }}</h1>
            <p class="mt-3 text-slate-600 text-base border-l-4 border-emerald-500 pl-4 italic">{{ $article->excerpt }}</p>

            <div class="mt-6 space-y-4 text-slate-700 leading-relaxed [&_h2]:text-xl [&_h2]:font-bold [&_h2]:text-slate-900 [&_h3]:text-lg [&_h3]:font-bold [&_h3]:text-slate-900 [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:list-decimal [&_ol]:pl-5 [&_blockquote]:border-l-4 [&_blockquote]:border-slate-300 [&_blockquote]:pl-4 [&_blockquote]:italic">
                {!! $article->content !!}
            </div>
        </div>
    </article>

    @if($related->isNotEmpty())
        <section class="mt-10">
            <h2 class="text-xl font-bold text-slate-900 mb-4">Artikel Terkait</h2>
            <div class="grid sm:grid-cols-3 gap-4">
                @foreach($related as $item)
                    <a href="{{ route('articles.show', $item->slug) }}" class="bg-white rounded-xl border border-slate-200 p-4 hover:border-emerald-300 transition">
                        <span class="text-xs font-semibold text-emerald-700">{{ $item->category->name }}</span>
                        <h3 class="mt-1 font-bold text-slate-900 text-sm line-clamp-2">{{ $item->title }}</h3>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
