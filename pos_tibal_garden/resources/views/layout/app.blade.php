<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'POS Tibal Garden Café')</title>
    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
</head>
<body id="page-top">
<div id="wrapper">
    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/kasir">
            <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-mug-hot"></i></div>
            <div class="sidebar-brand-text mx-3">Tibal Garden</div>
        </a>
        <hr class="sidebar-divider my-0">

        @include('layout.menu')

        <hr class="sidebar-divider d-none d-md-block">
        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle"></button>
        </div>
    </ul>

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <!-- Topbar -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <span class="font-weight-bold text-primary">Sistem Kasir POS — Tibal Garden Café</span>
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <span class="nav-link text-gray-700 small">
                            <i class="fas fa-user-circle mr-1"></i>
                            {{ Session::get('nama') }} ({{ Session::get('hak_akses') }})
                        </span>
                    </li>
                </ul>
            </nav>

            <!-- Konten Dinamis Halaman -->
            @yield('content')
        </div>
    </div>
</div>

<!-- Script JS SB Admin 2 & jQuery UI -->
<script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/sb-admin-2.min.js') }}"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
@stack('page-script')
</body>
</html>