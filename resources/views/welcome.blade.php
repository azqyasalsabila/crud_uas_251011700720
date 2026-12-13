<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PetCare - Data Hewan Peliharaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .hero { background:linear-gradient(135deg,#ff9a5a,#ff5e7e); color:#fff; padding:90px 0 70px; }
        .stat { background:rgba(255,255,255,.18); border-radius:1rem; padding:1rem 1.5rem; }
        .pet-card { border:0; border-radius:1rem; overflow:hidden; transition:.25s; }
        .pet-card:hover { transform:translateY(-6px); box-shadow:0 12px 28px rgba(0,0,0,.15); }
        .pet-img { height:220px; object-fit:cover; width:100%; }
        .pet-noimg { height:220px; display:flex; align-items:center; justify-content:center; font-size:4rem; background:#ffe9dc; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark position-absolute w-100" style="z-index:10">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}"><i class="bi bi-paw-fill"></i> PetCare</a>
        <div class="ms-auto">
            @auth
                <a href="{{ route('hewan.index') }}" class="btn btn-light btn-sm rounded-pill px-3">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-light btn-sm rounded-pill px-3"><i class="bi bi-box-arrow-in-right"></i> Login</a>
            @endauth
        </div>
    </div>
</nav>

<header class="hero text-center">
    <div class="container">
        <h1 class="display-4 fw-bold">Sahabat Berbulu Kita 🐾</h1>
        <p class="lead mb-4">Kenali hewan-hewan peliharaan yang terdaftar beserta pemiliknya.</p>

        <div class="row justify-content-center g-3 mb-4">
            <div class="col-6 col-md-3"><div class="stat"><div class="fs-2 fw-bold">{{ $totalHewan }}</div>Hewan Terdaftar</div></div>
            <div class="col-6 col-md-3"><div class="stat"><div class="fs-2 fw-bold">{{ $totalJenis }}</div>Jenis Hewan</div></div>
        </div>

        <form method="GET" action="{{ route('home') }}" class="row justify-content-center">
            <div class="col-md-6">
                <div class="input-group input-group-lg">
                    <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari nama, jenis, atau ras...">
                    <button class="btn btn-dark"><i class="bi bi-search"></i></button>
                </div>
            </div>
        </form>
    </div>
</header>

<section class="container py-5">
    <h3 class="fw-bold mb-4">Daftar Hewan Peliharaan</h3>

    @if ($hewans->isEmpty())
        <div class="alert alert-warning">Data tidak ditemukan.</div>
    @endif

    <div class="row g-4">
        @foreach ($hewans as $h)
            <div class="col-sm-6 col-lg-4 col-xl-3">
                <div class="card pet-card shadow-sm h-100">
                    @if ($h->gambar)
                        <img src="{{ asset('storage/'.$h->gambar) }}" class="pet-img" alt="{{ $h->nama_hewan }}">
                    @else
                        <div class="pet-noimg">🐶</div>
                    @endif
                    <div class="card-body">
                        <span class="badge text-bg-warning mb-2">{{ $h->jenis }}</span>
                        <h5 class="card-title fw-bold">{{ $h->nama_hewan }}</h5>
                        <p class="mb-1 text-muted"><i class="bi bi-stars"></i> {{ $h->ras_spesies }}</p>
                        <p class="mb-1 text-muted"><i class="bi bi-hourglass-split"></i> {{ $h->usia }} tahun</p>
                        <p class="mb-0 text-muted"><i class="bi bi-person-heart"></i> {{ $h->pemilik }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<footer class="bg-dark text-white-50 text-center py-4">
    &copy; {{ date('Y') }} PetCare - UAS Rekayasa Web, Universitas Pamulang
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
