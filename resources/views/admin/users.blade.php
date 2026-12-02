@extends('layouts.dashboard')

@section('title', 'Manajemen Pengguna')

@section('content')
@include('admin.heading')

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>
        <strong>Periksa kembali isian:</strong>
        <ul class="mb-0 mt-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<form method="GET" action="{{ route('admin.users') }}" class="row g-2 align-items-end mb-3">
    @if(request()->filled('q'))
        <input type="hidden" name="q" value="{{ request('q') }}">
    @endif
    <div class="col-md-4">
        <label class="form-label small fw-semibold mb-1" for="filter-role">Filter Peran</label>
        <select id="filter-role" name="role" class="form-select form-select-sm">
            <option value="">Semua peran</option>
            <option value="admin" @selected(request('role') === 'admin')>Admin Kecamatan</option>
            <option value="department_head" @selected(request('role') === 'department_head')>Kepala Desa/Lurah</option>
            <option value="staff" @selected(request('role') === 'staff')>Perangkat Desa/Kelurahan</option>
            <option value="citizen" @selected(request('role') === 'citizen')>Warga / Masyarakat</option>
        </select>
    </div>
    <div class="col-md-5">
        <label class="form-label small fw-semibold mb-1" for="filter-dept">Filter Desa/Kelurahan</label>
        <select id="filter-dept" name="department_id" class="form-select form-select-sm">
            <option value="">Semua wilayah</option>
            @foreach($departments as $dept)
                <option value="{{ $dept->id }}" @selected((string) request('department_id') === (string) $dept->id)>{{ $dept->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-sm btn-primary flex-fill">Terapkan Filter</button>
        @if(request()->filled('role') || request()->filled('department_id'))
            <a href="{{ route('admin.users', request()->only('q')) }}" class="btn btn-sm btn-outline-secondary">Reset</a>
        @endif
    </div>
</form>

<div class="users-card">
    <div class="users-card-header">
        <i class="fas fa-users"></i>
        <h3>Daftar Pengguna ({{ $users->total() }} Total)</h3>
    </div>
    <div class="users-card-body">
        @if($users->count() > 0)
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th style="width: 6%;">ID</th>
                            <th style="width: 24%;">Nama & Email</th>
                            <th style="width: 17%;">Peran</th>
                            <th style="width: 21%;">Desa/Kelurahan</th>
                            <th style="width: 12%;">Status</th>
                            <th style="width: 20%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        @php
                            $roleColors = [
                                'admin' => ['bg' => '#eff6ff', 'color' => '#1e3a8a', 'label' => 'Admin Kecamatan'],
                                'department_head' => ['bg' => '#fef3c7', 'color' => '#92400e', 'label' => 'Kepala Desa/Lurah'],
                                'staff' => ['bg' => '#e0f2fe', 'color' => '#0369a1', 'label' => 'Perangkat Desa'],
                                'citizen' => ['bg' => '#f0fdf4', 'color' => '#047857', 'label' => 'Warga'],
                            ];
                            $roleInfo = $roleColors[$user->role] ?? ['bg' => '#f8f9fa', 'color' => '#666', 'label' => ucfirst($user->role)];
                        @endphp
                        <tr>
                            <td>
                                <span style="background: #eff6ff; color: #1e3a8a; padding: 0.25rem 0.65rem; border-radius: 10px; font-weight: 700; font-size: 0.8rem;">
                                    #{{ $user->id }}
                                </span>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 0.75rem;">
                                    <div style="width: 36px; height: 36px; background: linear-gradient(135deg, #0f2e5a 0%, #1d4ed8 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fbbf24; font-weight: 700; font-size: 0.9rem; flex-shrink: 0;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight: 600; color: var(--text-main);">{{ $user->name }}</div>
                                        <div style="font-size: 0.8rem; color: var(--text-subtle);">{{ $user->email }}</div>
                                        @if($user->position)
                                            <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $user->position }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span style="background: {{ $roleInfo['bg'] }}; color: {{ $roleInfo['color'] }}; padding: 0.35rem 0.75rem; border-radius: 12px; font-size: 0.8rem; font-weight: 600; display: inline-block;">
                                    {{ $roleInfo['label'] }}
                                </span>
                            </td>
                            <td>
                                <span style="color: var(--text-muted); font-size: 0.9rem;">
                                    {{ $user->department ? $user->department->name : 'Tingkat Kecamatan / Umum' }}
                                </span>
                            </td>
                            <td>
                                @if($user->is_active)
                                    <span style="background: #f0fdf4; color: #047857; padding: 0.3rem 0.7rem; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                        Aktif
                                    </span>
                                @else
                                    <span style="background: #fef2f2; color: #dc2626; padding: 0.3rem 0.7rem; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#viewUserModal{{ $user->id }}" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}" title="Edit akun">
                                        <i class="fas fa-pen"></i>
                                    </button>
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.toggle_status', $user->id) }}" method="POST"
                                              data-confirm="{{ $user->is_active ? 'Akun '.$user->name.' akan dinonaktifkan. Pengguna tidak akan bisa login sampai diaktifkan kembali.' : 'Akun '.$user->name.' akan diaktifkan kembali.' }}"
                                              data-confirm-title="{{ $user->is_active ? 'Nonaktifkan akun?' : 'Aktifkan akun?' }}"
                                              data-confirm-label="{{ $user->is_active ? 'Ya, nonaktifkan' : 'Ya, aktifkan' }}"
                                              data-confirm-tone="{{ $user->is_active ? 'danger' : 'success' }}">
                                            @csrf
                                            <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}" title="{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                <i class="fas {{ $user->is_active ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.users.delete', $user->id) }}" method="POST"
                                              data-confirm="Hapus akun {{ $user->name }}? Akun yang sudah memiliki riwayat laporan/surat tidak dapat dihapus dan sebaiknya dinonaktifkan."
                                              data-confirm-title="Hapus akun?"
                                              data-confirm-label="Ya, hapus"
                                              data-confirm-tone="danger">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus akun">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $users->links() }}
                </div>
            @endif
        @else
            <div class="empty-state">
                <i class="fas fa-users"></i>
                <p>Belum ada pengguna yang cocok dengan filter</p>
                <p style="font-size: 0.9rem; color: #94a3b8; margin-top: 0.5rem;">Klik tombol "Tambah akun" untuk membuat akun perangkat desa atau admin baru.</p>
            </div>
        @endif
    </div>
</div>

<!-- Create User Modal -->
<div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="createUserModalLabel">Tambah Akun Pengguna / Perangkat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required maxlength="255">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required maxlength="255">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Peran</label>
                            <select name="role" class="form-select js-user-role" data-target="#createUserDeptWrap" required>
                                <option value="staff" @selected(old('role', 'staff') === 'staff')>Perangkat Desa/Kelurahan</option>
                                <option value="department_head" @selected(old('role') === 'department_head')>Kepala Desa/Lurah</option>
                                <option value="admin" @selected(old('role') === 'admin')>Admin Kecamatan</option>
                                <option value="citizen" @selected(old('role') === 'citizen')>Warga / Masyarakat</option>
                            </select>
                        </div>
                        <div class="col-md-6" id="createUserDeptWrap">
                            <label class="form-label">Desa / Kelurahan</label>
                            <select name="department_id" class="form-select">
                                <option value="">— Pilih Desa / Kelurahan —</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" @selected((string) old('department_id') === (string) $dept->id)>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                            <div class="form-text">Wajib diisi untuk Kepala Desa/Lurah dan Perangkat Desa/Kelurahan.</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jabatan (opsional)</label>
                            <input type="text" name="position" class="form-control" value="{{ old('position') }}" placeholder="Contoh: Sekdes / Kasi Pelayanan" maxlength="100">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">NIP / NIAP (opsional)</label>
                            <input type="text" name="employee_id" class="form-control" value="{{ old('employee_id') }}" maxlength="50">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">No. HP/WA (opsional)</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" maxlength="30">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Kata Sandi</label>
                            <input type="password" name="password" class="form-control" required minlength="8">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Konfirmasi Kata Sandi</label>
                            <input type="password" name="password_confirmation" class="form-control" required minlength="8">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input type="hidden" name="is_active" value="0">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="createUserActive" checked>
                                <label class="form-check-label" for="createUserActive">Akun langsung aktif</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View & Edit User Modals -->
@foreach($users as $user)
<div class="modal fade" id="viewUserModal{{ $user->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Pengguna #{{ $user->id }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <h6 class="fw-bold">Informasi Akun</h6>
                        <p class="mb-1"><strong>Nama:</strong> {{ $user->name }}</p>
                        <p class="mb-1"><strong>Email:</strong> {{ $user->email }}</p>
                        <p class="mb-1"><strong>No. HP/WA:</strong> {{ $user->phone ?: '-' }}</p>
                        <p class="mb-1"><strong>Jabatan:</strong> {{ $user->position ?: '-' }}</p>
                        <p class="mb-0"><strong>NIP/NIAP:</strong> {{ $user->employee_id ?: '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold">Wilayah & Aktivitas</h6>
                        <p class="mb-1"><strong>Desa/Kelurahan:</strong> {{ $user->department?->name ?? 'Tingkat Kecamatan / Umum' }}</p>
                        <p class="mb-1"><strong>Status:</strong> {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</p>
                        <p class="mb-1"><strong>Terdaftar:</strong> {{ $user->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</p>
                        <p class="mb-0"><strong>Terakhir diperbarui:</strong> {{ $user->updated_at?->translatedFormat('d F Y, H:i') ?? '-' }}</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Akun — {{ $user->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required maxlength="255">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ $user->email }}" required maxlength="255">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Peran</label>
                            <select name="role" class="form-select js-user-role" data-target="#editUserDeptWrap{{ $user->id }}" required>
                                <option value="staff" @selected($user->role === 'staff')>Perangkat Desa/Kelurahan</option>
                                <option value="department_head" @selected($user->role === 'department_head')>Kepala Desa/Lurah</option>
                                <option value="admin" @selected($user->role === 'admin')>Admin Kecamatan</option>
                                <option value="citizen" @selected($user->role === 'citizen')>Warga / Masyarakat</option>
                            </select>
                        </div>
                        <div class="col-md-6" id="editUserDeptWrap{{ $user->id }}">
                            <label class="form-label">Desa / Kelurahan</label>
                            <select name="department_id" class="form-select">
                                <option value="">— Pilih Desa / Kelurahan —</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" @selected((string) $user->department_id === (string) $dept->id)>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jabatan (opsional)</label>
                            <input type="text" name="position" class="form-control" value="{{ $user->position }}" maxlength="100">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">NIP / NIAP (opsional)</label>
                            <input type="text" name="employee_id" class="form-control" value="{{ $user->employee_id }}" maxlength="50">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">No. HP/WA (opsional)</label>
                            <input type="text" name="phone" class="form-control" value="{{ $user->phone }}" maxlength="30">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kata Sandi Baru (kosongkan jika tidak diubah)</label>
                            <input type="password" name="password" class="form-control" minlength="8" autocomplete="new-password">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" name="password_confirmation" class="form-control" minlength="8" autocomplete="new-password">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input type="hidden" name="is_active" value="0">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editUserActive{{ $user->id }}" @checked($user->is_active)>
                                <label class="form-check-label" for="editUserActive{{ $user->id }}">Akun aktif</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<script>
document.addEventListener('DOMContentLoaded', function () {
    function syncDeptField(select) {
        var wrap = document.querySelector(select.dataset.target);
        if (!wrap) return;
        var deptSelect = wrap.querySelector('select[name="department_id"]');
        var needsDept = select.value === 'staff' || select.value === 'department_head';
        wrap.style.opacity = needsDept ? '1' : '0.55';
        if (deptSelect) {
            deptSelect.required = needsDept;
            if (!needsDept) {
                deptSelect.value = '';
            }
        }
    }
    document.querySelectorAll('.js-user-role').forEach(function (select) {
        syncDeptField(select);
        select.addEventListener('change', function () {
            syncDeptField(select);
        });
    });
});
</script>
@endsection
