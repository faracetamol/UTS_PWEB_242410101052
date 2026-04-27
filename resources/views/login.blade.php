@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <h1>Login Petugas Perpustakaan</h1>
    <p>Silakan masukkan username untuk masuk ke dashboard.</p>

    <form action="{{ route('dashboard') }}" method="POST">
        @csrf
        <label>Username</label><br>
        <input type="text" name="username" placeholder="Masukkan username" required>
        <br>
        <button type="submit">Login</button>
    </form>
@endsection
