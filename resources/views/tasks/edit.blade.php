@extends('layouts.app')

@section('content')
    <div class="page-header"><div><p class="eyebrow">PERBARUI TUGAS</p><h1>Ubah tugas</h1></div><a class="button ghost" href="{{ route('tasks.index') }}">Kembali</a></div>
    <form method="POST" action="{{ route('tasks.update', $task) }}" class="panel form">@csrf @method('PUT') @include('tasks.form')<button class="button" type="submit">Simpan perubahan</button></form>
@endsection
