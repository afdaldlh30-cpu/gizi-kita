@extends('layouts.admin')

@section('title', ($exercise->exists ? 'Edit' : 'Tambah').' Olahraga — Admin Gizi-Kita')
@section('header', $exercise->exists ? 'Edit Aktivitas Olahraga' : 'Tambah Aktivitas Olahraga')

@section('content')
<div class="max-w-lg bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
    <form method="POST" action="{{ $exercise->exists ? route('admin.olahraga.update', $exercise) : route('admin.olahraga.store') }}" class="space-y-4">
        @csrf
        @if($exercise->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Aktivitas</label>
            <input type="text" name="name" value="{{ old('name', $exercise->name) }}" required maxlength="120" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Nilai MET</label>
            <input type="number" step="0.1" min="1" max="25" name="met" value="{{ old('met', $exercise->met) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 cursor-pointer">Simpan</button>
            <a href="{{ route('admin.olahraga.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-700">Batal</a>
        </div>
    </form>
</div>
@endsection
