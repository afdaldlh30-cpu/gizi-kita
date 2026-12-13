@extends('layouts.admin')

@section('title', ($food->exists ? 'Edit' : 'Tambah').' Makanan — Admin Gizi-Kita')
@section('header', $food->exists ? 'Edit Data Makanan' : 'Tambah Data Makanan')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
    <form method="POST" action="{{ $food->exists ? route('admin.makanan.update', $food) : route('admin.makanan.store') }}" class="space-y-4">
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
                <input type="number" step="0.1" min="1" name="serving_size_g" value="{{ old('serving_size_g', $food->serving_size_g ?? 100) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Kalori (kkal)</label>
                <input type="number" step="0.01" min="0" name="calories" value="{{ old('calories', $food->calories) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Protein (g)</label>
                <input type="number" step="0.01" min="0" name="protein" value="{{ old('protein', $food->protein) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Karbohidrat (g)</label>
                <input type="number" step="0.01" min="0" name="carbohydrate" value="{{ old('carbohydrate', $food->carbohydrate) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Lemak (g)</label>
                <input type="number" step="0.01" min="0" name="fat" value="{{ old('fat', $food->fat) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Serat (g) <span class="text-slate-400">opsional</span></label>
                <input type="number" step="0.01" min="0" name="fiber" value="{{ old('fiber', $food->fiber) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Gula (g) <span class="text-slate-400">opsional</span></label>
                <input type="number" step="0.01" min="0" name="sugar" value="{{ old('sugar', $food->sugar) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Natrium (mg) <span class="text-slate-400">opsional</span></label>
                <input type="number" step="0.01" min="0" name="sodium" value="{{ old('sodium', $food->sodium) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 cursor-pointer">Simpan</button>
            <a href="{{ route('admin.makanan.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-700">Batal</a>
        </div>
    </form>
</div>
@endsection
