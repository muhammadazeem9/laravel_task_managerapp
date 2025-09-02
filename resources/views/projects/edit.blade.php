@extends('layouts.app')
@section('content')
<h3>Edit Project</h3>
<form method="POST" action="{{ route('projects.update', $project->id) }}">
  @csrf @method('PUT')
  <div class="mb-3">
    <label>Name</label>
    <input name="name" class="form-control" value="{{ old('name',$project->name) }}">
  </div>
  <div class="mb-3">
    <label>Owner</label>
    <select name="owner_id" class="form-select">
      <option value="">-- none --</option>
      @foreach($users as $u)
        <option value="{{ $u->id }}" @selected($u->id == $project->owner_id)>{{ $u->name }}</option>
      @endforeach
    </select>
  </div>
  <div class="mb-3">
    <label>Description</label>
    <textarea name="description" class="form-control">{{ old('description',$project->description) }}</textarea>
  </div>
  <button class="btn btn-primary">Update</button>
</form>
@endsection
