@extends('layouts.master')
@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Detail Penjualan</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('penjualan.index') }}">Penjualan</a></li>
                    <li class="breadcrumb-item active">Detail</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">

                </div>
                <div class="card-body">
                    <table class="table table-bordered">

                        <tr>
                            <th>Tanggal Penjualan</th>
                            <td>{{ $penjualan->tanggal_penjualan }}</td>
                        </tr>

                        <tr>
                            <th>Nama Pelanggan</th>
                            <td>{{ $penjualan->pelanggan->nama ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Nama Kasir</th>
                            <td>{{ $penjualan->user->name ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Nama Produk</th>
                            <td>{{ $penjualan->produk->nama_produk ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Total Sebelum Diskon</th>
                            <td>{{ $penjualan->total_sebelum_diskon }}</td>
                        </tr>

                        <tr>
                            <th>Diskon</th>
                            <td>{{ $penjualan->diskon }}</td>
                        </tr>

                        <tr>
                            <th>Total Setelah Diskon</th>
                            <td>{{ $penjualan->total_setelah_diskon }}</td>
                        </tr>

                    </table>

                    <a href="{{ route('penjualan.index') }}" class="btn btn-primary mt-3">Kembali</a>

                    <a href="/cetakstruk/{{route('penjualan.index')}}" target="_blank" class="btn btn-success mt-3">Cetak Struk</a>

                </div>
            </div>
        </div>
    </div>
</section>

@endsection
