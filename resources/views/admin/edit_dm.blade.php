@extends('template_admin') 
@section('content_admin')
<header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
        <i class="bi bi-justify fs-3"></i>
    </a>
</header>

<div class="page-heading">
    <h3>Edit Paket Diamond</h3>
</div>

<div class="page-content">
<section class="row">
<div class="card">
<div class="card-body">
<div class="card-header text-center">
  Edit Paket Diamond
</div>

<form class="m-2" method="POST" action="">
@csrf
<div class="mb-3">
  <label class="form-label">Nama</label>
  <input type="nomer" name="jumlah_diamond" value="{{ $diamonds->jumlah_diamond }}" class="form-control" required>
</div>

<div class="mb-3">
  <label class="form-label">Email</label>
  <input type="nomer" name="harga" value="{{ $diamonds->harga }}" class="form-control" required>
</div>

<a href="/packet_diamond" class="btn btn-secondary">Back</a>
<button type="submit" class="btn btn-primary">Update</button>

</form>

</div>
</div>
</section>
</div>
@endsection
