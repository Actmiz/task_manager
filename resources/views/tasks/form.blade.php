<div class="form-grid">
    <label class="wide">Judul tugas<input name="title" value="{{ old('title', $task->title ?? '') }}" maxlength="120" required></label>
    <label>Status
        <select name="status">
            @foreach (['todo' => 'To Do', 'in_progress' => 'In Progress', 'done' => 'Done'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $task->status ?? 'todo') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <label>Prioritas
        <select name="priority">
            @foreach (['low' => 'Low', 'medium' => 'Medium', 'high' => 'High'] as $value => $label)
                <option value="{{ $value }}" @selected(old('priority', $task->priority ?? 'medium') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <label>Tenggat waktu<input name="due_date" type="date" value="{{ old('due_date', isset($task) && $task->due_date ? $task->due_date->format('Y-m-d') : '') }}"></label>
    <label class="wide">Deskripsi<textarea name="description" rows="6" maxlength="2000">{{ old('description', $task->description ?? '') }}</textarea></label>
</div>
