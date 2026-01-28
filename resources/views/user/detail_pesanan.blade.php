<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
     <meta name="author" content="">
        <title>Dashboard user</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="{{ asset('user') }}/assets/favicon.ico" />
        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700" rel="stylesheet" type="text/css" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="{{ asset('css/userstyle.css') }}" rel="stylesheet" />
        
        <style>
            header.masthead {
                padding-top: 10.5rem;
                padding-bottom: 6rem;
                text-align: center;
                color: #fff;
                background-image: url("{{ asset('image/loginimage.jpg') }}");
                background-repeat: no-repeat;
                background-attachment: scroll;
                background-position: center center;
                background-size: cover;
                margin-top: 60px;

            }
            #mainNav {
                 background-color: #27548A !important; /* Biru Bootstrap */
            }
            </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
    <div class="container">
        <a class="navbar-brand" href="#page-top"><img src="{{ asset('image/logoweb.png') }}" alt="Logo" style="height: 50px; width: auto;" />TOP UP DIAMOND</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive"
            aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            Menu
            <i class="fas fa-bars ms-1"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav text-uppercase ms-auto py-4 py-lg-0">
                <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="/pesan">Order</a></li>
                <li class="nav-item"><a class="nav-link" href="/login">Login</a></li>
            </ul>
        </div>
    </div>
</nav>
<section class="page-section" id="order-summary" style="margin-top: 100px">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="section-heading text-uppercase">Detail Pesanan</h2>
            <h4 class="section-subheading text-muted">Periksa kembali informasi pemesanan Anda sebelum membayar.</h4>
        </div>

        <div class="card mx-auto" style="max-width: 500px;">
            <img src="{{ asset('image/diamond_ml.jpg') }}" class="card-img-top" alt="Diamond Package">
            <div class="card-body">
                <h5 class="card-title">Informasi Pemesanan</h5>
                
                <div class="mb-2">
                    <strong>Player ID:</strong> {{ $pemesanan->player_id }}<br>
                    <strong>Server ID:</strong> {{ $pemesanan->server_id }}<br>
                    <strong>Email:</strong> {{ $pemesanan->email_pelanggan }}
                </div>

                <hr>

                <div class="mb-2">
                    <h6>Paket Diamond</h6>
                    {{ $pemesanan->diamondPackage->jumlah_diamond }} Diamond <br>
                    <strong>Harga:</strong> Rp {{ number_format($pemesanan->diamondPackage->harga, 0, ',', '.') }}
                </div>

                <hr>
                <a href="/pesan" class="btn btn-secondary mt-2">Kembali</a>
                <button type="button" class="btn btn-primary mt-3" id="pay-button">Bayar Sekarang</button>
            </div>
        </div>
    </div>
</section>
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
<script type="text/javascript">
  document.getElementById('pay-button').onclick = function(){
    snap.pay('{{ $pemesanan->snap_token }}', {
      onSuccess: function(result){
        window.location.href = "/pesan";
      },
      onPending: function(result){
        alert("Pembayaran masih diproses. Silakan cek kembali nanti.");
        window.location.href = "/pesanan";
      },
      onError: function(result){
        alert("Terjadi kesalahan saat pembayaran. Silakan coba lagi.");
      }
    });
  };
</script>

</body>
</html>