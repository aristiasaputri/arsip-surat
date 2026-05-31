<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Arsip Surat</title>

    <!-- FAVICON -->
    <link rel="shortcut icon" href="{{ asset('logo.png') }}" type="image/png">
<link rel="icon" href="{{ asset('logo.png') }}" type="image/png">
    <!-- FONT AWESOME -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">

    <!-- SB ADMIN CSS -->
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">

</head>

<body id="page-top">

<!-- PAGE WRAPPER -->
<div id="wrapper">

    <!-- SIDEBAR -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

        <!-- SIDEBAR BRAND -->
      <div class="sidebar-brand d-flex align-items-center justify-content-center py-3">
    <span style="
        color: white;
        font-size: 20px;
        font-weight: bold;
        letter-spacing: 1px;
    ">
        ARSIP SURAT
    </span>
</div>

<hr class="sidebar-divider my-0">
        <!-- GARIS -->
        <hr class="sidebar-divider my-0">

        <!-- DASHBOARD -->
        <li class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
            <a class="nav-link" href="/dashboard">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <!-- GARIS -->
        <hr class="sidebar-divider">

        <!-- HEADING -->
        <div class="sidebar-heading">
            Menu
        </div>

        <!-- SURAT MASUK -->
        <li class="nav-item {{ request()->is('suratmasuk*') ? 'active' : '' }}">
            <a class="nav-link" href="/suratmasuk">
                <i class="fas fa-envelope-open"></i>
                <span>Surat Masuk</span>
            </a>
        </li>

        <!-- SURAT KELUAR -->
        <li class="nav-item {{ request()->is('suratkeluar*') ? 'active' : '' }}">
            <a class="nav-link" href="/suratkeluar">
                <i class="fas fa-paper-plane"></i>
                <span>Surat Keluar</span>
            </a>
        </li>

        <!-- GARIS -->
        <hr class="sidebar-divider d-none d-md-block">

        <!-- LOGOUT -->
        <li class="nav-item">
            <a class="nav-link"
               href="#"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">

                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>

            </a>
        </li>

        <!-- FORM LOGOUT -->
        <form id="logout-form"
              action="/logout"
              method="POST"
              style="display:none;">

            @csrf

        </form>

    </ul>
    <!-- END SIDEBAR -->



    <!-- CONTENT WRAPPER -->
    <div id="content-wrapper" class="d-flex flex-column">

        <!-- MAIN CONTENT -->
        <div id="content">
            

            <!-- TOPBAR -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 shadow">
                

                <!-- TOGGLE -->
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>

                <!-- USER -->

                <!-- Logo + Nama Dinas -->
<div class="d-flex align-items-center">

    <img src="{{ asset('logo.png') }}"
         alt="Logo"
         style="
            width: 50px;
            height: 50px;
            object-fit: contain;
            margin-right: 12px;
         ">

    <div>
        <div style="
            font-size: 22px;
            font-weight: bold;
            color: #2e2e2eff;
            line-height: 1;
        ">
            Dinas Pendidikan dan Kebudayaan
        </div>

        <div style="
            font-size: 18px;
            font-weight: 600;
            color: #555;
        ">
            Kabupaten Lahat
        </div>
    </div>

</div>

                <ul class="navbar-nav ml-auto">

                    <li class="nav-item dropdown no-arrow">

                        <a class="nav-link dropdown-toggle"
                           href="#"
                           data-toggle="dropdown">

                            <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                {{ auth()->user()->name }}
                            </span>

                            <img class="img-profile rounded-circle"
                                 src="https://cdn-icons-png.flaticon.com/512/149/149071.png">

                        </a>

                    </li>

                </ul>

            </nav>
            <!-- END TOPBAR -->



            <!-- CONTAINER -->
            <div class="container-fluid">

                <!-- PAGE TITLE -->
                <div class="d-sm-flex align-items-center justify-content-between mb-4">

                    <h1 class="h3 mb-0 text-gray-800">
                        @yield('title')
                    </h1>

                </div>

                <!-- PAGE CONTENT -->
                @yield('content')

            </div>
            <!-- END CONTAINER -->

        </div>
        <!-- END MAIN CONTENT -->



        <!-- FOOTER -->
        <footer class="sticky-footer bg-white">

            <div class="container my-auto">

                <div class="copyright text-center my-auto">
                    <span>
                        © {{ date('Y') }} Arsip Surat
                    </span>
                </div>

            </div>

        </footer>
        <!-- END FOOTER -->

    </div>
    <!-- END CONTENT WRAPPER -->

</div>
<!-- END PAGE WRAPPER -->



<!-- JQUERY -->
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>

<!-- BOOTSTRAP -->
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<!-- SB ADMIN JS -->
<script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

</body>
</html>