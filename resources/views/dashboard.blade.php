@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard Perpustakaan</h1>
    <p>Selamat datang, <strong>{{ $username }}</strong>.</p>

    <h2>Ringkasan Data</h2>

    @component('components.card')
        @slot('judul')
            Total Buku
        @endslot
        {{ $ringkasan['total_buku'] }} buku
    @endcomponent

    @component('components.card')
        @slot('judul')
            Total Kategori
        @endslot
        {{ $ringkasan['kategori'] }} kategori
    @endcomponent

    @component('components.card')
        @slot('judul')
            Buku Tersedia
        @endslot
        {{ $ringkasan['buku_tersedia'] }} buku
    @endcomponent

    @component('components.card')
        @slot('judul')
            Buku Dipinjam
        @endslot
        {{ $ringkasan['buku_dipinjam'] }} buku
    @endcomponent
@endsection
