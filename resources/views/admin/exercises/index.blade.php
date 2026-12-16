@extends('layouts.admin')

@section('title', 'Data Olahraga (MET) — Admin Gizi-Kita')
@section('header', 'Data Olahraga & Nilai MET')

@section('content')
<div class="space-y-4">
    <div class="flex justify-end">
        <a href="{{ route('admin.olahraga.create') }}" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700">+ Tambah Aktivitas</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3 text-left font-semibold">Nama Aktivitas</th>
                    <th class="px-5 py-3 text-right font-semibold">Nilai MET</th>
                    <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($exercises as $exercise)
                    <tr>
                        <td class="px-5 py-3 font-medium text-slate-900">{{ $exercise->name }}</td>
                        <td class="px-5 py-3 text-right text-slate-700">{{ $exercise->met }}</td>
                        <td class="px-5 py-3 text-right space-x-3">
                            <a href="{{ route('admin.olahraga.edit', $exercise) }}" class="text-xs font-semibold text-emerald-700 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.olahraga.destroy', $exercise) }}" class="inline" onsubmit="return confirm('Hapus aktivitas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
        @if($exercises->hasPages())
            <div class="px-5 py-3 border-t border-slate-100">{{ $exercises->links() }}</div>
        @endif
    </div>
</div>
@endsection
