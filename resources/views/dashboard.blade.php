{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.master')
@section('title', 'Dashboard')

{{-- ===========================
    HEADER (Masuk ke @yield('header'))
=========================== --}}
@section('header')
<div class="row align-items-center">
    <div class="col-sm-6">
        <h1 class="m-0">Dashboard</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
    </div>
</div>
@endsection

{{-- ===========================
        CONTENT
=========================== --}}
@section('content')

{{-- Small Stats Box --}}
<div class="row">
    <div class="col-lg-6 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h2>Table User</h2>
                <p>Create New</p>
            </div>
            <div class="icon">
                <i class="ion ion-bag"></i>
            </div>
            <a href="{{route('user.index')}}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-6 col-6">
        <div class="small-box bg-white">
            <div class="inner">
                <h2>Table Pelanggan</h2>
                <p>Create New</p>
            </div>
            <div class="icon">
                <i class="ion ion-stats-bars"></i>
            </div>
            <a href="{{route('pelanggan.index')}}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-6 col-6">
        <div class="small-box bg-white">
            <div class="inner">
                <h2>Table Produk</h2>
                <p>Create New</p>
            </div>
            <div class="icon">
                <i class="ion ion-person-add"></i>
            </div>
            <a href="{{route('produk.index')}}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-6 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h2>Table Penjualan</h2>
                <p>Create New</p>
            </div>
            <div class="icon">
                <i class="ion ion-pie-graph"></i>
            </div>
            <a href="{{route('penjualan.index')}}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

{{-- Sample Table --}}
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Sample Table</h3>
            </div>

            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>Task</th>
                            <th>Progress</th>
                            <th style="width: 40px">Label</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1.</td>
                            <td>Update software</td>
                            <td>
                                <div class="progress progress-xs">
                                    <div class="progress-bar bg-black" style="width: 55%"></div>
                                </div>
                            </td>
                            <td><span class="badge bg-black">55%</span></td>
                        </tr>

                        <tr>
                            <td>2.</td>
                            <td>Clean database</td>
                            <td>
                                <div class="progress progress-xs">
                                    <div class="progress-bar bg-black" style="width: 70%"></div>
                                </div>
                            </td>
                            <td><span class="badge bg-black">70%</span></td>
                        </tr>

                        <tr>
                            <td>3.</td>
                            <td>Cron job running</td>
                            <td>
                                <div class="progress progress-xs">
                                    <div class="progress-bar bg-black" style="width: 30%"></div>
                                </div>
                            </td>
                            <td><span class="badge bg-black">30%</span></td>
                        </tr>

                        <tr>
                            <td>4.</td>
                            <td>Fix and squish bugs</td>
                            <td>
                                <div class="progress progress-xs">
                                    <div class="progress-bar bg-black" style="width: 90%"></div>
                                </div>
                            </td>
                            <td><span class="badge bg-black">90%</span></td>
                        </tr>

                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

@endsection
