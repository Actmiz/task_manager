@extends('layouts.app')

@section('content')
    <div class="page-header"><div><p class="eyebrow">TUGAS BARU</p><h1>Tambah tugas</h1></div><a class="button ghost" href="{{ route('tasks.index') }}">Kembali</a></div>
    <form method="POST" action="{{ route('tasks.store') }}" class="panel form">@csrf @include('tasks.form')<button class="button" type="submit">Simpan tugas</button></form>
@endsection
