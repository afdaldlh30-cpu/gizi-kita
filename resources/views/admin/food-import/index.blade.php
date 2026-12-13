@extends('layouts.admin')

@section('title', 'Impor CSV Makanan — Admin Gizi-Kita')
@section('header', 'Impor Massal Data Makanan (CSV)')

@section('content')
<div class="max-w-xl bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
    <p class="text-sm text-slate-600">
        Unggah file CSV dengan header wajib: <code class="px-1.5 py-0.5 rounded bg-slate-100 text-xs">name,category,calories,protein,carbohydrate,fat</code>
        (opsional: <code class="px-1.5 py-0.5 rounded bg-slate-100 text-xs">serving_size_g,fiber,sugar,sodium</code>).
    </p>

    <form method="POST" action="{{ route('admin.makanan-impor.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">File CSV (maks 5 MB)</label>
            <input type="file" name="csv_file" accept=".csv,.txt" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>

        <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 cursor-pointer">
            Impor Data Makanan
        </button>
    </form>
</div>
@endsection
