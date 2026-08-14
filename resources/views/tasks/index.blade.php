@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <p class="eyebrow">DASHBOARD</p>
            <h1>Tugas Saya</h1>
            <p class="muted">Atur pekerjaan dan pantau progres Anda.</p>
        </div>
        <a class="button" href="{{ route('tasks.create') }}">+ Tambah tugas</a>
    </div>

    <section class="summary-grid">
        <div class="summary-card"><span>To Do</span><strong>{{ $summary['todo'] }}</strong></div>
        <div class="summary-card"><span>In Progress</span><strong>{{ $summary['in_progress'] }}</strong></div>
        <div class="summary-card"><span>Selesai</span><strong>{{ $summary['done'] }}</strong></div>
    </section>

    @forelse ($tasks as $task)
        <article class="task-card">
            <div class="task-main">
                <div class="badges">
                    <span class="badge status-{{ $task->status }}">{{ str($task->status)->replace('_', ' ')->title() }}</span>
                    <span class="badge priority-{{ $task->priority }}">{{ ucfirst($task->priority) }}</span>
                </div>
                <h2>{{ $task->title }}</h2>
                @if ($task->description)<p>{{ $task->description }}</p>@endif
                <small>Tenggat: {{ $task->due_date?->format('d M Y') ?? 'Belum ditentukan' }}</small>
            </div>
            <div class="task-actions">
                @if ($task->status !== 'done')
                    <form method="POST" action="{{ route('tasks.complete', $task) }}">@csrf @method('PATCH')<button class="button ghost" type="submit">Selesai</button></form>
                @endif
                <a class="button ghost" href="{{ route('tasks.edit', $task) }}">Ubah</a>
                <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Hapus tugas ini?')">@csrf @method('DELETE')<button class="button danger" type="submit">Hapus</button></form>
            </div>
        </article>
    @empty
        <section class="empty"><h2>Belum ada tugas</h2><p>Mulai dengan menambahkan tugas pertama Anda.</p><a class="button" href="{{ route('tasks.create') }}">Tambah tugas</a></section>
    @endforelse
@endsection
