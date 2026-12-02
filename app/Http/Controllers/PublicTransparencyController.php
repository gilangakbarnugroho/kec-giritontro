<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Department;
use App\Models\LetterRequest;
use App\Models\Report;
use App\Models\Scopes\UnitIsolationScope;
use App\Services\WordPressFeedService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * Public (no login) transparency pages: service performance per desa/kelurahan and ticket tracking.
 * Only aggregate numbers and ticket status are exposed; report content and reporter identity never are.
 */
class PublicTransparencyController extends Controller
{
    private const COMPLETED = ['resolved', 'closed'];

    public function landing(WordPressFeedService $wpFeedService)
    {
        // Short cache: the landing page is public, but citizens should still see fresh numbers
        $transparency = Cache::remember('public.transparency', now()->addMinute(), fn () => $this->performanceStats());
        $wpFeed = $wpFeedService->getLandingFeed();

        return view('landing', compact('transparency', 'wpFeed'));
    }

    public function track(Request $request)
    {
        $request->validate(['tiket' => 'nullable|string|max:64', 'kode' => 'nullable|string|max:32']);
        $ticketNo = strtoupper(trim((string) $request->input('tiket', session('tracking_ticket', ''))));
        $ticket = null;
        $error = null;
        $trackingCode = strtoupper(trim((string) $request->input('kode', session('tracking_code', ''))));

        if ($ticketNo !== '') {
            if (! preg_match('/^(RPT|CMP|LTR)-\d{8}-[A-Z0-9]{6}$/', $ticketNo)) {
                $error = 'Format nomor tiket tidak valid. Contoh: RPT-20261001-AB12CD atau LTR-20261201-AB12CD.';
            } else {
                $model = match (true) {
                    str_starts_with($ticketNo, 'RPT-') => Report::class,
                    str_starts_with($ticketNo, 'CMP-') => Complaint::class,
                    default => LetterRequest::class,
                };
                $candidate = $model::withoutGlobalScope(UnitIsolationScope::class)
                    ->with('department:id,name')->where('ticket_no', $ticketNo)->first();
                $ticket = ($candidate && $candidate->tracking_token_hash && $trackingCode !== ''
                    && hash_equals($candidate->tracking_token_hash, hash('sha256', $trackingCode))) ? $candidate : null;
                $error = $ticket ? null : 'Nomor tiket atau kode pelacakan tidak cocok. Periksa kembali keduanya.';

                if ($ticket instanceof LetterRequest) {
                    session()->put("verified_letter_ticket.{$ticket->ticket_no}", true);
                }
            }
        }

        return view('public.track', [
            'ticketNo' => $ticketNo,
            'trackingCode' => $trackingCode,
            'ticket' => $ticket ? $this->publicTicket($ticket) : null,
            'error' => $error,
        ]);
    }

    public function downloadSignedLetter(Request $request, string $ticketNo)
    {
        $ticketNo = strtoupper(trim($ticketNo));
        if (! preg_match('/^LTR-\d{8}-[A-Z0-9]{6}$/', $ticketNo)) {
            abort(404);
        }

        $letter = LetterRequest::withoutGlobalScope(UnitIsolationScope::class)
            ->where('ticket_no', $ticketNo)
            ->firstOrFail();

        $providedCode = strtoupper(trim((string) $request->input('kode', '')));
        $verifiedViaSession = (bool) session("verified_letter_ticket.{$letter->ticket_no}", false);
        $verifiedViaCode = $providedCode !== '' && $letter->tracking_token_hash
            && hash_equals($letter->tracking_token_hash, hash('sha256', $providedCode));

        if (! ($verifiedViaSession || $verifiedViaCode)) {
            abort(403, 'Masukkan nomor tiket dan kode pelacakan yang benar sebelum mengunduh surat.');
        }

        if ($letter->status !== 'selesai' || ! $letter->hasSignedPdf()) {
            return redirect()->route('public.track', ['tiket' => $letter->ticket_no])
                ->with('error', 'Berkas PDF ber-TTE belum tersedia untuk diunduh.');
        }

        return Storage::disk('local')->download(
            $letter->signed_pdf_path,
            'surat-tte-'.$letter->letter_type.'-'.$letter->ticket_no.'.pdf'
        );
    }

