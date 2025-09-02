@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Projects</h2>
  <a href="{{ route('projects.create') }}" class="btn btn-success">New Project</a>
</div>

<table class="table table-striped">
  <thead><tr><th>ID</th><th>Name</th><th>Owner</th><th>Created</th><th>Actions</th></tr></thead>
  <tbody>
    @foreach($projects as $project)
      <tr>
        <td>{{ $project->id }}</td>
        <td><a href="{{ route('projects.show',$project->id) }}">{{ $project->name }}</a></td>
        <td>{{ $project->owner_name ?? '-' }}</td>
        <td>{{ \Carbon\Carbon::parse($project->created_at)->diffForHumans() }}</td>
        <td>
          <a class="btn btn-sm btn-primary" href="{{ route('tasks.index',$project->id) }}">Tasks</a>
          <a class="btn btn-sm btn-warning" href="{{ route('projects.edit',$project->id) }}">Edit</a>
          <form action="{{ route('projects.destroy',$project->id) }}" method="POST" class="d-inline">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

{{ $projects->links() }}
@endsection
