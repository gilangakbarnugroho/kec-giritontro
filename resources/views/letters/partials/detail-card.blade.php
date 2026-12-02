@php
    $data = $letter->form_data ?? [];
    $fieldLabels = match ($letter->letter_type) {
        'skck' => [
            'Nama Pemohon' => $data['nama_pemohon'] ?? '-',
            'NIK' => $data['nik_pemohon'] ?? '-',
            'Tempat, Tanggal Lahir' => $data['tempat_tanggal_lahir'] ?? '-',
            'Jenis Kelamin' => $data['jenis_kelamin'] ?? '-',
            'Agama' => $data['agama'] ?? '-',
            'Pekerjaan' => $data['pekerjaan'] ?? '-',
            'Alamat' => $data['alamat_lengkap'] ?? '-',
            'Polsek Tujuan' => ($data['nama_polsek'] ?? '-').' / '.($data['wilayah_polsek'] ?? '-'),
        ],
        'nikah' => [
            'Calon Suami' => $data['nama_calon_suami'] ?? '-',
            'NIK Calon Suami' => $data['nik_calon_suami'] ?? '-',
            'TTL Calon Suami' => $data['ttl_calon_suami'] ?? '-',
            'Alamat Calon Suami' => $data['alamat_calon_suami'] ?? '-',
            'Calon Istri' => $data['nama_calon_istri'] ?? '-',
            'NIK Calon Istri' => $data['nik_calon_istri'] ?? '-',
            'TTL Calon Istri' => $data['ttl_calon_istri'] ?? '-',
            'Alamat Calon Istri' => $data['alamat_calon_istri'] ?? '-',
            'Rencana Akad' => $data['tanggal_rencana_akad'] ?? '-',
            'Tempat Akad' => $data['tempat_akad'] ?? '-',
            'Jumlah Lampiran' => $letter->jumlah_lampiran ?: '-',
        ],
        'kk' => [
            'Nama Kepala Keluarga' => $data['nama_kepala_keluarga'] ?? '-',
            'NIK' => $data['nik_kepala_keluarga'] ?? '-',
            'Nomor KK Saat Ini' => $data['nomor_kk_lama'] ?? '-',
            'Alamat' => $data['alamat_lengkap'] ?? '-',
            'Jenis Permohonan' => $data['jenis_permohonan_kk'] ?? '-',
            'Keterangan' => $data['keterangan_permohonan'] ?? '-',
            'Jumlah Lampiran' => $letter->jumlah_lampiran ?: '-',
        ],
        default => [],
    };
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <div>
            <span class="badge bg-{{ \App\Models\LetterRequest::statusBadgeColor($letter->status) }} me-2">
                {{ \App\Models\LetterRequest::statusLabel($letter->status) }}
            </span>
            <strong class="font-monospace">{{ $letter->ticket_no }}</strong>
            <span class="text-muted ms-2">· {{ \App\Models\LetterRequest::typeLabel($letter->letter_type) }}</span>
        </div>
        <div class="text-muted small">
            Diajukan {{ $letter->created_at?->translatedFormat('d M Y, H:i') }} WIB
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="small text-muted">Desa / Kelurahan Asal</div>
                <div class="fw-semibold">{{ $letter->department?->name ?? '-' }}</div>
            </div>
            <div class="col-md-4">
                <div class="small text-muted">Pemohon & Kontak</div>
                <div class="fw-semibold">{{ $letter->applicant_name }}</div>
                <div class="small text-muted">{{ $letter->applicant_phone }} @if($letter->applicant_email)· {{ $letter->applicant_email }}@endif</div>
            </div>
            <div class="col-md-4">
                @if(!empty($showWhatsapp) && $letter->whatsappLink())
                    <div class="small text-muted mb-1">Komunikasi Cepat</div>
                    <a href="{{ $letter->whatsappLink() }}" target="_blank" rel="noopener" class="btn btn-sm btn-success">
                        <i class="fab fa-whatsapp me-1"></i> Hubungi Pemohon via WA
                    </a>
                @endif
            </div>
        </div>

        <h6 class="fw-bold text-primary border-bottom pb-2 mb-3">Rincian Isian Surat</h6>
        <div class="row g-2">
            @foreach($fieldLabels as $label => $value)
                <div class="col-md-6">
                    <div class="p-2 rounded bg-light h-100">
                        <div class="small text-muted">{{ $label }}</div>
                        <div class="fw-semibold" style="word-break: break-word;">{{ $value }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($letter->desa_notes)
            <div class="alert alert-info mt-3 mb-0">
                <strong>Catatan Desa/Kelurahan:</strong> {{ $letter->desa_notes }}
            </div>
        @endif
        @if($letter->admin_notes)
            <div class="alert alert-primary mt-3 mb-0">
                <strong>Catatan Kecamatan:</strong> {{ $letter->admin_notes }}
            </div>
        @endif
        @if($letter->status === 'ditolak' && $letter->rejection_reason)
            <div class="alert alert-danger mt-3 mb-0">
                <strong>Alasan Penolakan:</strong> {{ $letter->rejection_reason }}
            </div>
        @endif
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold"><i class="fas fa-clock-rotate-left me-2 text-primary"></i>Riwayat Proses Surat</h6>
    </div>
    <div class="card-body">
        @forelse($letter->histories as $item)
            <div class="d-flex justify-content-between align-items-start border-bottom py-2">
                <div>
                    <span class="badge bg-{{ \App\Models\LetterRequest::statusBadgeColor($item->to_status) }} me-2">
                        {{ \App\Models\LetterRequest::statusLabel($item->to_status) }}
                    </span>
                    <span class="small">{{ $item->note }}</span>
                    @if(!empty($showActor) && $item->actor)
                        <div class="small text-muted">Oleh: {{ $item->actor->name }}</div>
                    @endif
                </div>
                <span class="small text-muted text-nowrap ms-3">{{ $item->created_at?->translatedFormat('d M Y, H:i') }} WIB</span>
            </div>
        @empty
            <p class="text-muted small mb-0">Belum ada riwayat status.</p>
        @endforelse
    </div>
</div>
