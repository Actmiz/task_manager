@extends('layouts.app')

@section('content')
    <section class="auth-card">
        <p class="eyebrow">SELAMAT DATANG</p>
        <h1>Masuk ke Task Manager</h1>
        <p class="muted">Kelola pekerjaan harian Anda dengan rapi.</p>
        <form method="POST" action="{{ route('login.store') }}" class="form">
            @csrf
            <label>Email<input name="email" type="email" value="{{ old('email') }}" required autofocus></label>
            <label>Password<input name="password" type="password" required></label>
            <label class="checkbox"><input type="checkbox" name="remember"> Ingat saya</label>
            <button class="button full" type="submit">Masuk</button>
        </form>
        <p class="muted center">Belum memiliki akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
    </section>
@endsection
