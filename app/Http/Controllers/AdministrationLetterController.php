<?php

namespace App\Http\Controllers;

use App\Models\LetterRequest;
use App\Services\LetterWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdministrationLetterController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'q' => 'nullable|string|max:100',
            'status' => ['nullable', Rule::in(array_keys(LetterRequest::STATUS_LABELS))],
            'letter_type' => ['nullable', Rule::in(array_keys(LetterRequest::TYPES))],
        ]);

        $search = trim((string) ($validated['q'] ?? ''));

        $letters = LetterRequest::with(['department', 'user'])
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('ticket_no', 'like', '%'.$search.'%')
                ->orWhere('applicant_name', 'like', '%'.$search.'%')))
            ->when($validated['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($validated['letter_type'] ?? null, fn ($q, $v) => $q->where('letter_type', $v))
            ->latest()
            ->paginate(15)
            ->appends($request->query());

        return view('administration.letters.index', compact('letters'));
    }

    public function show($id)
    {
        $letter = LetterRequest::with(['department', 'user', 'verifier', 'approver', 'histories.actor'])
            ->findOrFail($id);

        return view('administration.letters.show', compact('letter'));
    }

    public function verify(Request $request, $id, LetterWorkflowService $workflow)
    {
        $letter = LetterRequest::findOrFail($id);
        if (! LetterRequest::canTransition($letter->status, 'diverifikasi_desa')) {
            return back()->with('error', 'Permohonan pada status ini tidak dapat diverifikasi desa/kelurahan.');
        }

        $validated = $request->validate(['notes' => 'nullable|string|max:1000']);
        $workflow->verifyByUnitOrAdmin($letter, Auth::user(), $validated['notes'] ?? 'Diverifikasi oleh Desa/Kelurahan.');

        return back()->with('success', 'Permohonan surat berhasil diverifikasi dan diteruskan ke Kecamatan.');
    }

    public function reject(Request $request, $id, LetterWorkflowService $workflow)
    {
        $letter = LetterRequest::findOrFail($id);
        if ($letter->status !== 'diajukan') {
            return back()->with('error', 'Desa/Kelurahan hanya dapat menolak permohonan yang masih berstatus Diajukan.');
        }

        $validated = $request->validate([
            'rejection_reason' => 'required|string|min:5|max:1000',
        ]);

        $workflow->reject($letter, Auth::user(), $validated['rejection_reason']);

        return back()->with('success', 'Permohonan surat ditolak dengan catatan.');
    }
}
