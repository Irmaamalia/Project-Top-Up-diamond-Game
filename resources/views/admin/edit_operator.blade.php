@extends('template_admin') 
@section('content_admin')
<header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
        <i class="bi bi-justify fs-3"></i>
    </a>
</header>

<div class="page-heading">
    <h3>Edit Operator</h3>
</div>

<div class="page-content">
<section class="row">
<div class="card">
<div class="card-body">
<div class="card-header text-center">
  Edit Operator
</div>

<form class="m-2" method="POST" action="">
@csrf
<div class="mb-3">
  <label class="form-label">Nama</label>
  <input type="text" name="name" value="{{ $operator->name }}" class="form-control" required>
</div>

<div class="mb-3">
  <label class="form-label">Email</label>
  <input type="email" name="email" value="{{ $operator->email }}" class="form-control" required>
</div>

<div class="mb-3">
  <label class="form-label">Password (biarkan kosong jika tidak diubah)</label>
  <input type="password" name="password" class="form-control">
</div>

<div class="mb-3">
  <label class="form-label">Role</label>
  <select name="role" class="form-control" required>
      <option value="operator" {{ $operator->role == 'operator' ? 'selected' : '' }}>Operator</option>
      <option value="admin" {{ $operator->role == 'admin' ? 'selected' : '' }}>Admin</option>
  </select>
</div>

<a href="/admin_operator" class="btn btn-secondary">Back</a>
<button type="submit" class="btn btn-primary">Update</button>

</form>

</div>
</div>
</section>
</div>
@endsection
