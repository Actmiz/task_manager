@extends('layouts.app')

@section('content')
    <section class="auth-card">
        <p class="eyebrow">MULAI SEKARANG</p>
        <h1>Buat akun baru</h1>
        <form method="POST" action="{{ route('register.store') }}" class="form">
            @csrf
            <label>Nama<input name="name" value="{{ old('name') }}" required autofocus></label>
            <label>Email<input name="email" type="email" value="{{ old('email') }}" required></label>
            <label>Password<input name="password" type="password" required></label>
            <label>Konfirmasi password<input name="password_confirmation" type="password" required></label>
            <button class="button full" type="submit">Daftar</button>
        </form>
        <p class="muted center">Sudah memiliki akun? <a href="{{ route('login') }}">Masuk</a></p>
    </section>
@endsection
