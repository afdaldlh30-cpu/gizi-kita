@extends('layouts.app')

@section('title', 'Makanan Saya — Gizi-Kita')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Makanan Kustom Saya</h1>
            <p class="text-sm text-slate-500">Buat daftar makanan pribadi atau usulkan ke database umum Gizi-Kita.</p>
        </div>
        <a href="{{ route('my-foods.create') }}" class="px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700">+ Buat Makanan</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3 text-left font-semibold">Nama</th>
                        <th class="px-5 py-3 text-left font-semibold">Kategori</th>
                        <th class="px-5 py-3 text-right font-semibold">Kalori</th>
                        <th class="px-5 py-3 text-left font-semibold">Status</th>
                        <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($foods as $food)
                        <tr>
                            <td class="px-5 py-3 font-semibold text-slate-900">{{ $food->name }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $food->category->name }}</td>
                            <td class="px-5 py-3 text-right font-medium text-emerald-700">{{ number_format($food->calories, 0) }} kkal</td>
                            <td class="px-5 py-3">
                                @if($food->status === 'pending')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-800">Menunggu Verifikasi</span>
                                @elseif($food->status === 'rejected')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-50 text-rose-700">Ditolak (Pribadi)</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">Pribadi</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-right space-x-3 whitespace-nowrap">
                                <a href="{{ route('my-foods.edit', $food) }}" class="text-xs font-semibold text-emerald-700 hover:underline">Edit</a>
                                <form method="POST" action="{{ route('my-foods.destroy', $food) }}" class="inline" onsubmit="return confirm('Hapus makanan kustom ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-slate-400">Belum ada makanan kustom.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($foods->hasPages())
            <div class="px-5 py-3 border-t border-slate-100">{{ $foods->links() }}</div>
        @endif
    </div>
</div>
@endsection
