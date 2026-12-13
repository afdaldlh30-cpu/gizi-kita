@extends('layouts.admin')

@section('title', 'Kategori Makanan — Admin Gizi-Kita')
@section('header', 'Kategori Makanan')

@section('content')
    <x-admin.category-manager
        :categories="$categories"
        store-route="admin.kategori-makanan.store"
        destroy-route="admin.kategori-makanan.destroy"
        count-key="foods_count"
        count-label="Jumlah Makanan"
        confirm-message="Hapus kategori ini beserta data makanannya?"
    />
@endsection
