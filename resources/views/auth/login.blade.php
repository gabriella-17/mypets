<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — MyPets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --mp-blue:   #1a3a6b;
            --mp-blue2:  #234d94;
            --mp-orange: #e8611a;
        }
        body {
            min-height: 100vh;
            background: #eef1f8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-wrap {
            width: 100%;
            max-width: 400px;
            padding: 16px;
        }
        .login-card {
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(26,58,107,0.10);
        }
        .login-header {
            background: #fff;
            padding: 28px 32px 20px;
            text-align: center;
            border-bottom: 3px solid var(--mp-orange);
        }
        .login-tagline {
            color: #6b7280;
            font-size: 0.75rem;
            margin-top: 4px;
        }
        .login-body { padding: 28px 32px 32px; }
        .login-body h6 {
            font-weight: 700;
            color: var(--mp-blue);
            font-size: 1rem;
            margin-bottom: 4px;
        }
        .login-body .subtitle {
            font-size: 0.78rem;
            color: #6b7280;
            margin-bottom: 22px;
        }
        .form-label { font-size: 0.82rem; font-weight: 600; color: #374151; margin-bottom: 5px; }
        .form-control {
            border: 1.5px solid #d1d5db;
            border-radius: 8px;
            font-size: 0.875rem;
            padding: 9px 12px;
        }
        .form-control:focus {
            border-color: var(--mp-blue2);
            box-shadow: 0 0 0 3px rgba(35,77,148,0.1);
        }
        .input-group .form-control { border-right: none; }
        .input-group .btn-eye {
            border: 1.5px solid #d1d5db;
            border-left: none;
            border-radius: 0 8px 8px 0;
            background: #fff;
            color: #9ca3af;
            padding: 0 12px;
        }
        .input-group .btn-eye:hover { color: var(--mp-blue); }
        .form-text { font-size: 0.72rem; color: #9ca3af; margin-top: 4px; }
        .btn-login {
            background: var(--mp-orange);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 10px;
            font-size: 0.9rem;
            font-weight: 600;
            width: 100%;
            margin-top: 20px;
            transition: background 0.15s;
        }
        .btn-login:hover { background: #d05515; color: #fff; }
        .btn-login:disabled { background: #f0a98a; }
        .login-note {
            text-align: center;
            font-size: 0.72rem;
            color: #9ca3af;
            margin-top: 18px;
        }
        .invalid-feedback { font-size: 0.78rem; }
    </style>
</head>
<body>

<div class="login-wrap">
    <div class="login-card">

        {{-- Header --}}
        <div class="login-header">
            <img src="{{ asset('logo.png') }}" alt="MYpets" style="height:80px; object-fit:contain; margin-bottom:8px;">
            <div class="login-tagline">Grooming & Pet Hotel</div>
        </div>

        {{-- Body --}}
        <div class="login-body">
            <h6>Masuk ke Sistem</h6>
            <p class="subtitle">Masukkan username dan password kamu</p>

            <form method="POST" action="{{ route('auth.login') }}" id="loginForm">
                @csrf

                {{-- Username --}}
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input
                        type="text"
                        name="username"
                        class="form-control @error('username') is-invalid @enderror"
                        placeholder="Masukkan username anda"
                        value="{{ old('username') }}"
                        autocomplete="username"
                        autofocus
                    >
                    <div class="form-text">Username sesuai role — kasir / spv / admin</div>
                    @error('username')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="mb-1">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <input
                            type="password"
                            name="password"
                            id="passwordInput"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Masukkan password anda"
                            autocomplete="current-password"
                        >
                        <button type="button" class="btn-eye" onclick="togglePassword()">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn-login" id="btnLogin">
                    Masuk
                </button>
            </form>

            <p class="login-note">
                Sistem ini hanya untuk internal MyPets.<br>
                Jika ada masalah login, hubungi <strong>Admin</strong>.
            </p>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePassword() {
    const input = document.getElementById('passwordInput');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}

// Loading state saat submit
document.getElementById('loginForm').addEventListener('submit', function() {
    const btn = document.getElementById('btnLogin');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memverifikasi...';
});
</script>
</body>
</html>