<?php

namespace App\Models;

use App\Exceptions\InvalidStatusTransition;
use App\Models\Scopes\UnitIsolationScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LetterRequest extends Model
{
    use HasFactory;

    public const TYPES = [
        'skck' => 'Surat Pengantar SKCK',
        'nikah' => 'Surat Pengantar Nikah',
        'kk' => 'Surat Pengantar Permohonan Kartu Keluarga',
    ];

    public const TYPE_SHORT_LABELS = [
        'skck' => 'Pengantar SKCK',
        'nikah' => 'Pengantar Nikah',
        'kk' => 'Pengantar KK',
    ];

    public const STATUS_LABELS = [
        'diajukan' => 'Diajukan',
        'diverifikasi_desa' => 'Diverifikasi Desa/Kelurahan',
        'disetujui_kecamatan' => 'Disetujui Kecamatan',
        'proses_tte' => 'Proses TTE Srikandi',
        'selesai' => 'Selesai (Siap Diunduh)',
        'ditolak' => 'Ditolak',
    ];

    /**
     * Allowed workflow transitions: current status => next statuses.
     * Terminal statuses ('selesai', 'ditolak') are omitted.
     */
    public const STATUS_TRANSITIONS = [
        'diajukan' => ['diverifikasi_desa', 'disetujui_kecamatan', 'ditolak'],
        'diverifikasi_desa' => ['disetujui_kecamatan', 'ditolak'],
        'disetujui_kecamatan' => ['proses_tte', 'selesai', 'ditolak'],
        'proses_tte' => ['selesai', 'ditolak'],
    ];

    protected $fillable = [
        'ticket_no',
        'letter_type',
        'department_id',
        'user_id',
        'applicant_name',
        'applicant_phone',
        'applicant_email',
        'form_data',
        'jumlah_lampiran',
        'tracking_token_hash',
        'status',
        'desa_notes',
        'admin_notes',
        'rejection_reason',
        'verified_by',
        'verified_at',
        'approved_by',
        'approved_at',
        'tte_uploaded_by',
        'signed_pdf_path',
        'signed_at',
    ];

    protected $hidden = [
        'applicant_phone',
        'applicant_email',
        'form_data',
        'tracking_token_hash',
        'signed_pdf_path',
    ];

    protected $casts = [
        'applicant_phone' => 'encrypted',
        'applicant_email' => 'encrypted',
        'form_data' => 'encrypted:array',
        'verified_at' => 'datetime',
        'approved_at' => 'datetime',
        'signed_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope(new UnitIsolationScope);

        static::creating(function (LetterRequest $letter) {
            if (empty($letter->ticket_no)) {
                $letter->ticket_no = static::generateUniqueTicketNumber();
            }
            if (empty($letter->status)) {
                $letter->status = 'diajukan';
            }
        });

        static::updating(function (LetterRequest $letter) {
            if (! $letter->isDirty('status')) {
                return;
            }
            $from = (string) $letter->getOriginal('status');
            $to = (string) $letter->status;
            if ($from === $to) {
                return;
            }
            if (! static::canTransition($from, $to)) {
                throw new InvalidStatusTransition("Perubahan status surat dari '{$from}' ke '{$to}' tidak diizinkan.");
            }
        });
    }

    public static function generateUniqueTicketNumber(): string
    {
        do {
            $ticket = 'LTR-'.date('Ymd').'-'.strtoupper(Str::random(6));
        } while (static::withoutGlobalScope(UnitIsolationScope::class)->where('ticket_no', $ticket)->exists());

        return $ticket;
    }

    public static function canTransition(string $from, string $to): bool
    {
        return in_array($to, self::STATUS_TRANSITIONS[$from] ?? [], true);
    }

    public static function typeLabel(?string $type): string
    {
        return self::TYPES[$type] ?? strtoupper((string) $type);
    }

    public static function statusLabel(?string $status): string
    {
        return self::STATUS_LABELS[$status] ?? ucfirst(str_replace('_', ' ', (string) $status));
    }

    public static function statusBadgeColor(?string $status): string
    {
        return match ($status) {
            'diajukan' => 'warning',
            'diverifikasi_desa' => 'info',
            'disetujui_kecamatan' => 'primary',
            'proses_tte' => 'secondary',
            'selesai' => 'success',
            'ditolak' => 'danger',
            default => 'secondary',
        };
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function tteUploader()
    {
        return $this->belongsTo(User::class, 'tte_uploaded_by');
    }

    public function histories()
    {
        return $this->hasMany(LetterRequestHistory::class)->orderBy('created_at');
    }

    public function hasSignedPdf(): bool
    {
        return ! empty($this->signed_pdf_path)
            && \Illuminate\Support\Facades\Storage::disk('local')->exists($this->signed_pdf_path);
    }

    public function whatsappLink(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->applicant_phone);
        if ($digits === '') {
            return null;
        }
        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (! str_starts_with($digits, '62')) {
            $digits = '62'.$digits;
        }

        $text = rawurlencode(
            "Halo {$this->applicant_name}, terkait permohonan ".self::typeLabel($this->letter_type)
            ." (Tiket: {$this->ticket_no}) di ".config('giritontro.short_name')
            .", status saat ini: ".self::statusLabel($this->status)."."
        );

        return "https://wa.me/{$digits}?text={$text}";
    }
}
