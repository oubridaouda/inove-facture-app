<?php

namespace App\Services;

use App\Models\Document;
use Barryvdh\DomPDF\Facade\Pdf;

class PDFGenerator
{
    /**
     * Generate PDF for a document.
     */
    public function generate(Document $document)
    {
        $template = $this->getTemplate($document->document_type);

        $pdf = Pdf::loadView($template, [
            'document' => $document,
            'company' => $document->company,
            'client' => $document->client,
            'items' => $document->items,
        ]);

        $pdf->setPaper('A4', 'portrait');

        return $pdf;
    }

    /**
     * Get the template name for a document type.
     */
    protected function getTemplate(string $type): string
    {
        return match($type) {
            'proforma' => 'pdf.proforma',
            'definitive' => 'pdf.definitive',
            'devis' => 'pdf.devis',
            'bordereau' => 'pdf.bordereau',
            default => 'pdf.proforma',
        };
    }

    /**
     * Save PDF to storage.
     */
    public function save(Document $document, string $path = null): string
    {
        $pdf = $this->generate($document);

        $filename = $this->getFilename($document);
        $path = $path ?? 'documents/' . $document->id . '/' . $filename;

        $fullPath = storage_path('app/public/' . $path);
        $directory = dirname($fullPath);

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $pdf->save($fullPath);

        return $path;
    }

    /**
     * Generate filename for document.
     */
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
        $date = $document->document_date->format('Y-m-d');

        return "{$prefix}_{$number}_{$date}.pdf";
    }
}
