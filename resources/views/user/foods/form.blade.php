@extends('layouts.app')

@section('title', ($food->exists ? 'Edit' : 'Buat').' Makanan Kustom — Gizi-Kita')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
        <h1 class="text-xl font-bold text-slate-900">{{ $food->exists ? 'Edit Makanan Kustom' : 'Buat Makanan Kustom' }}</h1>

        <form method="POST" action="{{ $food->exists ? route('my-foods.update', $food) : route('my-foods.store') }}" class="space-y-4">
            @csrf
            @if($food->exists) @method('PUT') @endif

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Makanan</label>
                <input type="text" name="name" value="{{ old('name', $food->name) }}" required maxlength="150" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Kategori</label>
                    <select name="category_id" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $food->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Takaran Sajian (gram)</label>
                    <input type="number" step="0.1" min="1" max="5000" name="serving_size_g" value="{{ old('serving_size_g', $food->serving_size_g ?? 100) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Kalori (maks 900)</label>
                    <input type="number" step="0.01" min="0" max="900" name="calories" value="{{ old('calories', $food->calories) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Protein (g)</label>
                    <input type="number" step="0.01" min="0" max="100" name="protein" value="{{ old('protein', $food->protein) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Karbo (g)</label>
                    <input type="number" step="0.01" min="0" max="100" name="carbohydrate" value="{{ old('carbohydrate', $food->carbohydrate) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Lemak (g)</label>
                    <input type="number" step="0.01" min="0" max="100" name="fat" value="{{ old('fat', $food->fat) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-700 pt-1">
                <input type="checkbox" name="propose_public" value="1" @checked(old('propose_public', $food->status === 'pending')) class="rounded border-slate-300 text-emerald-600">
                <span>Usulkan ke database umum (diverifikasi oleh admin)</span>
            </label>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 cursor-pointer">Simpan</button>
                <a href="{{ route('my-foods.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-700">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
