@extends('layouts.app')
@section('content')
<h3>Create Task for: {{ $project->name }}</h3>
<form method="POST" action="{{ route('tasks.store', $project->id) }}">
  @csrf
  <div class="mb-3">
    <label>Title</label>
    <input name="title" class="form-control" value="{{ old('title') }}">
  </div>
  <div class="mb-3">
    <label>Details</label>
    <textarea name="details" class="form-control">{{ old('details') }}</textarea>
  </div>
  <div class="mb-3">
    <label>Status</label>
    <select name="status" class="form-select">
      <option value="todo">To Do</option>
      <option value="in_progress">In Progress</option>
      <option value="done">Done</option>
    </select>
  </div>
  <div class="mb-3">
    <label>Priority</label>
    <select name="priority" class="form-select">
      <option value="1">High</option>
      <option value="2" selected>Normal</option>
      <option value="3">Low</option>
    </select>
  </div>
  <button class="btn btn-success">Create Task</button>
</form>
@endsection
