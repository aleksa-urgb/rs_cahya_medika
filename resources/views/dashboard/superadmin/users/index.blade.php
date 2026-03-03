@extends('layouts.app')
@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div><div class="section-title">Manajemen Pengguna</div><div class="section-sub">Kelola akun admin dan pengguna sistem</div></div>
    <a href="{{ route('superadmin.users.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-person-plus-fill me-1"></i>Tambah Pengguna</a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form class="row g-2" method="GET">
            <div class="col-12 col-md-4">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama, email, RS..." value="{{ request('search') }}">
            </div>
            <div class="col-6 col-md-2">
                <select name="role" class="form-select form-select-sm">
                    <option value="">Semua Role</option>
                    <option value="superadmin" {{ request('role')=='superadmin'?'selected':'' }}>Super Admin</option>
                    <option value="admin" {{ request('role')=='admin'?'selected':'' }}>Admin RS</option>
                    <option value="user" {{ request('role')=='user'?'selected':'' }}>User</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="1" {{ request('status')=='1'?'selected':'' }}>Aktif</option>
                    <option value="0" {{ request('status')=='0'?'selected':'' }}>Nonaktif</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i></button>
                <a href="{{ route('superadmin.users') }}" class="btn btn-sm btn-outline-secondary ms-1">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>Nama</th><th>Email</th><th>Role</th><th>Rumah Sakit</th><th>Status</th><th>Login Terakhir</th><th>Dibuat</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                    <tr class="{{ $u->trashed() ? 'table-danger opacity-75' : '' }}">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar" style="width:30px;height:30px;border-radius:50%;background:{{ $u->role==='superadmin'?'#EF233C':($u->role==='admin'?'var(--primary)':'var(--accent)') }};flex-shrink:0;display:inline-flex;align-items:center;justify-content:center;color:#fff;font-size:.65rem;font-weight:700;">
                                    {{ strtoupper(substr($u->name,0,2)) }}
                                </div>
                                <div>
                                    <div style="font-weight:600;font-size:.8rem;">{{ $u->name }}</div>
                                    @if($u->trashed())<small class="text-danger">Dihapus</small>@endif
                                </div>
                            </div>
                        </td>
                        <td style="font-size:.78rem;">{{ $u->email }}</td>
                        <td>
                            @if($u->role==='superadmin')<span class="badge bg-danger">Super Admin</span>
                            @elseif($u->role==='admin')<span class="badge bg-primary">Admin RS</span>
                            @else<span class="badge bg-secondary">User</span>@endif
                        </td>
                        <td style="font-size:.78rem;">
                            <div>{{ $u->hospital_name ?? '–' }}</div>
                            @if($u->hospital_code)<div style="font-size:.68rem;color:#8a94ae;">{{ $u->hospital_code }}</div>@endif
                        </td>
                        <td>
                            @if($u->is_active)<span class="badge" style="background:rgba(6,214,160,.15);color:#059669;">Aktif</span>
                            @else<span class="badge" style="background:rgba(239,35,60,.12);color:#b91c1c;">Nonaktif</span>@endif
                        </td>
                        <td style="font-size:.73rem;color:#8a94ae;">{{ $u->last_login_at ? $u->last_login_at->diffForHumans() : 'Belum pernah' }}</td>
                        <td style="font-size:.73rem;color:#8a94ae;">{{ $u->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('superadmin.users.edit',$u->id) }}" class="btn btn-xs btn-outline-primary" style="font-size:.7rem;padding:.15rem .5rem;">Edit</a>
                                @if($u->id !== auth()->id())
                                <form method="POST" action="{{ route('superadmin.users.toggle',$u->id) }}" class="d-inline"
                                      onsubmit="return confirm('Ubah status pengguna ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-xs {{ $u->is_active?'btn-outline-warning':'btn-outline-success' }}" style="font-size:.7rem;padding:.15rem .5rem;">
                                        {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada pengguna ditemukan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $users->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
