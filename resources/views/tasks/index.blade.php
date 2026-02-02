@extends('layouts.layout')

@section('title', 'Tasks')

@section('page-header')
Your Tasks
@endsection

@section('content')

<form method="POST" action="{{ route('tasks.store') }}">
    @csrf
    <input type="text" name="title" placeholder="What do you need to do?" required>
    <button>Add Task</button>
</form>

<div style="margin-top: 1.5rem; display:flex; flex-direction:column; gap:0.8rem;">
@foreach ($tasks as $task)
    <div
        class="task-item"
        style="
            opacity: {{ $task->deleted_at ? '0.55' : '1' }};
            text-decoration: {{ $task->deleted_at ? 'line-through' : 'none' }};
        "
    >
        <span>{{ $task->title }}</span>

        <div class="task-actions">
            @if (!$task->deleted_at)
                <a href="{{ route('tasks.edit', $task->id) }}">Edit</a>

                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            @else
                <form action="{{ route('tasks.restore', $task->id) }}" method="POST">
                    @csrf
                    <button type="submit">Restore</button>
                </form>
            @endif
        </div>
    </div>
@endforeach
</div>

@endsection
