@extends('template_operator') 
@section('content_operator')
<header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
        <i class="bi bi-justify fs-3"></i>
    </a>
</header>

<div class="page-heading">
    <h3>Edit Orderan</h3>
</div>

<div class="page-content">
<section class="row">
<div class="card">
<div class="card-body">
<div class="card-header text-center">
  Edit Orderan 
</div>

<form class="m-2" method="POST" action="">
@csrf
<div class="mb-3">
  <label class="form-label">Player_id</label>
  <input type="nomer" name="player_id" value="{{ $packages->player_id }}" class="form-control" required>
</div>
<div class="mb-3">
  <label class="form-label">Server Id</label>
  <input type="nomer" name="server_id" value="{{ $packages->server_id }}" class="form-control" required>
</div>
<div class="mb-3">
  <label class="form-label">Email</label>
  <input type="email" name="email_pelanggan" value="{{ $packages->email_pelanggan }}" class="form-control" required>
</div>
<div class="mb-3">
  <label class="form-label">Paket Diamond</label>
  <select name="diamond_package_id" class="form-control" required>
    <option value="" disabled selected>Pilih Paket</option>
    @foreach($diamondPackages as $paket)
      <option value="{{ $paket->id }}"
        {{ $paket->id == $packages->diamond_package_id ? 'selected' : '' }}>
        {{ $paket->jumlah_diamond }} Diamond - Rp{{ number_format($paket->harga, 0, ',', '.') }}
      </option>
    @endforeach
  </select>
</div>

<div class="mb-3">
  <label class="form-label">Total Harga</label>
  <input type="text" name="total_harga" value="{{ $packages->diamondPackage->harga }}" class="form-control" required>
</div>
<div class="mb-3">
  <label class="form-label">Status</label>
  <select name="status" class="form-control" required>
    <option value="Pending" name="Pending" {{ $packages->status == 'Pending' ? 'selected' : '' }}>Pending</option>
    
    <option value="Completed" name="Completed" {{ $packages->status == 'Completed' ? 'selected' : '' }}>Completed</option>
    <option value="Failed" name="Failed" {{ $packages->status == 'Failed' ? 'selected' : '' }}>Failed</option>
    
  </select>
</div>

<a href="/pesanan" class="btn btn-secondary">Back</a>
<button type="submit" class="btn btn-primary">Update</button>

</form>

</div>
</div>
</section>
</div>
@endsection
