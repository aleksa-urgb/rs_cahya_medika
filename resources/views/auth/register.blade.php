<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar — RS Mutu Nasional</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --primary: #0F4C81; --primary-dark: #0a3561; --accent: #00C9A7; }
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, var(--primary-dark) 0%, #1a5fa3 50%, #0d7ec4 100%);
            min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem 1rem;
        }
        .register-card {
            background: #fff; border-radius: 20px;
            width: 620px; max-width: 100%;
            box-shadow: 0 25px 70px rgba(0,0,0,.25);
            overflow: hidden;
        }
        .reg-header {
            background: linear-gradient(135deg, var(--primary) 0%, #1563a8 100%);
            padding: 2rem 2.5rem 1.5rem;
            color: #fff;
        }
        .reg-header h3 { font-size: 1.3rem; font-weight: 800; margin: 0; }
        .reg-header p  { font-size: .8rem; color: rgba(255,255,255,.7); margin: .25rem 0 0; }
        .reg-body { padding: 2rem 2.5rem; }
        .form-control, .form-select {
            border: 1.5px solid #e0e7f0; border-radius: 9px;
            font-size: .82rem; padding: .5rem .8rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary); box-shadow: 0 0 0 3px rgba(15,76,129,.1);
        }
        .form-label { font-size: .78rem; font-weight: 600; color: #374151; margin-bottom: .3rem; }
        .btn-register {
            background: var(--primary); border: none; color: #fff;
            padding: .7rem 1.5rem; border-radius: 10px;
            font-weight: 700; font-size: .9rem; width: 100%;
        }
        .btn-register:hover { background: var(--primary-dark); }
        .section-divider {
            font-size: .7rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .08em; color: #8a94ae;
            padding: .5rem 0 .25rem; border-bottom: 1px solid #f0f3f8; margin-bottom: .75rem;
        }
        .password-rules { font-size: .72rem; color: #6b7898; background: #f7f9fc; border-radius: 8px; padding: .6rem .9rem; margin-top: .4rem; }
        .password-rules li { margin-bottom: .15rem; }
        .alert { border: none; border-radius: 10px; font-size: .8rem; }
    </style>
</head>
<body>
<div class="register-card">
    <div class="reg-header">
        <div class="d-flex align-items-center gap-2 mb-2">
            <div style="width:36px;height:36px;background:var(--accent);border-radius:9px;display:inline-flex;align-items:center;justify-content:center;">
                <i class="bi bi-hospital2 text-white"></i>
            </div>
            <span style="font-weight:800;font-size:.9rem;">RS Mutu Nasional</span>
        </div>
        <h3>Daftar Akun Baru</h3>
        <p>Isi data di bawah untuk mendaftarkan rumah sakit Anda</p>
    </div>

    <div class="reg-body">
        @if($errors->any())
            <div class="alert alert-danger mb-3">
                <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i>Terdapat kesalahan:</div>
                <ul class="mb-0 ps-3">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf

            {{-- Personal Info --}}
            <div class="section-divider">Informasi Pengguna</div>
            <div class="row g-3 mb-3">
                <div class="col-12">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                        name="name" value="{{ old('name') }}" required maxlength="255"
                        placeholder="Nama lengkap Anda">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat Email *</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                        name="email" value="{{ old('email') }}" required maxlength="255"
                        placeholder="email@rumahsakit.id">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                        name="phone" value="{{ old('phone') }}" maxlength="20"
                        placeholder="021-xxxx atau 08xx">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Hospital Info --}}
            <div class="section-divider">Informasi Rumah Sakit</div>
            <div class="row g-3 mb-3">
                <div class="col-12">
                    <label class="form-label">Nama Rumah Sakit *</label>
                    <input type="text" class="form-control @error('hospital_name') is-invalid @enderror"
                        name="hospital_name" value="{{ old('hospital_name') }}" required maxlength="255"
                        placeholder="RS Umum Daerah / RSIA / RSK ...">
                    @error('hospital_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Kode Rumah Sakit *</label>
                    <input type="text" class="form-control @error('hospital_code') is-invalid @enderror"
                        name="hospital_code" value="{{ old('hospital_code') }}" required maxlength="20"
                        placeholder="Contoh: RSUD-001" style="text-transform:uppercase;"
                        oninput="this.value=this.value.toUpperCase()">
                    <div style="font-size:.7rem;color:#8a94ae;margin-top:.2rem;">Huruf kapital, angka, dan tanda hubung saja. Contoh: RSUD-JKT-001</div>
                    @error('hospital_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Password --}}
            <div class="section-divider">Keamanan Akun</div>
            <div class="row g-3 mb-3">
                <div class="col-12">
                    <label class="form-label">Password *</label>
                    <div class="position-relative">
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                            id="password" name="password" required minlength="8" maxlength="255"
                            placeholder="Buat password kuat">
                        <button type="button" class="btn btn-sm position-absolute end-0 top-50 translate-middle-y me-2 border-0 bg-transparent text-muted"
                            onclick="togglePass('password','eye1')" tabindex="-1">
                            <i class="bi bi-eye" id="eye1"></i>
                        </button>
                    </div>
                    @error('password')<div class="text-danger" style="font-size:.75rem;margin-top:.25rem;">{{ $message }}</div>@enderror
                    <div class="password-rules">
                        <strong>Syarat password:</strong>
                        <ul class="mb-0 ps-3 mt-1">
                            <li>Minimal 8 karakter</li>
                            <li>Huruf besar dan kecil (A-Z, a-z)</li>
                            <li>Angka (0-9)</li>
                            <li>Simbol (!, @, #, $, dll)</li>
                        </ul>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">Konfirmasi Password *</label>
                    <div class="position-relative">
                        <input type="password" class="form-control"
                            id="password_confirmation" name="password_confirmation"
                            required minlength="8" maxlength="255"
                            placeholder="Ulangi password">
                        <button type="button" class="btn btn-sm position-absolute end-0 top-50 translate-middle-y me-2 border-0 bg-transparent text-muted"
                            onclick="togglePass('password_confirmation','eye2')" tabindex="-1">
                            <i class="bi bi-eye" id="eye2"></i>
                        </button>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-register">
                <i class="bi bi-person-plus-fill me-2"></i>Daftar Sekarang
            </button>
        </form>

        <div class="text-center mt-3">
            <span style="font-size:.8rem;color:#6b7898;">Sudah punya akun?</span>
            <a href="{{ route('login') }}" style="font-size:.8rem;font-weight:600;color:var(--primary);text-decoration:none;"> Masuk di sini</a>
        </div>
    </div>
</div>

<script>
function togglePass(id, iconId) {
    const p = document.getElementById(id);
    const i = document.getElementById(iconId);
    if (p.type === 'password') { p.type = 'text'; i.className = 'bi bi-eye-slash'; }
    else { p.type = 'password'; i.className = 'bi bi-eye'; }
}
</script>
</body>
</html>
