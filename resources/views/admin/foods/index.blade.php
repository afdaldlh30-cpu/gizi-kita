@extends('layouts.admin')

@section('title', 'Kelola Makanan — Admin Gizi-Kita')
@section('header', 'Kelola Data Makanan')

@section('content')
<div class="space-y-4">
    <div class="flex justify-end">
        <a href="{{ route('admin.makanan.create') }}" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700">+ Tambah Makanan</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3 text-left font-semibold">Nama</th>
                        <th class="px-5 py-3 text-left font-semibold">Kategori</th>
                        <th class="px-5 py-3 text-right font-semibold">Kalori</th>
                        <th class="px-5 py-3 text-right font-semibold">P / K / L (g)</th>
                        <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($foods as $food)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-semibold text-slate-900">{{ $food->name }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $food->category->name }}</td>
                            <td class="px-5 py-3 text-right font-medium">{{ $food->calories }} kkal</td>
                            <td class="px-5 py-3 text-right text-slate-600">{{ $food->protein }} / {{ $food->carbohydrate }} / {{ $food->fat }}</td>
                            <td class="px-5 py-3 text-right whitespace-nowrap space-x-3">
                                <a href="{{ route('admin.makanan.edit', $food) }}" class="text-xs font-semibold text-emerald-700 hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.makanan.destroy', $food) }}" class="inline" onsubmit="return confirm('Hapus data makanan ini?')">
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
        @if($foods->hasPages())
            <div class="px-5 py-3 border-t border-slate-100">{{ $foods->links() }}</div>
        @endif
    </div>
</div>
@endsection
