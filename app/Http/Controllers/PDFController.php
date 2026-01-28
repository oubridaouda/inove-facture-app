<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Services\DOCXGenerator;
use App\Services\PDFGenerator;
use Illuminate\Http\Request;

class PDFController extends Controller
{
    protected PDFGenerator $pdfGenerator;

    public function __construct(PDFGenerator $pdfGenerator)
    {
        $this->pdfGenerator = $pdfGenerator;
    }

    /**
     * Generate and download PDF.
     */
    public function download(Document $document)
    {
        $document->load(['client', 'company', 'items']);

        $pdf = $this->pdfGenerator->generate($document);

        $filename = $this->getFilename($document);

        return $pdf->download($filename);
    }

    /**
     * Generate and stream PDF (preview).
     */
    public function preview(Document $document)
    {
        $document->load(['client', 'company', 'items']);

        $pdf = $this->pdfGenerator->generate($document);

        return $pdf->stream($this->getFilename($document));
    }

    /**
     * Generate filename for document.
     */
    /**
     * Generate and download DOCX.
     */
    public function downloadDocx(Document $document)
    {
        $document->load(['client', 'company', 'items']);

        $generator = new DOCXGenerator();
        $tempFile = $generator->generate($document);
        $filename = $generator->getFilename($document);

        return response()->download($tempFile, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    protected function getFilename(Document $document): string
    {
        $prefix = match($document->document_type) {
            'proforma' => 'Proforma',
            'definitive' => 'Facture',
            'devis' => 'Devis',
            'bordereau' => 'BL',
            default => 'Document',
        };

        $number = str_replace('/', '-', $document->document_number);

        return "{$prefix}_{$number}.pdf";
    }
}
