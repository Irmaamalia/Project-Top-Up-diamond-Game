@extends('template_admin') 
@section('content_admin')

<header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
        <i class="bi bi-justify fs-3"></i>
    </a>
</header>

<div class="page-heading">
    <h3>Tambah Operator</h3>
</div>

<div class="page-content">
<section class="row">
<div class="card">
<div class="card-body">
<div class="card-header text-center">
  Tambah Operator
</div>

@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form class="m-2" method="POST" action="">
@csrf

<div class="mb-3">
  <label class="form-label">Nama</label>
  <input type="text" name="name" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Password</label>
    <input type="password" name="password" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Konfirmasi Password</label>
    <input type="password" name="password_confirmation" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Role</label>
    <select name="role" class="form-control" required>
        <option value="">-- Pilih Role --</option>
        <option value="operator">Operator</option>
        <option value="admin">Admin</option>
    </select>
</div>

<div class="mb-3">
    <a href="/admin_operator" class="btn btn-secondary">Back</a>
    <button type="submit" class="btn btn-primary">Submit</button>
</div>

</form>
</div>
</div>
</section>
</div>

@endsection
