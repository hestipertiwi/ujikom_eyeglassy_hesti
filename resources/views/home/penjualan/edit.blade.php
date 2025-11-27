@extends('layouts.master')
@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Edit Data Penjualan</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('penjualan.index') }}">Home</a></li>
                    <li class="breadcrumb-item active">Edit Penjualan</li>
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
                    <form action="{{ route('penjualan.update', $penjualan->id) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label>Tanggal Penjualan</label>
                            <input type="datetime-local" name="tanggal_penjualan" class="form-control"
                                   value="{{ $penjualan->tanggal_penjualan }}" required>
                        </div>

                        <div class="mb-3">
                            <label>ID Pelanggan</label>
                            <input type="text" name="id_pelanggan" class="form-control"
                                   value="{{ $penjualan->id_pelanggan }}" required>
                        </div>

                        <div class="mb-3">
                            <label>ID User</label>
                            <input type="text" name="id_user" class="form-control"
                                   value="{{ $penjualan->id_user }}" required>
                        </div>

                        <div class="mb-3">
                            <label>ID Produk</label>
                            <input type="text" name="id_produk" class="form-control"
                                   value="{{ $penjualan->id_produk }}" required>
                        </div>

                        <div class="mb-3">
                            <label>Total Sebelum Diskon</label>
                            <input type="number" id="total_sebelum_diskon"
                                   name="total_sebelum_diskon" class="form-control"
                                   value="{{ $penjualan->total_sebelum_diskon }}"
                                   oninput="hitungDiskon()" required>
                        </div>

                        <div class="mb-3">
                            <label>Diskon (%)</label>
                            <input type="number" id="diskon"
                                   name="diskon" min="0" max="99" class="form-control"
                                   value="{{ $penjualan->diskon }}"
                                   oninput="hitungDiskon()" required>
                        </div>

                        <div class="mb-3">
                            <label>Total Setelah Diskon</label>
                            <input type="number" id="total_setelah_diskon"
                                   name="total_setelah_diskon" class="form-control"
                                   value="{{ $penjualan->total_setelah_diskon }}" readonly>
                        </div>



                        <button type="submit" class="btn btn-success">Submit</button>
                        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Script Perhitungan Otomatis --}}
<script>
    function hitungDiskon() {
        let total = parseFloat(document.getElementById('total_sebelum_diskon').value) || 0;
        let diskon = parseFloat(document.getElementById('diskon').value) || 0;

        let hasil = total - (total * (diskon / 100));
        document.getElementById('total_setelah_diskon').value = hasil;
    }
</script>

@endsection
