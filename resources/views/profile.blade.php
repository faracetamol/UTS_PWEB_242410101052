@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <h1>Profile Petugas</h1>

    <div class="card">
        <p><strong>Nama:</strong> {{ $profile['nama'] }}</p>
        <p><strong>Jabatan:</strong> {{ $profile['jabatan'] }}</p>
        <p><strong>Email:</strong> {{ $profile['email'] }}</p>
        <p><strong>Alamat:</strong> {{ $profile['alamat'] }}</p>
    </div>
@endsection
