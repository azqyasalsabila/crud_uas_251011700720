<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | PetCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { min-height:100vh; display:flex; align-items:center; background:linear-gradient(135deg,#ff9a5a,#ff5e7e); }
        .login-card { max-width:420px; border:0; border-radius:1.2rem; }
    </style>
</head>
<body>
<div class="container">
    <div class="card login-card shadow-lg mx-auto">
        <div class="card-body p-4">
            <h3 class="text-center fw-bold mb-1"><i class="bi bi-paw-fill text-warning"></i> PetCare</h3>
            <p class="text-center text-muted mb-4">Silakan login untuk mengelola data</p>

            <form method="POST" action="{{ route('login.process') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}" class="form-control @error('username') is-invalid @enderror" autofocus>
                    @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
                <button class="btn btn-danger w-100">Login</button>
            </form>
            <div class="text-center mt-3"><a href="{{ route('home') }}" class="small">&larr; Kembali ke beranda</a></div>
        </div>
    </div>
</div>
</body>
</html>
