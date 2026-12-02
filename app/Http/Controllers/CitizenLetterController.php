<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLetterRequest;
use App\Models\Department;
use App\Models\LetterRequest;
use App\Services\LetterWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CitizenLetterController extends Controller
{
    public function index()
    {
        $letters = LetterRequest::with('department')
            ->latest()
            ->paginate(12);

        return view('citizen.letters.index', compact('letters'));
    }

    public function create(Request $request)
    {
        $selectedType = (string) $request->query('jenis', 'skck');
        if (! array_key_exists($selectedType, LetterRequest::TYPES)) {
            $selectedType = 'skck';
        }

        $departments = Department::where('is_active', true)->orderBy('name')->get();

        return view('citizen.letters.create', [
            'selectedType' => $selectedType,
            'types' => LetterRequest::TYPES,
            'departments' => $departments,
        ]);
    }

    public function store(StoreLetterRequest $request, LetterWorkflowService $workflow)
    {
        $result = $workflow->submit($request->formPayload(), Auth::user());

        return redirect()->route('citizen.letters.show', $result['letter']->id)
            ->with('success', 'Permohonan surat dikirim. Nomor tiket: '.$result['letter']->ticket_no.' | Kode pelacakan: '.$result['tracking_code']);
    }

    public function show($id)
    {
        $letter = LetterRequest::with(['department', 'histories'])->findOrFail($id);

        return view('citizen.letters.show', compact('letter'));
    }

    public function downloadSignedPdf($id)
    {
        $letter = LetterRequest::findOrFail($id);
        if ($letter->status !== 'selesai' || ! $letter->hasSignedPdf()) {
            return back()->with('error', 'Surat ber-TTE belum tersedia untuk diunduh.');
        }

        return Storage::disk('local')->download(
            $letter->signed_pdf_path,
            'surat-tte-'.$letter->letter_type.'-'.$letter->ticket_no.'.pdf'
        );
    }
}
