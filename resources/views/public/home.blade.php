@extends('layouts.app')

@section('title', 'Gizi-Kita — Edukasi Gizi, Kandungan Makanan & Pemantauan IMT')

@section('content')
    <section class="bg-gradient-to-br from-emerald-700 via-emerald-600 to-teal-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 grid md:grid-cols-2 gap-10 items-center">
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-white/15 text-emerald-50 text-xs font-semibold tracking-wide mb-4">
                    Platform Edukasi Gizi Seimbang
                </span>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight">
                    Kenali Gizi Makanan &amp; Pantau IMT Anda Secara Berkala
                </h1>
                <p class="mt-4 text-emerald-50/90 text-base sm:text-lg leading-relaxed">
                    Gizi-Kita membantu masyarakat memahami gizi seimbang, mengecek kandungan nutrisi makanan per 100 gram, menghitung IMT dewasa, dan memantau perkembangan berat badan.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('bmi.index') }}" class="px-5 py-3 rounded-xl bg-white text-emerald-700 font-semibold shadow hover:bg-emerald-50 transition">
                        Hitung IMT Sekarang
                    </a>
                    <a href="{{ route('foods.index') }}" class="px-5 py-3 rounded-xl bg-emerald-800/60 text-white font-semibold border border-white/20 hover:bg-emerald-800 transition">
                        Cek Kandungan Makanan
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="rounded-2xl bg-white/10 backdrop-blur p-5 border border-white/15">
                    <div class="text-2xl font-bold">Edukasi Gizi</div>
                    <p class="mt-1 text-sm text-emerald-50/85">Artikel terkurasi seputar gizi seimbang &amp; pola makan sehat.</p>
                </div>
                <div class="rounded-2xl bg-white/10 backdrop-blur p-5 border border-white/15">
                    <div class="text-2xl font-bold">Data Nutrisi</div>
                    <p class="mt-1 text-sm text-emerald-50/85">Kalori, protein, karbohidrat, dan lemak per 100 g makanan.</p>
                </div>
                <div class="rounded-2xl bg-white/10 backdrop-blur p-5 border border-white/15">
                    <div class="text-2xl font-bold">Kalkulator IMT</div>
                    <p class="mt-1 text-sm text-emerald-50/85">Perhitungan otomatis mengacu pada kategori Kemenkes RI.</p>
                </div>
                <div class="rounded-2xl bg-white/10 backdrop-blur p-5 border border-white/15">
                    <div class="text-2xl font-bold">Grafik Pantau</div>
                    <p class="mt-1 text-sm text-emerald-50/85">Catat berat &amp; tinggi badan lalu lihat grafik progres Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Artikel Edukasi Terbaru</h2>
                <p class="text-sm text-slate-500">Pelajari prinsip gizi seimbang untuk hidup lebih sehat.</p>
            </div>
            <a href="{{ route('articles.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline">Lihat semua &rarr;</a>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            @forelse($latestArticles as $article)
                <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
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
                        <span class="text-xs font-semibold text-emerald-700 uppercase tracking-wide">{{ $article->category->name }}</span>
                        <h3 class="mt-1.5 text-lg font-bold text-slate-900 line-clamp-2">
                            <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-emerald-700">{{ $article->title }}</a>
                        </h3>
                        <p class="mt-2 text-sm text-slate-600 line-clamp-3 flex-1">{{ $article->excerpt }}</p>
                        <a href="{{ route('articles.show', $article->slug) }}" class="mt-4 inline-flex items-center text-sm font-semibold text-emerald-700 hover:underline">
                            Baca selengkapnya &rarr;
                        </a>
                    </div>
                </article>
            @empty
                <p class="text-slate-500 text-sm col-span-3">Belum ada artikel yang diterbitkan.</p>
            @endforelse
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Informasi Kandungan Gizi Makanan</h2>
                <p class="text-sm text-slate-500">Nilai gizi rata-rata per 100 gram bahan makanan.</p>
            </div>
            <a href="{{ route('foods.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline">Lihat semua &rarr;</a>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($featuredFoods as $food)
                <a href="{{ route('foods.show', $food) }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:border-emerald-300 hover:shadow-sm transition">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="text-xs font-medium text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full">{{ $food->category->name }}</span>
                            <h3 class="mt-2 font-bold text-slate-900">{{ $food->name }}</h3>
                        </div>
                        <span class="text-sm font-bold text-slate-800">{{ number_format($food->calories, 0) }} kkal</span>
                    </div>
                    <div class="mt-4 grid grid-cols-3 gap-2 text-xs text-slate-600 border-t border-slate-100 pt-3">
                        <div>Protein: <strong class="text-slate-800">{{ $food->protein }} g</strong></div>
                        <div>Karbo: <strong class="text-slate-800">{{ $food->carbohydrate }} g</strong></div>
                        <div>Lemak: <strong class="text-slate-800">{{ $food->fat }} g</strong></div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endsection
