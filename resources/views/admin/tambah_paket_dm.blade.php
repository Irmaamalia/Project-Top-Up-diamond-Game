@extends('template_admin') 
@section('content_admin')

<header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
        <i class="bi bi-justify fs-3"></i>
    </a>
</header>

<div class="page-heading">
    <h3>Tambah Paket Diamond</h3>
</div>

<div class="page-content">
<section class="row">
<div class="card">
<div class="card-body">
<div class="card-header text-center">
    Tambah Paket Diamond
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
  <label class="form-label">Jumlah Diamond</label>
  <input type="text" name="jumlah_diamond" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Harga</label>
    <input type="nomer" name="harga" class="form-control" required>
</div>

<div class="mb-3">
    <a href="/packet_diamond" class="btn btn-secondary">Back</a>
    <button type="submit" class="btn btn-primary">Submit</button>
</div>

</form>
</div>
</div>
</section>
</div>

@endsection
