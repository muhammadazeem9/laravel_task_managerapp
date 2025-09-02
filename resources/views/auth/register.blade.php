@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <h3>Register</h3>
    <form method="POST" action="{{ url('register') }}">
      @csrf
      <div class="mb-3"><label>Name</label><input name="name" value="{{ old('name') }}" class="form-control"></div>
      <div class="mb-3"><label>Email</label><input name="email" value="{{ old('email') }}" class="form-control" type="email"></div>
      <div class="mb-3"><label>Password</label><input name="password" class="form-control" type="password"></div>
      <div class="mb-3"><label>Confirm</label><input name="password_confirmation" class="form-control" type="password"></div>
      <button class="btn btn-primary">Register</button>
    </form>
  </div>
</div>
@endsection
