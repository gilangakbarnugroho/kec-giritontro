@extends('layouts.dashboard')

@section('title', 'Pengajuan Surat Pengantar')

@section('content')
@include('admin.heading')

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="small text-muted">Total Permohonan</div>
            <div class="fs-3 fw-bold">{{ $summary['total'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="small text-muted">Menunggu Verifikasi</div>
            <div class="fs-3 fw-bold text-warning">{{ $summary['diajukan'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="small text-muted">Siap / Proses TTE</div>
            <div class="fs-3 fw-bold text-primary">{{ $summary['siap_tte'] + $summary['diverifikasi_desa'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="small text-muted">Selesai (Ber-TTE)</div>
            <div class="fs-3 fw-bold text-success">{{ $summary['selesai'] }}</div>
        </div></div>
    </div>
</div>

<form method="GET" action="{{ route('admin.letters') }}" class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Cari Tiket / Pemohon</label>
                <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="LTR-... atau nama pemohon">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Jenis Surat</label>
                <select name="letter_type" class="form-select form-select-sm">
                    <option value="">Semua jenis</option>
                    @foreach(\App\Models\LetterRequest::TYPES as $key => $label)
                        <option value="{{ $key }}" @selected(request('letter_type') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua status</option>
                    @foreach(\App\Models\LetterRequest::STATUS_LABELS as $key => $label)
                        <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Desa/Kelurahan</label>
                <select name="department_id" class="form-select form-select-sm">
                    <option value="">Semua wilayah</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" @selected((string) request('department_id') === (string) $dept->id)>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary flex-fill">Filter</button>
                <a href="{{ route('admin.letters') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </div>
    </div>
</form>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        @if($letters->count() > 0)
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Tiket</th>
                            <th>Jenis Surat</th>
                            <th>Pemohon</th>
                            <th>Desa / Kelurahan</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($letters as $letter)
                            <tr>
                                <td><span class="font-monospace fw-semibold">{{ $letter->ticket_no }}</span></td>
                                <td>{{ \App\Models\LetterRequest::TYPE_SHORT_LABELS[$letter->letter_type] ?? $letter->letter_type }}</td>
                                <td>{{ $letter->applicant_name }}</td>
                                <td>{{ $letter->department?->name ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-{{ \App\Models\LetterRequest::statusBadgeColor($letter->status) }}">
                                        {{ \App\Models\LetterRequest::statusLabel($letter->status) }}
                                    </span>
                                </td>
                                <td class="small text-muted">{{ $letter->created_at?->translatedFormat('d M Y, H:i') }}</td>
                                <td>
                                    <a href="{{ route('admin.letters.show', $letter->id) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-folder-open me-1"></i> Kelola
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $letters->links() }}</div>
        @else
            <div class="text-center py-5 text-muted">
                <i class="fas fa-envelope-open-text fa-2x mb-2 opacity-50"></i>
                <p class="mb-0">Belum ada pengajuan surat pengantar.</p>
            </div>
        @endif
    </div>
</div>
@endsection
