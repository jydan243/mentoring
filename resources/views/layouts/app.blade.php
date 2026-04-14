<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Mentoring SDIT</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        /* --- TEMA WARNA NURUL IMAN --- */
    :root {
        --ni-green-dark: #14532d;
        --ni-green-light: #16a34a;
        --ni-yellow: #facc15;
        --ni-overlay: rgba(0, 0, 0, 0.6);
    }

    body {
        background-color: #f8f9fa;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* --- CSS HERO SECTION (SLIDER) --- */
    .hero-section {
        height: 85vh;
        background-size: cover;
        background-position: center;
        position: relative;
        display: flex;
        align-items: center;
        color: white;
        overflow: hidden;
    }

    .hero-section::before {
        content: "";
        position: absolute;
        inset: 0;
        background: var(--ni-overlay);
        z-index: 1;
    }

    .hero-container {
        position: relative;
        z-index: 2;
        width: 100%;
    }

    /* --- ANIMASI TEKS --- */
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-70px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes slideInLeft {
        from { opacity: 0; transform: translateX(-150px); }
        to { opacity: 1; transform: translateX(0); }
    }

    .animate-visi { animation: slideDown 1.2s ease-out forwards; }
    .animate-misi { animation: slideInLeft 1.5s ease-out forwards; }

    /* --- STYLE KARTU PROGRAM --- */
    .ni-card {
        border: none;
        border-radius: 15px;
        transition: 0.3s ease-in-out;
    }
    .ni-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    }
    .ni-card-img {
        height: 200px;
        object-fit: cover;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
    }

    /* --- TOMBOL CUSTOM --- */
    .btn-ni {
        background-color: var(--ni-green-dark);
        color: white;
        border-radius: 25px;
        padding: 8px 25px;
        transition: 0.3s;
    }
    .btn-ni:hover {
        background-color: var(--ni-green-light);
        color: white;
    }
        body {
            background-color: #f8f9fa;
        }

        .navbar-custom {
            background-color: #14532d;
        }

        .hero-section {
            background: linear-gradient(to right, #14532d, #166534);
            color: white;
            padding: 80px 0;
        }

        .section-title {
            font-weight: 600;
            margin-bottom: 40px;
        }

        .footer-custom {
            background-color: #14532d;
            color: white;
        }

        .navbar-nav .nav-link {
            transition: 0.2s ease-in-out;
        }
        
        .navbar-nav .nav-link:hover {
            color: #ffc107 !important;
        } 

        .card img {
            height: 250px;
            object-fit: cover;
        }
        
        .card {
            transition: 0.2s ease-in-out;
        }
        .card:hover {
            transform: translateY(-5px);}

        .hero-section {
            position: relative;
            min-height: 90vh;
            background-image: url("{{ asset('images/bg-home.jpg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        
        .hero-section::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.55); 
        }
        
        .hero-section .container {
            position: relative;
            z-index: 2;
        }

        .table thead th {
            font-weight: 600;
        }
        
        .table tbody tr:hover {
            background-color: #f8f9fa;
            transition: 0.2s ease-in-out;
        }

        .mentor-img img{
            width:180px;
            height:180px;
            object-fit:cover;
            border-radius:50%;
            box-shadow:0 4px 10px rgba(0,0,0,0.15);
            transition:0.3s;
        }
        
        .mentor-img img:hover{
            transform:scale(1.05);
        }
        .galeri-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 15px;
            padding: 15px;
        }
        .galeri-container img {
            width: 100%;
            height: auto;
            border-radius: 8px;
            transition: transform 0.2s;
        }
        .galeri-container img:hover {
            transform: scale(1.2); /* Efek zoom saat kursor di atas foto */
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="/">

        <img src="{{ asset('images/logomentoring.png') }}" style="max-width: 60px;">

        Mentoring SDIT Nurul Iman</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

<div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ms-auto">

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold' : '' }}" 
               href="{{ route('home') }}">
               Beranda
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('profile') ? 'active fw-semibold' : '' }}" 
               href="{{ route('profile') }}">
               Profile
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('materi') ? 'active fw-semibold' : '' }}" 
               href="{{ route('materi') }}">
               Materi
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('dokumentasi') ? 'active fw-semibold' : '' }}" 
               href="{{ route('dokumentasi') }}">
               Dokumentasi
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('mutabaah') ? 'active fw-semibold' : '' }}" 
               href="{{ route('mutabaah') }}">
               Mutabaah
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('alquran') ? 'active fw-semibold' : '' }}" 
               href="{{ route('alquran') }}">
               Buku Do'a dan Zikir
            </a>
        </li>

    </ul>
</div>
    </div>
</nav>

@yield('content')

<!-- FOOTER -->
<footer class="footer-custom text-center py-4 mt-5">
    <div class="container">
        <small>© {{ date('Y') }} Mentoring SDIT Nurul Iman Pondok Bambu</small>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>