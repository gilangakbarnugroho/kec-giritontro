@extends('layouts.dashboard')

@section('title', 'Detail Surat '.$letter->ticket_no)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <a href="{{ route('citizen.letters.index') }}" class="text-decoration-none small fw-semibold">← Kembali ke Pengajuan Surat Saya</a>
        <h2 class="h4 fw-bold mt-1 mb-0">Detail Pengajuan Surat</h2>
    </div>
    @if($letter->status === 'selesai' && $letter->hasSignedPdf())
        <a href="{{ route('citizen.letters.signed_pdf', $letter->id) }}" class="btn btn-success">
            <i class="fas fa-file-arrow-down me-1"></i> Unduh Surat Ber-TTE (PDF)
        </a>
    @endif
</div>

@include('letters.partials.detail-card', ['letter' => $letter, 'showWhatsapp' => false, 'showActor' => false])
@endsection
