@extends('layouts.master')
@section('content')


    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Produk</h1>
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

<section class="content">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h3>Table Produk
                        <a class="btn btn-info" href="{{route('produk.create')}}">Tambah Produk</a>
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
                            <th>Gambar</th>
                            <th>Nama Produk</th>
                            <th>Jenis Frame</th>
                            <th>Jenis Lensa</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($produk as $p)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if($p->gambar && file_exists(public_path('image/' . $p->gambar)))
                                    <img src="{{ asset('image/' . $p->gambar) }}"
                                        alt="{{ $p->nama_produk }}"
                                        class="rounded"
                                        style="width: 80px; height:100px; object-fit: cover;">
                                @endif
                            </td>

                            <td>{{ $p->nama_produk }}</td>
                            <td>{{ $p->jenis_frame }}</td>
                            <td>{{ $p->jenis_lensa }}</td>
                            <td>{{ $p->harga }}</td>
                            <td>{{ $p->stok }}</td>
                            <td>
                                    <a href="{{ route('produk.edit', $p->id) }}" class="btn btn-success">
                                        <i class="fa fa-edit"></i> Edit
                                    </a>

                                    <a href="{{ route('produk.destroy', $p->id) }}" class="btn btn-danger"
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
