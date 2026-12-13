@extends('layouts.admin')

@section('title', 'Kategori Artikel — Admin Gizi-Kita')
@section('header', 'Kategori Artikel')

@section('content')
    <x-admin.category-manager
        :categories="$categories"
        store-route="admin.kategori-artikel.store"
        destroy-route="admin.kategori-artikel.destroy"
        count-key="articles_count"
        count-label="Jumlah Artikel"
        confirm-message="Hapus kategori ini beserta artikelnya?"
    />
@endsection
