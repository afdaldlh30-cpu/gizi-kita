@extends('layouts.admin')

@section('title', 'Usulan Makanan — Admin Gizi-Kita')
@section('header', 'Verifikasi Usulan Makanan')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
            <tr>
                <th class="px-5 py-3 text-left font-semibold">Nama Makanan</th>
                <th class="px-5 py-3 text-left font-semibold">Kategori</th>
                <th class="px-5 py-3 text-right font-semibold">Kalori / 100g</th>
                <th class="px-5 py-3 text-right font-semibold">P / K / L (g)</th>
                <th class="px-5 py-3 text-right font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($suggestions as $item)
                <tr>
                    <td class="px-5 py-3 font-semibold text-slate-900">{{ $item->name }}</td>
                    <td class="px-5 py-3 text-slate-600">{{ $item->category->name }}</td>
                    <td class="px-5 py-3 text-right font-medium text-emerald-700">{{ number_format($item->calories, 1) }} kkal</td>
                    <td class="px-5 py-3 text-right text-slate-600">{{ $item->protein }} / {{ $item->carbohydrate }} / {{ $item->fat }}</td>
                    <td class="px-5 py-3 text-right space-x-2 whitespace-nowrap">
                        <form method="POST" action="{{ route('admin.usulan-makanan.approve', $item) }}" class="inline">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="px-3 py-1 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 cursor-pointer">Setujui</button>
                        </form>
                        <form method="POST" action="{{ route('admin.usulan-makanan.reject', $item) }}" class="inline">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="px-3 py-1 rounded-lg bg-rose-50 text-rose-700 text-xs font-semibold hover:bg-rose-100 cursor-pointer">Tolak</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-5 py-8 text-center text-slate-400">Tidak ada usulan makanan yang menunggu verifikasi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
    @if($suggestions->hasPages())
        <div class="px-5 py-3 border-t border-slate-100">{{ $suggestions->links() }}</div>
    @endif
</div>
@endsection
