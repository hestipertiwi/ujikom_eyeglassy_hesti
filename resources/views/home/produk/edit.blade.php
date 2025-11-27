@extends('layouts.master')
@section('content')


    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Data Produk</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('produk.index') }}">Home</a></li>
                        <li class="breadcrumb-item active">Edit Produk</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

<section class="content">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label>Gambar</label>
                            <input type="file" name="gambar" class="form-control"  required>
                        </div>
                        <div class="mb-3">
                            <label>Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control" value="{{ $produk->nama_produk }}" required>
                        </div>
                        <div class="mb-3">
                            <label>Jenis Frame</label>
                            <input type="text" name="jenis_frame" class="form-control" value="{{ $produk->jenis_frame }}" required>
                        </div>
                        <div class="mb-3">
                            <label>Jenis Lensa</label>
                            <input type="text" name="jenis_lensa" class="form-control" value="{{ $produk->jenis_lensa }}" required>
                        </div>
                        <div class="mb-3">
                            <label>Harga</label>
                            <input type="text" name="harga" class="form-control" value="{{ $produk->harga }}" required>
                        </div>
                        <div class="mb-3">
                            <label>Stok</label>
                            <input type="text" name="stok" class="form-control" value="{{ $produk->stok }}" required>
                        </div>
                        <button type="submit" class="btn btn-success">Submit</button>
                        <a href="{{ route('produk.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
