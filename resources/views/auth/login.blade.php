<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — RS Mutu Nasional</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #0F4C81;
            --primary-dark: #0a3561;
            --accent: #00C9A7;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f0f4f8;
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
        }
        .auth-bg {
            position: fixed; inset: 0;
            background: linear-gradient(135deg, var(--primary-dark) 0%, #1a5fa3 50%, #0d7ec4 100%);
            z-index: -1;
        }
        .auth-bg::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                radial-gradient(circle at 20% 30%, rgba(0,201,167,.18) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(255,255,255,.06) 0%, transparent 50%);
        }
        .auth-wrap {
            display: flex; width: 900px; max-width: 95vw;
            min-height: 560px;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 30px 80px rgba(0,0,0,.3);
        }
        /* Left panel */
        .auth-left {
            flex: 0 0 42%;
            background: linear-gradient(170deg, var(--primary-dark), #1563a8);
            color: #fff;
            padding: 3rem 2.5rem;
            display: flex; flex-direction: column; justify-content: space-between;
        }
        .auth-logo { font-size: 1.2rem; font-weight: 800; display: flex; align-items: center; gap: .6rem; }
        .auth-logo .logo-icon {
            width: 40px; height: 40px; background: var(--accent);
            border-radius: 10px; display: inline-flex; align-items: center; justify-content: center;
        }
        .auth-left h2 { font-size: 1.6rem; font-weight: 800; line-height: 1.25; margin: 2rem 0 1rem; }
        .auth-left p { color: rgba(255,255,255,.7); font-size: .85rem; line-height: 1.6; }
        .feature-list { list-style: none; padding: 0; margin: 1.5rem 0; }
        .feature-list li { display: flex; align-items: center; gap: .6rem; font-size: .8rem; color: rgba(255,255,255,.8); margin-bottom: .65rem; }
        .feature-list li i { color: var(--accent); font-size: 1rem; }
        .auth-left-footer { font-size: .7rem; color: rgba(255,255,255,.4); }
        /* Right panel */
        .auth-right {
            flex: 1;
            background: #fff;
            padding: 2.5rem 2.5rem;
            display: flex; flex-direction: column; justify-content: center;
        }
        .auth-right h3 { font-size: 1.35rem; font-weight: 800; color: var(--primary); margin-bottom: .3rem; }
        .auth-right p { color: #6b7898; font-size: .82rem; margin-bottom: 1.5rem; }
        .form-floating label { font-size: .82rem; }
        .form-floating .form-control {
            border: 1.5px solid #e0e7f0;
            border-radius: 10px;
            font-size: .85rem;
        }
        .form-floating .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(15,76,129,.1);
        }
        .btn-login {
            background: var(--primary);
            border: none; color: #fff;
            padding: .7rem 1.5rem;
            border-radius: 10px;
            font-weight: 700; font-size: .9rem;
            width: 100%;
            transition: background .2s, transform .1s;
        }
        .btn-login:hover { background: var(--primary-dark); transform: translateY(-1px); }
        .btn-login:active { transform: translateY(0); }
        .divider { text-align: center; position: relative; margin: 1rem 0; }
        .divider::before { content: ''; position: absolute; top: 50%; left: 0; right: 0; height: 1px; background: #e5eaf2; }
        .divider span { background: #fff; padding: 0 .75rem; font-size: .75rem; color: #8a94ae; position: relative; }
        .alert { border: none; border-radius: 10px; font-size: .8rem; padding: .6rem .9rem; }
        .demo-card {
            background: #f7f9fc;
            border: 1px solid #e5eaf2;
            border-radius: 10px;
            padding: .75rem 1rem;
            font-size: .72rem;
            color: #4a5568;
        }
        .demo-card code { font-size: .72rem; background: #e5eaf2; padding: .1rem .3rem; border-radius: 4px; }
        @media (max-width: 650px) {
            .auth-left { display: none; }
            .auth-right { padding: 2rem 1.5rem; }
        }
    </style>
</head>
<body>
<div class="auth-bg"></div>

<div class="auth-wrap">
    {{-- LEFT --}}
    <div class="auth-left">
        <div>
            <div class="auth-logo">
                <div class="logo-icon"><i class="bi bi-hospital2 text-white"></i></div>
                RS Mutu Nasional
            </div>
            <h2>Sistem Monitoring Mutu Pelayanan RS</h2>
            <p>Platform terpadu untuk pemantauan dan perhitungan 13 Indikator Mutu Nasional Rumah Sakit sesuai standar Kemenkes RI.</p>
            <ul class="feature-list">
                <li><i class="bi bi-check-circle-fill"></i> 13 Indikator Mutu Nasional lengkap</li>
                <li><i class="bi bi-check-circle-fill"></i> Perhitungan otomatis & validasi data</li>
                <li><i class="bi bi-check-circle-fill"></i> Laporan & grafik interaktif</li>
                <li><i class="bi bi-check-circle-fill"></i> Multi-level manajemen pengguna</li>
                <li><i class="bi bi-check-circle-fill"></i> Keamanan data berlapis</li>
            </ul>
        </div>
        <div class="auth-left-footer">© {{ date('Y') }} RS Mutu Nasional · Kemenkes RI</div>
    </div>

    {{-- RIGHT --}}
    <div class="auth-right">
        <h3>Selamat Datang 👋</h3>
        <p>Masuk ke akun Anda untuk melanjutkan</p>

        @if(session('status'))
            <div class="alert alert-success mb-3">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger mb-3">
                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" autocomplete="off" novalidate>
            @csrf
            <div class="form-floating mb-3">
                <input type="email" class="form-control @error('email') is-invalid @enderror"
                    id="email" name="email" placeholder="Email"
                    value="{{ old('email') }}" required autofocus
                    maxlength="255" autocomplete="email">
                <label for="email"><i class="bi bi-envelope me-1"></i>Alamat Email</label>
            </div>

            <div class="form-floating mb-3 position-relative">
                <input type="password" class="form-control @error('password') is-invalid @enderror"
                    id="password" name="password" placeholder="Password"
                    required minlength="8" maxlength="255" autocomplete="current-password">
                <label for="password"><i class="bi bi-lock me-1"></i>Password</label>
                <button type="button" class="btn btn-sm position-absolute end-0 top-50 translate-middle-y me-2 border-0 bg-transparent text-muted"
                    onclick="togglePass()" tabindex="-1">
                    <i class="bi bi-eye" id="eyeIcon"></i>
                </button>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember" style="font-size:.78rem;">Ingat Saya</label>
                </div>
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
            </button>
        </form>

        <div class="divider mt-3"><span>atau</span></div>

        <div class="text-center mb-3">
            <span style="font-size:.8rem;color:#6b7898;">Belum punya akun?</span>
            <a href="{{ route('register') }}" style="font-size:.8rem;font-weight:600;color:var(--primary);text-decoration:none;"> Daftar Sekarang</a>
        </div>

        {{-- Demo Credentials --}}
        <div class="demo-card">
            <div class="fw-700 mb-1" style="font-weight:700;">🔑 Akun Demo</div>
            <div><strong>SuperAdmin:</strong> superadmin@rsmutu.id · <code>SuperAdmin@123</code></div>
            <div><strong>Admin RS:</strong> admin@rsmutu.id · <code>Admin@123456</code></div>
            <div><strong>User:</strong> user@rsmutu.id · <code>User@123456</code></div>
        </div>
    </div>
</div>

<script>
function togglePass() {
    const p = document.getElementById('password');
    const i = document.getElementById('eyeIcon');
    if (p.type === 'password') { p.type = 'text'; i.className = 'bi bi-eye-slash'; }
    else { p.type = 'password'; i.className = 'bi bi-eye'; }
}
</script>
</body>
</html>
