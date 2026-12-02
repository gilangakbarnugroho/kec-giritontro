<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Complaint;
use App\Models\Department;
use App\Models\Report;
use App\Support\Attachments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PublicSubmissionController extends Controller
{
    public function createReport()
    {
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        return view('public.submit', ['type' => 'report', 'departments' => $departments]);
    }

    public function createComplaint()
    {
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        return view('public.submit', ['type' => 'complaint', 'departments' => $departments]);
    }

    public function storeReport(Request $request)
    {
        return $this->store($request, Report::class, 'reports');
    }

    public function storeComplaint(Request $request)
    {
        return $this->store($request, Complaint::class, 'complaints');
    }

    private function store(Request $request, string $model, string $folder)
    {
        $data = $request->validate([
            'reporter_name' => 'required|string|max:150',
            'reporter_phone' => 'required|string|max:30',
            'reporter_email' => 'nullable|email|max:190',
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:20|max:10000',
            'category' => 'required|string|max:100',
            'department_id' => ['required', Rule::exists('departments', 'id')->where('is_active', true)],
            'location' => 'nullable|string|max:255',
            'attachments' => 'nullable|array|max:5',
            'attachments.*' => 'file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx|max:5120',
            'website' => 'nullable|max:0', // honeypot anti-spam field
        ], [
            'description.min' => 'Deskripsi minimal 20 karakter agar petugas memahami permasalahan.',
            'attachments.*.max' => 'Ukuran setiap lampiran maksimal 5 MB.',
        ]);

        $attachments = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $attachments[] = Attachments::store($file, $folder);
            }
        }

        $trackingCode = Str::upper(Str::random(12));
        $ticket = DB::transaction(function () use ($data, $attachments, $model, $trackingCode, $request) {
            $ticket = $model::create([
                'title' => $data['title'],
                'description' => $data['description'],
                'category' => $data['category'],
                'department_id' => $data['department_id'],
                'location' => $data['location'] ?? null,
                'priority' => 'medium',
                'status' => 'submitted',
                'user_id' => null,
                'reporter_name' => $data['reporter_name'],
                'reporter_phone' => $data['reporter_phone'],
                'reporter_email' => $data['reporter_email'] ?? null,
                'tracking_token_hash' => hash('sha256', $trackingCode),
                'attachments' => $attachments ?: null,
            ]);

            AuditLog::create([
                'auditable_id' => $ticket->id,
                'auditable_type' => $model,
                'user_id' => null,
                'event' => 'public_submitted',
                'new_values' => ['ticket_no' => $ticket->ticket_no, 'status' => 'submitted'],
                'ip_address' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 500),
            ]);

            return $ticket;
        });

        return redirect()->route('public.track')
            ->with('tracking_ticket', $ticket->ticket_no)
            ->with('tracking_code', $trackingCode)
            ->with('submission_success', true);
    }
}
