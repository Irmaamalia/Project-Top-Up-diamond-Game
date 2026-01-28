@extends('template_operator')
@section('content_operator')

<header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
        <i class="bi bi-justify fs-3"></i>
    </a>
</header>

<div class="page-heading">
    <h3>Data Orderan</h3>
</div>

<div class="page-content">
    <section class="row">
        <div class="col-12 col-lg-9">
            <div class="card">
                <div class="card-header">
                    <h4>Data Orderan</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Slayer id</th>
                                    <th>Server id</th>
                                    <th>Nomer Pelanggan</th>
                                    <th>Paket Diamond</th>
                                    <th>Total Harga</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = 1; @endphp
                                @foreach ($orders as $item)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>{{ $item->player_id }}</td>
                                    <td>{{ $item->server_id }}</td>
                                    <td>{{ $item->email_pelanggan }}</td>
                                    
                                    <td>
                                        <img src="{{ asset('image/dm.png' . $item->diamondPackage->gambar) }}" alt="Diamond" width="20" style="margin-right:5px;">
                                        {{ $item->diamondPackage->jumlah_diamond }}
                                    </td>


                                    <td>Rp {{ number_format($item->diamondPackage->harga, 0, ',', '.') }}</td>
                                    <td>{{ $item->status }}</td>
                                    <td>
                                        <a href="/edit/{{ $item->id }}/pesanan" class="badge bg-secondary text-light">Edit</a>
                                        <a onclick="return confirm('Yakin ingin menghapus?')" href="/hapus/{{ $item->id }}/pesanan" class="badge bg-danger text-light">Hapus</a>
                                    </td>
                                </tr>
                                @endforeach
                                @if($orders->isEmpty())
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada data orderan.</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="col-12 col-lg-3">
            <div class="card">
                <div class="card-body py-4 px-5">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-xl">
                            <img src="{{ asset('admin') }}/assets/images/faces/1.jpg" alt="Face 1">
                        </div>
                        <div class="ms-3 name">
                            <h5 class="font-bold">John Duck</h5>
                            <h6 class="text-muted mb-0">@johnducky</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
