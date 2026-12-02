@extends('layouts.dashboard')

@section('title', 'Pengajuan Surat Desa/Kelurahan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <span class="text-uppercase small fw-bold text-primary">LAYANAN DESA / KELURAHAN</span>
        <h2 class="h4 fw-bold mb-0">Verifikasi Surat Pengantar</h2>
        <p class="text-muted small mb-0">Menampilkan permohonan warga untuk wilayah {{ auth()->user()->department?->name ?? 'unit Anda' }}.</p>
    </div>
</div>

<form method="GET" action="{{ route('administration.letters') }}" class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Cari Tiket / Pemohon</label>
                <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="LTR-... atau nama">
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
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua status</option>
                    @foreach(\App\Models\LetterRequest::STATUS_LABELS as $key => $label)
                        <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary flex-fill">Filter</button>
                <a href="{{ route('administration.letters') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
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
                                <td>
                                    <span class="badge bg-{{ \App\Models\LetterRequest::statusBadgeColor($letter->status) }}">
                                        {{ \App\Models\LetterRequest::statusLabel($letter->status) }}
                                    </span>
                                </td>
                                <td class="small text-muted">{{ $letter->created_at?->translatedFormat('d M Y, H:i') }}</td>
                                <td>
                                    <a href="{{ route('administration.letters.show', $letter->id) }}" class="btn btn-sm btn-primary">Periksa</a>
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
                <p class="mb-0">Belum ada pengajuan surat untuk wilayah ini.</p>
            </div>
        @endif
    </div>
</div>
@endsection
