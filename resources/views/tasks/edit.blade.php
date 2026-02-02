@extends('layouts.layout')

@section('title', 'Edit Task')

@section('page-header')
Edit Task
@endsection

@section('content')

<form method="POST" action="/tasks/{{ $task->id }}">
    @csrf
    @method('PUT')

    <div>
        <label>Task Title</label>
        <input type="text" name="title" value="{{ $task->title }}">
    </div>

    <button>Save Changes</button>
</form>

@endsection