    /**
     * Per-OPD report counts plus city-wide totals. Plain CASE/SUM SQL so it runs on SQLite and MySQL.
     */
    private function performanceStats(): array
    {
        $rows = Report::withoutGlobalScope(UnitIsolationScope::class)
            ->selectRaw("
                department_id,
                COUNT(*) as total,
                SUM(CASE WHEN status IN ('resolved', 'closed') THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected,
                SUM(CASE WHEN status IN ('resolved', 'closed') AND resolved_at IS NOT NULL
                         AND sla_due_at IS NOT NULL AND resolved_at <= sla_due_at THEN 1 ELSE 0 END) as on_time
            ")
            ->whereNotNull('department_id')
            ->groupBy('department_id')
            ->get()
            ->keyBy('department_id');

        $departments = Department::where('is_active', true)->orderBy('name')->get(['id', 'name'])
            ->map(function ($department) use ($rows) {
                $row = $rows->get($department->id);

                return $this->summarize($department->name, [
                    'total' => (int) ($row->total ?? 0),
                    'completed' => (int) ($row->completed ?? 0),
                    'rejected' => (int) ($row->rejected ?? 0),
                    'on_time' => (int) ($row->on_time ?? 0),
                ]);
            })
            ->sortByDesc('total')
            ->values()
            ->all();

        $totals = collect(['total', 'completed', 'rejected', 'on_time'])
            ->mapWithKeys(fn ($key) => [$key => (int) $rows->sum($key)])
            ->all();

        return [
            'overall' => $this->summarize('Semua Desa/Kelurahan', $totals),
            'departments' => $departments,
            'generated_at' => now()->translatedFormat('d M Y, H:i'),
        ];
    }

    private function summarize(string $name, array $counts): array
    {
        // Rejected reports never enter the service pipeline, so they are excluded from the completion rate
        $eligible = $counts['total'] - $counts['rejected'];

        return $counts + [
            'name' => $name,
            'in_progress' => max($eligible - $counts['completed'], 0),
            'completion_rate' => $eligible > 0 ? (int) round($counts['completed'] / $eligible * 100) : null,
            'on_time_rate' => $counts['completed'] > 0 ? (int) round($counts['on_time'] / $counts['completed'] * 100) : null,
        ];
    }

    /**
     * The only fields a person holding the ticket number may see without logging in.
     */
    private function publicTicket(Report|Complaint|LetterRequest $ticket): array
    {
        if ($ticket instanceof LetterRequest) {
            return [
                'kind' => 'letter',
                'ticket_no' => $ticket->ticket_no,
                'type' => LetterRequest::typeLabel($ticket->letter_type),
                'department' => $ticket->department?->name ?? '-',
                'category' => LetterRequest::TYPE_SHORT_LABELS[$ticket->letter_type] ?? strtoupper($ticket->letter_type),
                'status' => $ticket->status,
                'status_label' => LetterRequest::statusLabel($ticket->status),
                'step' => $this->letterProgressStep($ticket->status),
                'steps' => ['Diajukan', 'Verifikasi Desa', 'Disetujui Kecamatan', 'Proses TTE', 'Selesai'],
                'created_at' => $ticket->created_at?->translatedFormat('d M Y, H:i'),
                'updated_at' => $ticket->updated_at?->translatedFormat('d M Y, H:i'),
                'sla_due_at' => null,
                'sla_state' => null,
                'can_download_signed' => $ticket->status === 'selesai' && $ticket->hasSignedPdf(),
                'rejection_reason' => $ticket->status === 'ditolak' ? $ticket->rejection_reason : null,
            ];
        }

        $completed = in_array($ticket->status, self::COMPLETED, true);
        $slaState = match (true) {
            ! $ticket->sla_due_at || $ticket->status === 'rejected' => null,
            $completed => ($ticket->resolved_at && $ticket->resolved_at->lte($ticket->sla_due_at)) ? 'on_time' : 'late',
            default => $ticket->sla_due_at->isPast() ? 'overdue' : 'within',
        };

        return [
            'kind' => 'report',
            'ticket_no' => $ticket->ticket_no,
            'type' => $ticket instanceof Report ? 'Laporan' : 'Keluhan',
            'department' => $ticket->department?->name ?? '-',
            'category' => $ticket->category,
            'status' => $ticket->status,
            'status_label' => Report::statusLabel($ticket->status),
            'step' => $this->progressStep($ticket->status),
            'steps' => ['Diterima', 'Diverifikasi', 'Ditangani', 'Selesai'],
            'created_at' => $ticket->created_at?->translatedFormat('d M Y, H:i'),
            'updated_at' => ($ticket->last_activity_at ?? $ticket->updated_at)?->translatedFormat('d M Y, H:i'),
            'sla_due_at' => $ticket->sla_due_at?->translatedFormat('d M Y, H:i'),
            'sla_state' => $slaState,
            'can_download_signed' => false,
            'rejection_reason' => null,
        ];
    }

    private function letterProgressStep(string $status): int
    {
        return match ($status) {
            'diajukan' => 1,
            'diverifikasi_desa' => 2,
            'disetujui_kecamatan' => 3,
            'proses_tte' => 4,
            'selesai' => 5,
            default => 0, // ditolak
        };
    }

    /**
     * Collapse the internal workflow into four public milestones: 1 diterima, 2 diverifikasi, 3 ditangani, 4 selesai.
     */
    private function progressStep(string $status): int
    {
        return match ($status) {
            'submitted', 'pending', 'awaiting_info' => 1,
            'verified' => 2,
            'assigned', 'in_progress', 'reviewed', 'needs_revision', 'awaiting_admin_approval', 'investigating' => 3,
            'resolved', 'closed' => 4,
            default => 0, // rejected
        };
    }
}
