@extends('template_admin')
@section('content_admin')

<header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
        <i class="bi bi-justify fs-3"></i>
    </a>
</header>

<div class="page-heading">
    <h3>Data Operator</h3>
</div>

<div class="page-content">
    <section class="row">
        <div class="col-12 col-lg-9">
            <div class="mb-3">
                <a href="/tambah_operator" class="btn btn-primary">Tambah Data</a>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4>Data Operator</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th>NO</th>
                                    <th>NAMA</th>
                                    <th>EMAIL</th>
                                    <th>PASSWORD</th>
                                    <th>ROLE</th>
                                    <th>ACTION</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = 1; @endphp
                                @foreach ($operators as $item)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->email }}</td>
                                    <td>{{ $item->password }}</td>
                                    <td>{{ $item->role }}</td>
                                    <td>
                                        <a href="/edit/{{ $item->id }}/operator" class="badge bg-secondary text-light">Edit</a>
                                        <a onclick="return confirm('Yakin ingin menghapus?')" href="/hapus/{{ $item->id }}/operator" class="badge bg-danger text-light">Hapus</a>
                                    </td>
                                </tr>
                                @endforeach
                                @if($operators->isEmpty())
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada data operator.</td>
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
