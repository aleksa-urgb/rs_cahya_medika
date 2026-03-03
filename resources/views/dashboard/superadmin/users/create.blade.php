@extends('layouts.app')
@section('title', 'Tambah Pengguna')
@section('page-title', 'Tambah Pengguna Baru')
@section('content')
<div class="row justify-content-center">
<div class="col-12 col-xl-8">
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="section-title">Buat Akun Pengguna Baru</div>
    <a href="{{ route('superadmin.users') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>
<div class="card">
    <div class="card-header"><i class="bi bi-person-plus me-2 text-primary"></i>Data Pengguna</div>
    <div class="card-body">
        <form method="POST" action="{{ route('superadmin.users.store') }}">
            @csrf
            <div class="row g-3 mb-3">
                <div class="col-12 col-md-6">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required maxlength="255">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required maxlength="255">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Role *</label>
                    <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                        <option value="">— Pilih Role —</option>
                        <option value="superadmin" {{ old('role')=='superadmin'?'selected':'' }}>Super Administrator</option>
                        <option value="admin" {{ old('role')=='admin'?'selected':'' }}>Admin RS</option>
                        <option value="user" {{ old('role')=='user'?'selected':'' }}>User Umum</option>
                    </select>
                    @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Telepon</label>
                    <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" maxlength="20">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Nama Rumah Sakit</label>
                    <input type="text" name="hospital_name" class="form-control @error('hospital_name') is-invalid @enderror" value="{{ old('hospital_name') }}" maxlength="255">
                    @error('hospital_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Kode RS</label>
                    <input type="text" name="hospital_code" class="form-control @error('hospital_code') is-invalid @enderror" value="{{ old('hospital_code') }}" maxlength="20" style="text-transform:uppercase;" oninput="this.value=this.value.toUpperCase()">
                    @error('hospital_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Password *</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required minlength="8" maxlength="255" placeholder="Min. 8 karakter, huruf besar/kecil, angka, simbol">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Konfirmasi Password *</label>
                    <input type="password" name="password_confirmation" class="form-control" required minlength="8" maxlength="255">
                </div>
            </div>
            <div class="d-flex gap-2 justify-content-end">
                <a href="{{ route('superadmin.users') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-person-plus-fill me-1"></i>Buat Pengguna</button>
            </div>
        </form>
    </div>
</div>
</div></div>
@endsection
