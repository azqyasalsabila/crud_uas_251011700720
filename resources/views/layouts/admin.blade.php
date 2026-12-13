<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') | PetCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body { background:#f4f6fb; }
        .sidebar { width:230px; min-height:100vh; background:#1f2a44; }
        .sidebar a { color:#cbd5e1; text-decoration:none; display:block; padding:.7rem 1.2rem; border-radius:.5rem; margin:.2rem .6rem; }
        .sidebar a:hover, .sidebar a.active { background:#3b4a73; color:#fff; }
        .thumb { width:56px; height:56px; object-fit:cover; border-radius:.5rem; }
    </style>
</head>
<body>
<div class="d-flex">
    <aside class="sidebar d-none d-md-block">
        <div class="text-white fw-bold fs-5 p-3"><i class="bi bi-paw-fill text-warning"></i> PetCare Admin</div>
        <a href="{{ route('hewan.index') }}" class="{{ request()->routeIs('hewan.*') ? 'active' : '' }}"><i class="bi bi-database me-2"></i>Data Hewan</a>
        <a href="{{ route('home') }}" target="_blank"><i class="bi bi-globe me-2"></i>Lihat Website</a>
    </aside>

    <div class="flex-grow-1">
        <nav class="navbar bg-white shadow-sm px-3">
            <span class="navbar-brand mb-0 h6">@yield('title')</span>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small"><i class="bi bi-person-circle"></i> {{ auth()->user()->username }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right"></i> Logout</button>
                </form>
            </div>
        </nav>

        <main class="p-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </main>
        <footer class="text-center text-muted small pb-3">&copy; {{ date('Y') }} UAS Rekayasa Web - Universitas Pamulang</footer>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
@stack('scripts')
</body>
</html>
