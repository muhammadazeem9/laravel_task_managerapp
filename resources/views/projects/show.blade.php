@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>{{ $project->name }}</h3>
  <a href="{{ route('tasks.create', $project->id) }}" class="btn btn-success">New Task</a>
</div>

<p>{{ $project->description }}</p>

<h5>Tasks</h5>
<table class="table">
  <thead><tr><th>Title</th><th>Status</th><th>Priority</th><th>Actions</th></tr></thead>
  <tbody>
    @foreach($tasks as $task)
      <tr>
        <td>{{ $task->title }}</td>
        <td>{{ $task->status }}</td>
        <td>{{ $task->priority }}</td>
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
