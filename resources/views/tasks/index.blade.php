@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Tasks for: {{ $project->name }}</h3>
  <a href="{{ route('tasks.create', $project->id) }}" class="btn btn-success">New Task</a>
</div>

<table class="table table-bordered">
  <thead><tr><th>Title</th><th>Status</th><th>Priority</th><th>Created</th><th>Actions</th></tr></thead>
  <tbody>
    @foreach($tasks as $task)
      <tr>
        <td>{{ $task->title }}</td>
        <td>
          <span class="badge bg-{{ $task->status == 'done' ? 'success' : ($task->status == 'in_progress' ? 'warning' : 'secondary') }}">{{ $task->status }}</span>
        </td>
        <td>{{ $task->priority }}</td>
        <td>{{ \Carbon\Carbon::parse($task->created_at)->diffForHumans() }}</td>
        <td>
          <a class="btn btn-sm btn-warning" href="{{ route('tasks.edit', [$project->id, $task->id]) }}">Edit</a>
          <form action="{{ route('tasks.destroy', [$project->id, $task->id]) }}" method="POST" class="d-inline">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Delete</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection
