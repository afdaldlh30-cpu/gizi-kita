@extends('layouts.app')

@section('title', 'Resep Pribadi — Gizi-Kita')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Resep Pribadi</h1>
            <p class="text-sm text-slate-500">Susun resep dari bahan makanan yang tersedia dan masukkan ke diary dalam satu klik.</p>
        </div>
        <a href="{{ route('recipes.create') }}" class="px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700">+ Buat Resep</a>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($recipes as $recipe)
            @php $perServing = $recipe->perServingNutrition(); @endphp
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="font-bold text-slate-900">{{ $recipe->name }}</h2>
                        <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold">{{ $recipe->servings }} porsi</span>
                    </div>
                    <p class="mt-1 text-xs text-slate-500">{{ $recipe->items->count() }} bahan makanan</p>
                    <div class="mt-3 text-sm font-bold text-emerald-700">{{ number_format($perServing['calories'], 0) }} kkal / porsi</div>
                    <div class="text-xs text-slate-500">K {{ $perServing['carbohydrate'] }}g &bull; P {{ $perServing['protein'] }}g &bull; L {{ $perServing['fat'] }}g</div>
                </div>

                <div class="flex items-center justify-between pt-3 border-t border-slate-100 text-xs font-semibold">
                    <a href="{{ route('recipes.show', $recipe) }}" class="text-emerald-700 hover:underline">Detail &amp; Pakai &rarr;</a>
                    <div class="space-x-3">
                        <a href="{{ route('recipes.edit', $recipe) }}" class="text-slate-600 hover:underline">Edit</a>
                        <form method="POST" action="{{ route('recipes.destroy', $recipe) }}" class="inline" onsubmit="return confirm('Hapus resep ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:underline cursor-pointer">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="sm:col-span-2 lg:col-span-3 bg-white rounded-2xl border border-slate-200 p-8 text-center text-sm text-slate-400">
                Belum ada resep pribadi. Klik "+ Buat Resep" untuk mulai menyusun resep Anda.
            </div>
        @endforelse
    </div>

    @if($recipes->hasPages())
        <div>{{ $recipes->links() }}</div>
    @endif
</div>
@endsection
