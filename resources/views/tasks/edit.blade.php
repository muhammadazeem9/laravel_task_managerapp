@extends('layouts.app')
@section('content')
<h3>Edit Task ({{ $project->name }})</h3>
<form method="POST" action="{{ route('tasks.update', [$project->id, $task->id]) }}">
  @csrf @method('PUT')
  <div class="mb-3">
    <label>Title</label>
    <input name="title" class="form-control" value="{{ old('title',$task->title) }}">
  </div>
  <div class="mb-3">
    <label>Details</label>
    <textarea name="details" class="form-control">{{ old('details',$task->details) }}</textarea>
  </div>
  <div class="mb-3">
    <label>Status</label>
    <select name="status" class="form-select">
      <option value="todo" @selected($task->status=='todo')>To Do</option>
      <option value="in_progress" @selected($task->status=='in_progress')>In Progress</option>
      <option value="done" @selected($task->status=='done')>Done</option>
    </select>
  </div>
  <div class="mb-3">
    <label>Priority</label>
    <select name="priority" class="form-select">
      <option value="1" @selected($task->priority==1)>High</option>
      <option value="2" @selected($task->priority==2)>Normal</option>
      <option value="3" @selected($task->priority==3)>Low</option>
    </select>
  </div>
  <button class="btn btn-primary">Update Task</button>
</form>
@endsection
