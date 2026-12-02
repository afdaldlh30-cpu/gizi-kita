@extends('layouts.admin')

@section('title', 'Kategori Makanan — Admin Gizi-Kita')
@section('header', 'Kategori Makanan')

@section('content')
<div class="grid md:grid-cols-3 gap-6">
    <form method="POST" action="{{ route('admin.kategori-makanan.store') }}" class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm h-fit space-y-3">
        @csrf
        <h2 class="font-bold text-slate-900">Tambah Kategori</h2>
        <input type="text" name="name" required placeholder="Nama kategori..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        <button type="submit" class="w-full py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 cursor-pointer">Tambah</button>
    </form>

    <div class="md:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3 text-left font-semibold">Nama</th>
                    <th class="px-5 py-3 text-right font-semibold">Jumlah Makanan</th>
                    <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($categories as $category)
                    <tr>
                        <td class="px-5 py-3 font-medium text-slate-900">{{ $category->name }}</td>
                        <td class="px-5 py-3 text-right text-slate-600">{{ $category->foods_count }}</td>
                        <td class="px-5 py-3 text-right">
                            <form method="POST" action="{{ route('admin.kategori-makanan.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini beserta data makanannya?')">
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
</div>
@endsection
