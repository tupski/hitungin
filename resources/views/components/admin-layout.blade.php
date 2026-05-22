<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin Panel' }} - Hitungin.my.id</title>

    <!-- Tabler CSS -->
    <link href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/css/tabler.min.css" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css" rel="stylesheet"/>

    @vite(['resources/css/admin.css', 'resources/js/admin.js'])

    @stack('styles')
</head>
<body>
    <div class="page">
        <!-- Sidebar -->
        <aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu" aria-controls="sidebar-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <h1 class="navbar-brand navbar-brand-autodark">
                    <a href="{{ route('admin.dashboard') }}">
                        <span class="navbar-brand-text">Hitungin.my.id</span>
                    </a>
                </h1>

                <div class="navbar-nav flex-row d-lg-none">
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
                            <span class="avatar avatar-sm">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                            <form method="POST" action="{{ route('admin.logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="collapse navbar-collapse" id="sidebar-menu">
                    <ul class="navbar-nav pt-lg-3">
                        <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <i class="ti ti-home"></i>
                                </span>
                                <span class="nav-link-title">Dashboard</span>
                            </a>
                        </li>

                        <li class="nav-item dropdown {{ request()->is('admin/kategori*') || request()->is('admin/kalkulator*') ? 'active' : '' }}">
                            <a class="nav-link dropdown-toggle" href="#navbar-kalkulator" data-bs-toggle="dropdown" data-bs-auto-close="false" role="button" aria-expanded="false">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <i class="ti ti-calculator"></i>
                                </span>
                                <span class="nav-link-title">Kalkulator</span>
                            </a>
                            <div class="dropdown-menu {{ request()->is('admin/kategori*') || request()->is('admin/kalkulator*') ? 'show' : '' }}" id="navbar-kalkulator">
                                <a class="dropdown-item {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}" href="{{ route('admin.kategori.index') }}">
                                    Kategori
                                </a>
                                <a class="dropdown-item {{ request()->routeIs('admin.kalkulator.*') ? 'active' : '' }}" href="{{ route('admin.kalkulator.index') }}">
                                    Daftar Kalkulator
                                </a>
                            </div>
                        </li>

                        <li class="nav-item {{ request()->routeIs('admin.artikel.*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('admin.artikel.index') }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <i class="ti ti-article"></i>
                                </span>
                                <span class="nav-link-title">Artikel</span>
                            </a>
                        </li>

                        <li class="nav-item {{ request()->routeIs('admin.halaman.*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('admin.halaman.index') }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <i class="ti ti-file-text"></i>
                                </span>
                                <span class="nav-link-title">Halaman</span>
                            </a>
                        </li>

                        <li class="nav-item {{ request()->routeIs('admin.slot-iklan.*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('admin.slot-iklan.index') }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <i class="ti ti-ad"></i>
                                </span>
                                <span class="nav-link-title">Slot Iklan</span>
                            </a>
                        </li>

                        <li class="nav-item {{ request()->routeIs('admin.pengaturan.*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('admin.pengaturan.index') }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <i class="ti ti-settings"></i>
                                </span>
                                <span class="nav-link-title">Pengaturan</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </aside>

        <!-- Page wrapper -->
        <div class="page-wrapper">
            <!-- Page header -->
            <div class="page-header d-print-none">
                <div class="container-xl">
                    <div class="row g-2 align-items-center">
                        <div class="col">
                            <!-- Page pre-title -->
                            @isset($pretitle)
                            <div class="page-pretitle">
                                {{ $pretitle }}
                            </div>
                            @endisset
                            <h2 class="page-title">
                                {{ $title ?? 'Page Title' }}
                            </h2>
                        </div>

                        <!-- Page title actions -->
                        @isset($actions)
                        <div class="col-auto ms-auto d-print-none">
                            <div class="btn-list">
                                {{ $actions }}
                            </div>
                        </div>
                        @endisset
                    </div>

                    <!-- Breadcrumbs -->
                    @isset($breadcrumbs)
                    <div class="row mt-2">
                        <div class="col-12">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    {{ $breadcrumbs }}
                                </ol>
                            </nav>
                        </div>
                    </div>
                    @endisset
                </div>
            </div>

            <!-- Page body -->
            <div class="page-body">
                <div class="container-xl">
                    <!-- Flash Messages -->
                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                                <i class="ti ti-check icon alert-icon"></i>
                            </div>
                            <div>
                                {{ session('success') }}
                            </div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                    @endif

                    @if(session('error'))
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                                <i class="ti ti-alert-circle icon alert-icon"></i>
                            </div>
                            <div>
                                {{ session('error') }}
                            </div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                    @endif

                    @if($errors->any())
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>
                                <i class="ti ti-alert-circle icon alert-icon"></i>
                            </div>
                            <div>
                                <h4 class="alert-title">Terdapat kesalahan!</h4>
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                    @endif

                    <!-- Main content -->
                    {{ $slot }}
                </div>
            </div>

            <!-- Page footer -->
            <footer class="footer footer-transparent d-print-none">
                <div class="container-xl">
                    <div class="row text-center align-items-center flex-row-reverse">
                        <div class="col-lg-auto ms-lg-auto">
                            <ul class="list-inline list-inline-dots mb-0">
                                <li class="list-inline-item">
                                    <a href="/" target="_blank" class="link-secondary">Lihat Website</a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                            <ul class="list-inline list-inline-dots mb-0">
                                <li class="list-inline-item">
                                    Copyright &copy; {{ date('Y') }}
                                    <a href="/" class="link-secondary">Hitungin.my.id</a>.
                                    All rights reserved.
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Tabler Core -->
    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/js/tabler.min.js"></script>

    @stack('scripts')
</body>
</html>
