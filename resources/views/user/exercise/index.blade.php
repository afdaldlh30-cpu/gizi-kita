@extends('layouts.app')

@section('title', 'Catatan Olahraga — Gizi-Kita')

@section('content')
@php
    $prevDate = $date->copy()->subDay()->toDateString();
    $nextDate = $date->copy()->addDay()->toDateString();
@endphp
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Catatan Olahraga</h1>
            <p class="text-sm text-slate-500">Hitung kalori terbakar otomatis berdasarkan nilai MET dan berat badan ({{ number_format($weightKg, 1) }} kg).</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('exercise.index', ['tanggal' => $prevDate]) }}" class="px-3 py-2 rounded-xl border border-slate-200 bg-white text-sm font-semibold text-slate-700">&larr;</a>
            <form method="GET" action="{{ route('exercise.index') }}">
                <input type="date" name="tanggal" value="{{ $date->toDateString() }}" onchange="this.form.submit()" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold">
            </form>
            <a href="{{ route('exercise.index', ['tanggal' => $nextDate]) }}" class="px-3 py-2 rounded-xl border border-slate-200 bg-white text-sm font-semibold text-slate-700">&rarr;</a>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <form method="POST" action="{{ route('exercise.store') }}" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4 h-fit">
            @csrf
            <h2 class="font-bold text-slate-900">Catat Aktivitas</h2>
            <input type="hidden" name="logged_at" value="{{ $date->toDateString() }}">

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Jenis Olahraga</label>
                <select name="exercise_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    @foreach($exercises as $ex)
                        <option value="{{ $ex->id }}">{{ $ex->name }} (MET {{ $ex->met }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Durasi (menit)</label>
                <input type="number" name="duration_min" min="1" max="720" value="30" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>

            <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 cursor-pointer">
                Simpan Aktivitas
            </button>
        </form>

        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-bold text-slate-900">Aktivitas Tanggal {{ $date->format('d M Y') }}</h2>
                <span class="text-sm font-bold text-emerald-700">Total: {{ number_format($totalBurned, 0) }} kkal</span>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($logs as $log)
                    <div class="px-5 py-3.5 flex items-center justify-between gap-4 text-sm">
                        <div>
                            <div class="font-semibold text-slate-900">{{ $log->exercise->name }}</div>
                            <div class="text-xs text-slate-500">{{ $log->duration_min }} menit &bull; MET {{ $log->exercise->met }}</div>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="font-bold text-emerald-700">-{{ number_format($log->calories_burned, 0) }} kkal</span>
                            <form method="POST" action="{{ route('exercise.destroy', $log) }}" onsubmit="return confirm('Hapus catatan olahraga ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-sm text-slate-400">Belum ada aktivitas olahraga dicatat pada tanggal ini.</div>
                @endforelse
            </div>
        </div>
    </div>

    <x-disclaimer :text="$disclaimer" />
</div>
@endsection
