@extends('layouts.app')
@section('content')
<h3>Create Project</h3>
<form method="POST" action="{{ route('projects.store') }}">
  @csrf
  <div class="mb-3">
    <label>Name</label>
    <input name="name" class="form-control" value="{{ old('name') }}">
  </div>
  <div class="mb-3">
    <label>Owner</label>
    <select name="owner_id" class="form-select">
      <option value="">-- none --</option>
      @foreach($users as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach
    </select>
  </div>
  <div class="mb-3">
    <label>Description</label>
    <textarea name="description" class="form-control">{{ old('description') }}</textarea>
  </div>
  <button class="btn btn-success">Create</button>
</form>
@endsection
