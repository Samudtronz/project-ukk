<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard')</title>

    <!-- Font -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <style>
    /* === STAR RATING === */
    .star-rating {
        direction: rtl;
        display: inline-flex;
        font-size: 28px;
    }

    .star-rating input {
        display: none;
    }

    .star-rating label {
        color: #d3d3d3;
        cursor: pointer;
        transition: 0.2s;
    }

    .star-rating input:checked ~ label,
    .star-rating label:hover,
    .star-rating label:hover ~ label {
        color: #ffc107;
    }
    </style>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

    body{
        background:#f5f7fb;
    }

    /* ===== SIDEBAR ===== */
    .sidebar {
        width:260px;
        background:#ffffff;
        border-right:1px solid #e5e7eb;
        min-height:100vh;
    }

    .sidebar-brand{
        font-weight:700;
        font-size:18px;
        padding:20px;
        border-bottom:1px solid #eee;
    }

    .sidebar-link{
        display:block;
        padding:10px 14px;
        border-radius:8px;
        color:#374151;
        text-decoration:none;
        transition:.2s;
    }

    .sidebar-link:hover{
        background:#f1f5f9;
        color:#111827;
    }

    .sidebar-link.active{
        background:#2563eb;
        color:white;
    }

    /* ===== NAVBAR ===== */
    .navbar-custom{
        background:white;
        border-bottom:1px solid #e5e7eb;
    }

    /* ===== CONTENT ===== */
    .main-content{
        padding:25px;
    }

    /* ===== FOOTER ===== */
    .footer{
        background:white;
        border-top:1px solid #e5e7eb;
    }

    </style>
</head>
    <body>

    <div class="d-flex">

        @include('partials.sidebar')

        <div class="flex-grow-1 d-flex flex-column min-vh-100">

            @include('partials.navbar')

            <main class="main-content flex-grow-1">
                @yield('content')
            </main>

            @include('partials.footer')

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    </body>
</html>
