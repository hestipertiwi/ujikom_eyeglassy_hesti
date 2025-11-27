<style>
    .main-sidebar {
        background-color: #ffffff !important;
        color: #000000 !important;
    }
    .sidebar a {
        color: #000000 !important;
        font-weight: 500;
    }
    .sidebar .nav-sidebar > .nav-item > .nav-link:hover {
        background-color: #f2f2f2 !important;
        color: #000000 !important;
    }
    .sidebar .nav-sidebar > .nav-item > .nav-link.active {
        background-color: #e6e6e6 !important;
        color: #000000 !important;
        box-shadow: none;
    }
    .nav-sidebar .nav-link i {
        color: #000000 !important;
    }
    .brand-link {
        background-color: #f7f7f7 !important;
        color: #000000 !important;
        border-bottom: none;
    }
    .brand-link .brand-text {
        color: #000000 !important;
    }
    .sidebar::-webkit-scrollbar {
        width: 6px;
    }
    .sidebar::-webkit-scrollbar-thumb {
        background-color: #cccccc;
        border-radius: 10px;
    }
</style>



<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <!-- Brand Logo -->
    <a href="{{ route('dashboard') }}" class="brand-link">
        <img src="{{ asset('assets/img/kacamata-kotak.jpg') }}"
             alt="AdminLTE Logo"
             class="img-circle elevation-3"
             style="opacity: .9">
        <span class="brand-text font-weight-light"><h3> Eyeglassy </h3></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu"
                data-accordion="false">

                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-table"></i>
                        <p>
                            Menu Utama
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('user.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Kelola Data User</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('pelanggan.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Kelola Data Pelanggan</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('produk.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Kelola Data Produk</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('penjualan.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Kelola Data Penjualan</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-cog"></i>
                        <p>
                            Setting
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Profil</p>
                            </a>
                        </li>
                        <a href="#" class="nav-link" >
                        <i class="far fa-circle nav-icon"></i>
                        <p>Logout</p>
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                        @csrf
                    </form>

                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</aside>
