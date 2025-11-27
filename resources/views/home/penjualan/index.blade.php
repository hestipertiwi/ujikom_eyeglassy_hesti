@extends('layouts.master')
@section('content')

    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Penjualan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#"></a>Home</li>
                        <li class="breadcrumb-item active">Dashboard v1</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h3>Table Penjualan
                        <a class="btn btn-info" href="{{route('penjualan.create')}}">Tambah Penjualan</a>
                    </h3>
                </div>
                @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
                @endif
                <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tanggal Penjualan</th>
                            <th>ID Pelanggan</th>
                            <th>ID User</th>
                            <th>ID Produk</th>
                            <th>Total Sebelum Diskon</th>
                            <th>Diskon</th>
                            <th>Total Setelah Diskon</th>

                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($penjualan as $p)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $p->tanggal_penjualan }}</td>
                            <td>{{ $p->id_pelanggan }}</td>
                            <td>{{ $p->id_user }}</td>
                            <td>{{ $p->id_produk }}</td>
                            <td>{{ $p->total_sebelum_diskon }}</td>
                            <td>{{ $p->diskon }}</td>
                            <td>{{ $p->total_setelah_diskon }}</td>

                            <td>
                                    <a href="{{ route('penjualan.show', $p->id) }}" class="btn btn-info">
                                    <i class="fa fa-eye"></i> Detail
                                </a>

                                <a href="{{ route('penjualan.edit', $p->id) }}" class="btn btn-success">
                                    <i class="fa fa-edit"></i> Edit
                                </a>

                                <a href="{{ route('penjualan.destroy', $p->id) }}" class="btn btn-danger"
                                    onclick="return confirm('yakin ingin menghapus?')">
                                        <i class="fa fa-trash"></i> Hapus
                                    </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            </div>
        </div>
</section>
@endsection
