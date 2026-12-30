@extends('layout')
@section('isi')
<h3>Login</h3>
<form method="post" action="/login" style="max-width:320px">
  @csrf
  <input name="email" type="email" class="form-control mb-2" placeholder="Email" required>
  <input name="password" type="password" class="form-control mb-2" placeholder="Password" required>
  <button class="btn btn-primary">Masuk</button>
</form>
@endsection