@extends('layouts.app')
@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Pengguna — ' . $user->name)
@section('content')
<div class="row justify-content-center">
<div class="col-12 col-xl-8">
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="section-title">Edit Data Pengguna</div>
    <a href="{{ route('superadmin.users') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>
<div class="card">
    <div class="card-header"><i class="bi bi-pencil-square me-2 text-primary"></i>Form Edit</div>
    <div class="card-body">
        <form method="POST" action="{{ route('superadmin.users.update', $user->id) }}">
            @csrf @method('PUT')
            <div class="row g-3 mb-3">
                <div class="col-12 col-md-6">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name',$user->name) }}" required maxlength="255">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email',$user->email) }}" required maxlength="255">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Role *</label>
                    <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                        <option value="superadmin" {{ old('role',$user->role)=='superadmin'?'selected':'' }}>Super Administrator</option>
                        <option value="admin" {{ old('role',$user->role)=='admin'?'selected':'' }}>Admin RS</option>
                        <option value="user" {{ old('role',$user->role)=='user'?'selected':'' }}>User Umum</option>
                    </select>
                    @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Telepon</label>
                    <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone',$user->phone) }}" maxlength="20">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Nama Rumah Sakit</label>
                    <input type="text" name="hospital_name" class="form-control @error('hospital_name') is-invalid @enderror" value="{{ old('hospital_name',$user->hospital_name) }}" maxlength="255">
                    @error('hospital_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Kode RS</label>
                    <input type="text" name="hospital_code" class="form-control @error('hospital_code') is-invalid @enderror" value="{{ old('hospital_code',$user->hospital_code) }}" maxlength="20" style="text-transform:uppercase;" oninput="this.value=this.value.toUpperCase()">
                    @error('hospital_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Password Baru <small class="text-muted">(kosongkan jika tidak diubah)</small></label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" maxlength="255" placeholder="Isi untuk mengganti password">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-control" maxlength="255">
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active',$user->is_active)?'checked':'' }}>
                        <label class="form-check-label" for="is_active">Akun Aktif</label>
                    </div>
                </div>
            </div>
            <div class="d-flex gap-2 justify-content-end">
                <a href="{{ route('superadmin.users') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
</div></div>
@endsection
