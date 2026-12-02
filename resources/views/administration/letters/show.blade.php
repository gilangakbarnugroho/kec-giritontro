@extends('layouts.dashboard')

@section('title', 'Verifikasi Surat '.$letter->ticket_no)

@section('content')
<div class="mb-3">
    <a href="{{ route('administration.letters') }}" class="text-decoration-none small fw-semibold">← Kembali ke Daftar Surat Desa</a>
    <h2 class="h4 fw-bold mt-1 mb-0">Verifikasi Pengajuan Surat</h2>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        @include('letters.partials.detail-card', ['letter' => $letter, 'showWhatsapp' => true, 'showActor' => false])
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="fas fa-check-double me-2 text-primary"></i>Verifikasi Desa/Kelurahan</h6>
            </div>
            <div class="card-body d-grid gap-3">
                @if($letter->status === 'diajukan')
                    <form method="POST" action="{{ route('administration.letters.verify', $letter->id) }}">
                        @csrf
                        <label class="form-label small fw-semibold">Catatan Desa/Kelurahan (opsional)</label>
                        <textarea name="notes" class="form-control form-control-sm mb-2" rows="2" placeholder="Berkas warga telah sesuai dengan domisili desa/kelurahan"></textarea>
                        <button type="submit" class="btn btn-primary w-100 fw-semibold">
                            <i class="fas fa-check me-1"></i> Verifikasi & Teruskan ke Kecamatan
                        </button>
                    </form>

                    <hr class="my-1">

                    <form method="POST" action="{{ route('administration.letters.reject', $letter->id) }}"
                          data-confirm="Permohonan surat akan ditolak oleh Desa/Kelurahan."
                          data-confirm-title="Tolak permohonan surat?"
                          data-confirm-label="Ya, tolak"
                          data-confirm-tone="danger">
                        @csrf
                        <label class="form-label small fw-semibold text-danger">Tolak Permohonan</label>
                        <textarea name="rejection_reason" class="form-control form-control-sm mb-2" rows="2" required minlength="5" placeholder="Alasan penolakan / berkas belum lengkap"></textarea>
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                            <i class="fas fa-times-circle me-1"></i> Tolak Permohonan
                        </button>
                    </form>
                @else
                    <p class="small text-muted mb-0">
                        Status saat ini: <strong>{{ \App\Models\LetterRequest::statusLabel($letter->status) }}</strong>.
                        Tindak lanjut persetujuan dan penerbitan TTE diproses oleh Admin Kecamatan.
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
