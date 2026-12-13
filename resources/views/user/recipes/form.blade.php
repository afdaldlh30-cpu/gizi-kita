@extends('layouts.app')

@section('title', ($recipe->exists ? 'Edit' : 'Buat').' Resep — Gizi-Kita')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-5">
        <h1 class="text-xl font-bold text-slate-900">{{ $recipe->exists ? 'Edit Resep Pribadi' : 'Buat Resep Pribadi' }}</h1>

        <form method="POST" action="{{ $recipe->exists ? route('recipes.update', $recipe) : route('recipes.store') }}" class="space-y-5">
            @csrf
            @if($recipe->exists) @method('PUT') @endif

            <div class="grid sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Resep</label>
                    <input type="text" name="name" value="{{ old('name', $recipe->name) }}" required maxlength="150" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Jumlah Porsi</label>
                    <input type="number" name="servings" min="1" max="50" value="{{ old('servings', $recipe->servings ?? 1) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>

            <div class="space-y-3">
                <label class="block text-sm font-semibold text-slate-700">Cari &amp; Tambah Bahan Makanan</label>
                <input type="text" id="recipe-food-search" placeholder="Ketik nama bahan (mis. Nasi, Telur, Minyak)..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                <div id="recipe-search-results" class="hidden max-h-44 overflow-y-auto divide-y divide-slate-100 border border-slate-200 rounded-xl text-sm"></div>
            </div>

            <div class="space-y-2">
                <h2 class="text-sm font-semibold text-slate-700">Daftar Bahan</h2>
                <div id="recipe-items-list" class="space-y-2">
                    @foreach($recipe->items as $idx => $item)
                        <div class="flex items-center gap-3 bg-slate-50 rounded-xl p-3 border border-slate-200">
                            <input type="hidden" name="items[{{ $idx }}][food_id]" value="{{ $item->food_id }}">
                            <div class="flex-1 text-sm font-medium text-slate-800">{{ $item->food?->name }}</div>
                            <input type="number" step="0.1" min="0.1" max="5000" name="items[{{ $idx }}][quantity_g]" value="{{ number_format($item->quantity_g, 1, '.', '') }}" required class="w-24 rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm text-right">
                            <span class="text-xs text-slate-500">g</span>
                            <button type="button" onclick="this.parentElement.remove()" class="text-xs font-semibold text-rose-600 cursor-pointer">Hapus</button>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 cursor-pointer">Simpan Resep</button>
                <a href="{{ route('recipes.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-700">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let itemIdx = {{ $recipe->items->count() }};
    let recipeTimer = null;

    function addIngredient(food) {
        const list = document.getElementById('recipe-items-list');
        const row = document.createElement('div');
        row.className = 'flex items-center gap-3 bg-slate-50 rounded-xl p-3 border border-slate-200';
        row.innerHTML = `
            <input type="hidden" name="items[${itemIdx}][food_id]" value="${food.id}">
            <div class="flex-1 text-sm font-medium text-slate-800">${food.name}</div>
            <input type="number" step="0.1" min="0.1" max="5000" name="items[${itemIdx}][quantity_g]" value="${food.serving_size_g || 100}" required class="w-24 rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm text-right">
            <span class="text-xs text-slate-500">g</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-xs font-semibold text-rose-600 cursor-pointer">Hapus</button>
        `;
        list.appendChild(row);
        itemIdx++;
        document.getElementById('recipe-search-results').classList.add('hidden');
        document.getElementById('recipe-food-search').value = '';
    }

    document.getElementById('recipe-food-search').addEventListener('input', function (e) {
        const q = e.target.value.trim();
        clearTimeout(recipeTimer);
        const box = document.getElementById('recipe-search-results');
        if (!q) {
            box.classList.add('hidden');
            return;
        }
        recipeTimer = setTimeout(async () => {
            const res = await fetch(`{{ route('api.foods.search') }}?q=${encodeURIComponent(q)}`);
            const items = await res.json();
            box.innerHTML = '';
            items.forEach(item => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'w-full text-left px-3 py-2 hover:bg-emerald-50 flex justify-between cursor-pointer';
                btn.innerHTML = `<span>${item.name}</span><span class="text-xs text-emerald-700 font-semibold">${Math.round(item.calories)} kkal/100g</span>`;
                btn.onclick = () => addIngredient(item);
                box.appendChild(btn);
            });
            box.classList.toggle('hidden', items.length === 0);
        }, 250);
    });
</script>
@endpush
