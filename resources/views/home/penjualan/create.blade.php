@extends('layouts.master')
@section('content')


    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Tambah Data Penjualan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('penjualan.index') }}">Home</a></li>
                        <li class="breadcrumb-item active">Tambah Penjualan</li>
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
                <div class="card-body">
                    <form action="{{ route('penjualan.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label>Tanggal Penjualan</label>
                            <input type="datetime-local" name="tanggal_penjualan" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                        </div>
                        <div class="mb-3">
                            <label>ID Pelanggan</label>
                            <input type="text" name="id_pelanggan" class="form-control"  required>
                        </div>
                        <div class="mb-3">
                            <label>ID User</label>
                            <input type="text" name="id_user" class="form-control"  required>
                        </div>
                        <div class="mb-3">
                            <label>ID Produk</label>
                            <input type="text" name="id_produk" class="form-control"  required>
                        </div>
                        <div class="mb-3">
                            <label>Total Sebelum Diskon</label>
                            <input type="number" name="total_sebelum_diskon" id="total_sebelum_diskon" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Diskon</label>
                            <input type="number" name="diskon" min="0" max="99" id="diskon" class="form-control"required>
                        </div>
                        <div class="mb-3">
                            <label>Total Setelah Diskon</label>
                            <input type="number" name="total_setelah_diskon" id="total_setelah_diskon" class="form-control"  readonLy>
                        </div>

                        <button type="submit" class="btn btn-success">Submit</button>
                        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
</section>
{{-- Script hitung diskon otomatis --}}
<script>
    function hitungTotal() {
        let total = parseFloat(document.getElementById('total_sebelum_diskon').value) || 0;
        let diskon = parseFloat(document.getElementById('diskon').value) || 0;

        let hasil = total - (total * diskon / 100);
        document.getElementById('total_setelah_diskon').value = hasil;
    }

    document.getElementById('total_sebelum_diskon').addEventListener('input', hitungTotal);
    document.getElementById('diskon').addEventListener('input', hitungTotal);
</script>
@endsection
