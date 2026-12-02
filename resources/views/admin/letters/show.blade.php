@extends('layouts.dashboard')

@section('title', 'Kelola Surat '.$letter->ticket_no)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <a href="{{ route('admin.letters') }}" class="text-decoration-none small fw-semibold">← Kembali ke Daftar Surat</a>
        <h2 class="h4 fw-bold mt-1 mb-0">Kelola Pengajuan Surat</h2>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        @include('letters.partials.detail-card', ['letter' => $letter, 'showWhatsapp' => true, 'showActor' => true])
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="fas fa-stamp me-2 text-primary"></i>Tindakan Kecamatan</h6>
            </div>
            <div class="card-body d-grid gap-3">
                @if($letter->status === 'diajukan')
                    <form method="POST" action="{{ route('admin.letters.verify', $letter->id) }}">
                        @csrf
                        <label class="form-label small fw-semibold">Catatan Verifikasi (opsional)</label>
                        <textarea name="notes" class="form-control form-control-sm mb-2" rows="2" placeholder="Catatan verifikasi awal"></textarea>
                        <button type="submit" class="btn btn-info text-white w-100 fw-semibold">
                            <i class="fas fa-check me-1"></i> Verifikasi Awal (Desa/Kecamatan)
                        </button>
                    </form>
                @endif

                @if(in_array($letter->status, ['diajukan', 'diverifikasi_desa'], true))
                    <form method="POST" action="{{ route('admin.letters.approve', $letter->id) }}">
                        @csrf
                        <label class="form-label small fw-semibold">Catatan Persetujuan Kecamatan (opsional)</label>
                        <textarea name="notes" class="form-control form-control-sm mb-2" rows="2" placeholder="Siap diajukan TTE Srikandi"></textarea>
                        <button type="submit" class="btn btn-primary w-100 fw-semibold">
                            <i class="fas fa-circle-check me-1"></i> Setujui Kecamatan
                        </button>
                    </form>
                @endif

                @if(in_array($letter->status, ['disetujui_kecamatan', 'proses_tte', 'selesai'], true))
                    <div class="p-3 rounded border bg-light">
                        <div class="fw-semibold small mb-1">1. Draf PDF Srikandi (A4)</div>
                        <p class="small text-muted mb-2">Memuat kop resmi Kecamatan Giritontro dan placeholder <code>${nomor_naskah}</code>, <code>${ttd_pengirim}</code>, dll.</p>
                        <a href="{{ route('admin.letters.draft_pdf', $letter->id) }}" class="btn btn-outline-primary btn-sm w-100 fw-semibold">
                            <i class="fas fa-file-pdf me-1"></i> Unduh PDF Draf Srikandi
                        </a>
                    </div>

                    <form method="POST" action="{{ route('admin.letters.upload_tte', $letter->id) }}" enctype="multipart/form-data" class="p-3 rounded border bg-light">
                        @csrf
                        <div class="fw-semibold small mb-2">2. Unggah PDF Final Ber-TTE</div>
                        <input type="file" name="signed_pdf" accept=".pdf,application/pdf" class="form-control form-control-sm mb-2" required>
                        <input type="text" name="notes" class="form-control form-control-sm mb-2" placeholder="Catatan (opsional)">
                        <button type="submit" class="btn btn-success btn-sm w-100 fw-semibold">
                            <i class="fas fa-upload me-1"></i> {{ $letter->hasSignedPdf() ? 'Perbarui PDF Ber-TTE' : 'Unggah & Selesaikan' }}
                        </button>
                    </form>
                @endif

                @if($letter->hasSignedPdf())
                    <a href="{{ route('admin.letters.signed_pdf', $letter->id) }}" class="btn btn-outline-success w-100 fw-semibold">
                        <i class="fas fa-download me-1"></i> Unduh PDF Final Ber-TTE
                    </a>
                @endif

                @if(\App\Models\LetterRequest::canTransition($letter->status, 'ditolak'))
                    <hr class="my-1">
                    <form method="POST" action="{{ route('admin.letters.reject', $letter->id) }}"
                          data-confirm="Permohonan ini akan ditolak dan tidak dapat dilanjutkan kembali."
                          data-confirm-title="Tolak permohonan surat?"
                          data-confirm-label="Ya, tolak"
                          data-confirm-tone="danger">
                        @csrf
                        <label class="form-label small fw-semibold text-danger">Tolak Permohonan</label>
                        <textarea name="rejection_reason" class="form-control form-control-sm mb-2" rows="2" required minlength="5" placeholder="Tuliskan alasan penolakan untuk pemohon"></textarea>
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                            <i class="fas fa-times-circle me-1"></i> Tolak Permohonan
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
