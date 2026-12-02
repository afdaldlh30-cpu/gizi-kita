@extends('layouts.app')

@section('title', 'Informasi Kandungan Gizi Makanan — Gizi-Kita')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Kandungan Gizi Makanan</h1>
            <p class="mt-1 text-slate-600 text-sm">Informasi kalori, protein, karbohidrat, dan lemak per 100 gram sajian.</p>
        </div>

        <form method="GET" action="{{ route('foods.index') }}" class="flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama makanan..." class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none">
            <select name="kategori" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->slug }}" @selected(request('kategori') === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 cursor-pointer">Cari</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3.5 text-left font-semibold">Nama Makanan</th>
                        <th class="px-5 py-3.5 text-left font-semibold">Kategori</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Takaran</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Kalori (kkal)</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Protein (g)</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Karbohidrat (g)</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Lemak (g)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($foods as $food)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3.5 font-semibold text-slate-900">
                                <a href="{{ route('foods.show', $food) }}" class="hover:text-emerald-700">{{ $food->name }}</a>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">{{ $food->category->name }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-right text-slate-600">{{ number_format($food->serving_size_g, 0) }} g</td>
                            <td class="px-5 py-3.5 text-right font-semibold text-slate-900">{{ number_format($food->calories, 1) }}</td>
                            <td class="px-5 py-3.5 text-right text-slate-700">{{ number_format($food->protein, 1) }}</td>
                            <td class="px-5 py-3.5 text-right text-slate-700">{{ number_format($food->carbohydrate, 1) }}</td>
                            <td class="px-5 py-3.5 text-right text-slate-700">{{ number_format($food->fat, 1) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-slate-500">Data makanan tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $foods->links() }}
    </div>
</div>
@endsection
