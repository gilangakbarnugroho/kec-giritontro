<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\LetterRequest;
use App\Models\LetterRequestHistory;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LetterWorkflowService
{
    public function submit(array $attributes, ?User $actor = null): array
    {
        $trackingCode = Str::upper(Str::random(12));

        $letter = DB::transaction(function () use ($attributes, $actor, $trackingCode) {
            $letter = LetterRequest::create([
                'letter_type' => $attributes['letter_type'],
                'department_id' => $attributes['department_id'],
                'user_id' => $actor?->id,
                'applicant_name' => $attributes['applicant_name'],
                'applicant_phone' => $attributes['applicant_phone'],
                'applicant_email' => $attributes['applicant_email'] ?? null,
                'form_data' => $attributes['form_data'],
                'jumlah_lampiran' => $attributes['jumlah_lampiran'] ?? '-',
                'tracking_token_hash' => hash('sha256', $trackingCode),
                'status' => 'diajukan',
            ]);

            LetterRequestHistory::create([
                'letter_request_id' => $letter->id,
                'user_id' => $actor?->id,
                'from_status' => null,
                'to_status' => 'diajukan',
                'note' => 'Permohonan surat dikirim oleh pemohon.',
            ]);

            AuditLog::record($letter, $actor ? 'letter_submitted' : 'letter_public_submitted', [], [
                'ticket_no' => $letter->ticket_no,
                'letter_type' => $letter->letter_type,
                'department_id' => $letter->department_id,
                'status' => 'diajukan',
            ]);

            return $letter;
        });

        return ['letter' => $letter, 'tracking_code' => $trackingCode];
    }

    public function verifyByUnitOrAdmin(LetterRequest $letter, User $actor, ?string $notes = null): LetterRequest
    {
        return DB::transaction(function () use ($letter, $actor, $notes) {
            $from = $letter->status;
            $letter->update([
                'status' => 'diverifikasi_desa',
                'desa_notes' => $notes ?: $letter->desa_notes,
                'verified_by' => $actor->id,
                'verified_at' => now(),
            ]);

            $this->recordHistory($letter, $actor, $from, 'diverifikasi_desa', $notes ?: 'Permohonan diverifikasi oleh petugas.');
            AuditLog::record($letter, 'letter_verified', ['status' => $from], ['status' => 'diverifikasi_desa']);

            return $letter;
        });
    }

    public function approveByKecamatan(LetterRequest $letter, User $actor, ?string $notes = null): LetterRequest
    {
        return DB::transaction(function () use ($letter, $actor, $notes) {
            $from = $letter->status;
            $payload = [
                'status' => 'disetujui_kecamatan',
                'admin_notes' => $notes ?: $letter->admin_notes,
                'approved_by' => $actor->id,
                'approved_at' => now(),
            ];
            if (! $letter->verified_by) {
                $payload['verified_by'] = $actor->id;
                $payload['verified_at'] = now();
            }

            $letter->update($payload);
            $this->recordHistory($letter, $actor, $from, 'disetujui_kecamatan', $notes ?: 'Disetujui Admin Kecamatan untuk proses TTE.');
            AuditLog::record($letter, 'letter_approved', ['status' => $from], ['status' => 'disetujui_kecamatan']);

            return $letter;
        });
    }

    public function markProcessTte(LetterRequest $letter, User $actor, ?string $note = null): LetterRequest
    {
        if ($letter->status !== 'disetujui_kecamatan') {
            return $letter;
        }

        return DB::transaction(function () use ($letter, $actor, $note) {
            $from = $letter->status;
            $letter->update(['status' => 'proses_tte']);
            $this->recordHistory($letter, $actor, $from, 'proses_tte', $note ?: 'Draf PDF diunduh untuk pengajuan TTE di Srikandi.');
            AuditLog::record($letter, 'letter_tte_processing', ['status' => $from], ['status' => 'proses_tte']);

            return $letter;
        });
    }

    public function uploadSignedPdf(LetterRequest $letter, User $actor, UploadedFile $file, ?string $notes = null): LetterRequest
    {
        return DB::transaction(function () use ($letter, $actor, $file, $notes) {
            $from = $letter->status;
            $oldPath = $letter->signed_pdf_path;

            $filename = $letter->ticket_no.'-signed-'.Str::random(6).'.pdf';
            $storedPath = $file->storeAs('letters/signed', $filename, 'local');

            $payload = [
                'signed_pdf_path' => $storedPath,
                'signed_at' => now(),
                'tte_uploaded_by' => $actor->id,
                'admin_notes' => $notes ?: $letter->admin_notes,
            ];
            if ($from !== 'selesai') {
                $payload['status'] = 'selesai';
            }

            $letter->update($payload);

            if ($oldPath && $oldPath !== $storedPath && Storage::disk('local')->exists($oldPath)) {
                Storage::disk('local')->delete($oldPath);
            }

            $this->recordHistory(
                $letter,
                $actor,
                $from,
                $letter->status,
                $notes ?: ($from === 'selesai' ? 'Berkas PDF ber-TTE diperbarui.' : 'PDF ber-TTE diunggah. Surat siap diunduh pemohon.')
            );

            AuditLog::record($letter, 'letter_signed_uploaded', ['status' => $from], ['status' => $letter->status]);

            return $letter;
        });
    }

    public function reject(LetterRequest $letter, User $actor, string $reason): LetterRequest
    {
        return DB::transaction(function () use ($letter, $actor, $reason) {
            $from = $letter->status;
            $letter->update([
                'status' => 'ditolak',
                'rejection_reason' => $reason,
            ]);

            $this->recordHistory($letter, $actor, $from, 'ditolak', 'Ditolak: '.$reason);
            AuditLog::record($letter, 'letter_rejected', ['status' => $from], ['status' => 'ditolak', 'reason' => $reason]);

            return $letter;
        });
    }

    private function recordHistory(LetterRequest $letter, User $actor, ?string $from, string $to, string $note): void
    {
        LetterRequestHistory::create([
            'letter_request_id' => $letter->id,
            'user_id' => $actor->id,
            'from_status' => $from,
            'to_status' => $to,
            'note' => $note,
        ]);
    }
}
