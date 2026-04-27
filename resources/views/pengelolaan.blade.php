@extends('layouts.app')

@section('title', 'Pengelolaan Buku')

@section('content')
    <h1>Pengelolaan Data Buku</h1>
    <p>Berikut adalah daftar buku yang tersedia di perpustakaan.</p>

    <table>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
            <th>Kategori</th>
            <th>Tahun</th>
            <th>Status</th>
        </tr>

        @foreach ($buku as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item['judul'] }}</td>
                <td>{{ $item['penulis'] }}</td>
                <td>{{ $item['kategori'] }}</td>
                <td>{{ $item['tahun'] }}</td>
                <td>{{ $item['status'] }}</td>
            </tr>
        @endforeach
    </table>
@endsection
