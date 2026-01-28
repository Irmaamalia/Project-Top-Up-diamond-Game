@extends('template_user');
@section('content_user');
<!-- Masthead-->
<header class="masthead">
    <div class="container">
        <div class="masthead-subheading">Top Up Diamond Mobile Legends</div>
        <div class="masthead-heading text-uppercase">Proses Cepat & Harga Terjangkau</div>
        <a class="btn btn-primary btn-xl text-uppercase" href="/pesan">Lihat Saya</a>
    </div>
</header>

<!-- Services-->
<section class="page-section" id="services">
    <div class="container">
        <div class="text-center">
            <h2 class="section-heading text-uppercase">Keunggulan Kami</h2>
            <h3 class="section-subheading text-muted">Kenapa harus top up di sini?</h3>
        </div>
        <div class="row text-center">
            <div class="col-md-4">
                <span class="fa-stack fa-4x">
                    <i class="fas fa-circle fa-stack-2x text-primary"></i>
                    <i class="fas fa-bolt fa-stack-1x fa-inverse"></i>
                </span>
                <h4 class="my-3">Proses Instan</h4>
                <p class="text-muted">Diamond langsung masuk dalam hitungan detik setelah pembayaran!</p>
            </div>
            <div class="col-md-4">
                <span class="fa-stack fa-4x">
                    <i class="fas fa-circle fa-stack-2x text-primary"></i>
                    <i class="fas fa-tags fa-stack-1x fa-inverse"></i>
                </span>
                <h4 class="my-3">Harga Termurah</h4>
                <p class="text-muted">Harga mulai dari 3.000 rupiah, cocok untuk semua kalangan gamer.</p>
            </div>
            <div class="col-md-4">
                <span class="fa-stack fa-4x">
                    <i class="fas fa-circle fa-stack-2x text-primary"></i>
                    <i class="fas fa-shield-alt fa-stack-1x fa-inverse"></i>
                </span>
                <h4 class="my-3">Pembayaran Aman</h4>
                <p class="text-muted">Didukung oleh metode pembayaran seperti Dana, Ovo, GoPay & Bank Transfer.</p>
            </div>
        </div>
    </div>
</section>



@endsection