<?php

namespace App\Services;

use App\Models\LetterRequest;
use Barryvdh\DomPDF\Facade\Pdf;

class LetterPdfService
{
    /**
     * Render the draft A4 PDF with literal Srikandi placeholders intact.
     */
    public function makeDraftPdf(LetterRequest $letter): \Barryvdh\DomPDF\PDF
    {
        $view = match ($letter->letter_type) {
            'skck' => 'letters.pdf.skck',
            'nikah' => 'letters.pdf.nikah',
            'kk' => 'letters.pdf.kk',
            default => throw new \InvalidArgumentException('Jenis surat tidak dikenal.'),
        };

        $logoBase64 = null;
        $logoFile = public_path(config('giritontro.logo_path', 'images/logo-wonogiri.jpg'));
        if (is_file($logoFile)) {
            $mime = mime_content_type($logoFile) ?: 'image/jpeg';
            $logoBase64 = 'data:'.$mime.';base64,'.base64_encode((string) file_get_contents($logoFile));
        }

        return Pdf::loadView($view, [
            'letter' => $letter,
            'data' => $letter->form_data ?? [],
            'lampiran' => $letter->jumlah_lampiran ?: '-',
            'logoBase64' => $logoBase64,
        ])->setPaper('a4', 'portrait');
    }

    public function draftFilename(LetterRequest $letter): string
    {
        return 'draf-'.$letter->letter_type.'-'.$letter->ticket_no.'.pdf';
    }
}
