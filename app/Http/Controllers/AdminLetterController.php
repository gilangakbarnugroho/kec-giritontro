<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\LetterRequest;
use App\Services\LetterPdfService;
use App\Services\LetterWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminLetterController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'q' => 'nullable|string|max:100',
            'status' => ['nullable', Rule::in(array_keys(LetterRequest::STATUS_LABELS))],
            'letter_type' => ['nullable', Rule::in(array_keys(LetterRequest::TYPES))],
            'department_id' => ['nullable', 'integer', Rule::exists('departments', 'id')],
        ]);

        $search = trim((string) ($validated['q'] ?? ''));

        $letters = LetterRequest::with(['department', 'user'])
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('ticket_no', 'like', '%'.$search.'%')
                ->orWhere('applicant_name', 'like', '%'.$search.'%')))
            ->when($validated['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($validated['letter_type'] ?? null, fn ($q, $v) => $q->where('letter_type', $v))
            ->when($validated['department_id'] ?? null, fn ($q, $v) => $q->where('department_id', $v))
            ->latest()
            ->paginate(15)
            ->appends($request->query());

        $summary = [
            'total' => LetterRequest::count(),
            'diajukan' => LetterRequest::where('status', 'diajukan')->count(),
            'diverifikasi_desa' => LetterRequest::where('status', 'diverifikasi_desa')->count(),
            'siap_tte' => LetterRequest::whereIn('status', ['disetujui_kecamatan', 'proses_tte'])->count(),
            'selesai' => LetterRequest::where('status', 'selesai')->count(),
        ];

        $departments = Department::where('is_active', true)->orderBy('name')->get();

        return view('admin.letters.index', compact('letters', 'summary', 'departments'));
    }

    public function show($id)
    {
        $letter = LetterRequest::with(['department', 'user', 'verifier', 'approver', 'tteUploader', 'histories.actor'])
            ->findOrFail($id);

        return view('admin.letters.show', compact('letter'));
    }

    public function verify(Request $request, $id, LetterWorkflowService $workflow)
    {
        $letter = LetterRequest::findOrFail($id);
        if (! LetterRequest::canTransition($letter->status, 'diverifikasi_desa')) {
            return back()->with('error', 'Permohonan pada status ini tidak dapat diverifikasi.');
        }

        $validated = $request->validate(['notes' => 'nullable|string|max:1000']);
        $workflow->verifyByUnitOrAdmin($letter, Auth::user(), $validated['notes'] ?? 'Diverifikasi oleh Admin Kecamatan.');

        return back()->with('success', 'Permohonan surat berhasil diverifikasi.');
    }

    public function approve(Request $request, $id, LetterWorkflowService $workflow)
    {
        $letter = LetterRequest::findOrFail($id);
        if (! LetterRequest::canTransition($letter->status, 'disetujui_kecamatan')) {
            return back()->with('error', 'Permohonan pada status ini tidak dapat disetujui.');
        }

        $validated = $request->validate(['notes' => 'nullable|string|max:1000']);
        $workflow->approveByKecamatan($letter, Auth::user(), $validated['notes'] ?? null);

        return back()->with('success', 'Permohonan disetujui Kecamatan. Silakan unduh PDF draf untuk proses TTE di Srikandi.');
    }

    public function downloadDraftPdf($id, LetterPdfService $pdfService, LetterWorkflowService $workflow)
    {
        $letter = LetterRequest::with('department')->findOrFail($id);
        if (! in_array($letter->status, ['disetujui_kecamatan', 'proses_tte', 'selesai'], true)) {
            return back()->with('error', 'Setujui permohonan di tingkat Kecamatan terlebih dahulu sebelum mengunduh draf Srikandi.');
        }

        if ($letter->status === 'disetujui_kecamatan') {
            $workflow->markProcessTte($letter, Auth::user());
        }

        return $pdfService->makeDraftPdf($letter)->download($pdfService->draftFilename($letter));
    }

    public function uploadSignedPdf(Request $request, $id, LetterWorkflowService $workflow)
    {
        $letter = LetterRequest::findOrFail($id);
        if (! in_array($letter->status, ['disetujui_kecamatan', 'proses_tte', 'selesai'], true)) {
            return back()->with('error', 'Permohonan belum berada pada tahap proses TTE.');
        }

        $validated = $request->validate([
            'signed_pdf' => 'required|file|mimes:pdf|max:5120',
            'notes' => 'nullable|string|max:1000',
        ], [
            'signed_pdf.mimes' => 'Berkas hasil TTE harus berformat PDF.',
            'signed_pdf.max' => 'Ukuran PDF hasil TTE maksimal 5 MB.',
        ]);

        $workflow->uploadSignedPdf($letter, Auth::user(), $request->file('signed_pdf'), $validated['notes'] ?? null);

        return back()->with('success', 'PDF ber-TTE berhasil diunggah. Pemohon kini dapat mengunduh surat.');
    }

    public function downloadSignedPdf($id)
    {
        $letter = LetterRequest::findOrFail($id);
        if (! $letter->hasSignedPdf()) {
            return back()->with('error', 'Berkas PDF ber-TTE belum tersedia.');
        }

        return Storage::disk('local')->download(
            $letter->signed_pdf_path,
            'surat-tte-'.$letter->letter_type.'-'.$letter->ticket_no.'.pdf'
        );
    }

    public function reject(Request $request, $id, LetterWorkflowService $workflow)
    {
        $letter = LetterRequest::findOrFail($id);
        if (! LetterRequest::canTransition($letter->status, 'ditolak')) {
            return back()->with('error', 'Permohonan pada status ini tidak dapat ditolak.');
        }

        $validated = $request->validate([
            'rejection_reason' => 'required|string|min:5|max:1000',
        ]);

        $workflow->reject($letter, Auth::user(), $validated['rejection_reason']);

        return back()->with('success', 'Permohonan surat ditolak dengan catatan.');
    }
}
