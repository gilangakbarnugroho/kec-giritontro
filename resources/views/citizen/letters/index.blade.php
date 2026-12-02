@extends('layouts.dashboard')

@section('title', 'Pengajuan Surat Saya')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h2 class="h4 fw-bold mb-0">Pengajuan Surat Saya</h2>
        <p class="text-muted small mb-0">Riwayat pengajuan Surat Pengantar SKCK, Nikah, dan Kartu Keluarga milik akun Anda.</p>
    </div>
    <a href="{{ route('citizen.letters.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Ajukan Surat Baru
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        @if($letters->count() > 0)
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Tiket</th>
                            <th>Jenis Surat</th>
                            <th>Desa/Kelurahan</th>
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
                                <td>{{ $letter->department?->name ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-{{ \App\Models\LetterRequest::statusBadgeColor($letter->status) }}">
                                        {{ \App\Models\LetterRequest::statusLabel($letter->status) }}
                                    </span>
                                </td>
                                <td class="small text-muted">{{ $letter->created_at?->translatedFormat('d M Y, H:i') }}</td>
                                <td class="d-flex gap-1">
                                    <a href="{{ route('citizen.letters.show', $letter->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                    @if($letter->status === 'selesai' && $letter->hasSignedPdf())
                                        <a href="{{ route('citizen.letters.signed_pdf', $letter->id) }}" class="btn btn-sm btn-success">
                                            <i class="fas fa-download me-1"></i> Unduh PDF
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $letters->links() }}</div>
        @else
            <div class="text-center py-5 text-muted">
                <i class="fas fa-file-signature fa-2x mb-2 opacity-50"></i>
                <p class="mb-2">Anda belum memiliki pengajuan surat pengantar.</p>
                <a href="{{ route('citizen.letters.create') }}" class="btn btn-sm btn-primary">Ajukan Surat Pertama</a>
            </div>
        @endif
    </div>
</div>
@endsection
