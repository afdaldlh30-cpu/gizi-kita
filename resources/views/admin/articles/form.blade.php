@extends('layouts.admin')

@section('title', ($article->exists ? 'Edit' : 'Tambah').' Artikel — Admin Gizi-Kita')
@section('header', $article->exists ? 'Edit Artikel' : 'Tambah Artikel Baru')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
    <form method="POST" action="{{ $article->exists ? route('admin.artikel.update', $article) : route('admin.artikel.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @if($article->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Judul Artikel</label>
            <input type="text" name="title" value="{{ old('title', $article->title) }}" required maxlength="200" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Kategori</label>
            <select name="category_id" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $article->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Ringkasan (Excerpt)</label>
            <textarea name="excerpt" rows="2" required maxlength="300" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('excerpt', $article->excerpt) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Konten Artikel</label>
            <textarea name="content" rows="10" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-mono">{{ old('content', $article->content) }}</textarea>
            <p class="mt-1 text-xs text-slate-400">Mendukung tag HTML dasar (&lt;p&gt;, &lt;h2&gt;, &lt;h3&gt;, &lt;ul&gt;, &lt;ol&gt;, &lt;li&gt;, &lt;strong&gt;, &lt;blockquote&gt;).</p>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Thumbnail (jpg, png, webp, maks 2 MB)</label>
            <input type="file" name="thumbnail" accept=".jpg,.jpeg,.png,.webp" class="w-full text-sm text-slate-600">
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $article->is_published)) class="rounded border-slate-300 text-emerald-600">
            <span>Terbitkan artikel sekarang</span>
        </label>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 cursor-pointer">Simpan</button>
            <a href="{{ route('admin.artikel.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-700">Batal</a>
        </div>
    </form>
</div>
@endsection
