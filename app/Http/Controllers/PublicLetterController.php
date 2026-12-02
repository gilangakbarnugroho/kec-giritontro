<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLetterRequest;
use App\Models\Department;
use App\Models\LetterRequest;
use App\Services\LetterWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PublicLetterController extends Controller
{
    public function create(Request $request, ?string $type = null)
    {
        $selectedType = $type ?: (string) $request->query('jenis', 'skck');
        if (! array_key_exists($selectedType, LetterRequest::TYPES)) {
            $selectedType = 'skck';
        }

        $departments = Department::where('is_active', true)->orderBy('name')->get();

        return view('public.letters.create', [
            'selectedType' => $selectedType,
            'types' => LetterRequest::TYPES,
            'departments' => $departments,
        ]);
    }

    public function store(StoreLetterRequest $request, LetterWorkflowService $workflow)
    {
        $actor = Auth::check() && Auth::user()->isCitizen() ? Auth::user() : null;
        $result = $workflow->submit($request->formPayload(), $actor);

        return redirect()->route('public.track')
            ->with('tracking_ticket', $result['letter']->ticket_no)
            ->with('tracking_code', $result['tracking_code'])
            ->with('submission_success', true)
            ->with('letter_submitted', true);
    }
}
