@extends('template_user')
@section('content_user')
<!-- Pemesanan Diamond -->
<section class="page-section" id="contact" style="margin-top: 100px;">
    <div class="container">
        <div class="text-center">
            <h2 class="section-heading text-uppercase">Pesan Diamond Sekarang</h2>
            <h3 class="section-subheading text-muted">Isi form di bawah untuk melakukan pemesanan.</h3>
        </div>
       <form method="POST" action="">

            @csrf
            <div class="row align-items-stretch mb-4">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label>Player ID</label>
                        <input class="form-control" name="player_id" type="text" required placeholder="Masukkan ID akun Mobile Legends Anda" />
                    </div>
                    <div class="form-group mb-3">
                        <label>Server ID</label>
                        <input class="form-control" name="server_id" type="text" required placeholder="Zona ID" />
                    </div>
                    <div class="form-group mb-3">
                        <label>Email</label>
                        <input class="form-control" name="email_pelanggan" type="text" required placeholder="Masukkan email aktif untuk pembayaran" />
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label>Paket Diamond</label>
                        <select name="diamond_package_id" class="form-control" required>
                            <option value="" disabled selected>Pilih Paket Diamond</option>
                            @foreach($packages as $paket)
                                <option value="{{ $paket->id }}">
                                    {{ $paket->jumlah_diamond }} Diamond (Rp {{ number_format($paket->harga, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                        
                    </div>
                </div>
            </div>
            <div class="text-center">
                <button class="btn btn-primary btn-xl text-uppercase" type="submit">Checkout</button>
            </div>
        </form>
    </div>
</section>
@endsection