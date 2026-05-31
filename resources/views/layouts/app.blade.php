<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
   <title>@yield('title')</title>
<link rel="icon" type="image/png" href="{{ asset('logo.png') }}">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .navbar-brand img {
            height: 45px;
            width: auto;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-light bg-light shadow-sm">
    <div class="container">
        
        <!-- LOGO DINAS -->
        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="{{ asset('logo.png') }}" alt="Logo Dinas">
            <span class="ms-2 fw-bold">Dinas Lahat</span>
        </a>

    </div>
</nav>

<!-- CONTENT -->
<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>