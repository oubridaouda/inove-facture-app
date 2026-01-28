<?php

namespace App\Services;

use App\Models\Document;

class DocumentNumberGenerator
{
    /**
     * Generate a unique document number based on type and date.
     */
    public function generate(string $type, string $date): string
    {
        $year = date('Y', strtotime($date));
        $month = date('m', strtotime($date));

        // Compter les documents du meme type pour cette annee
        $count = Document::where('document_type', $type)
            ->whereYear('document_date', $year)
            ->count() + 1;

        $number = str_pad($count, 4, '0', STR_PAD_LEFT);

        return match($type) {
            'proforma' => "{$number}/{$year}/ITS",
            'definitive' => "{$number}/{$month}/{$year}/ITS",
            'bordereau' => "BL-{$number}/{$year}",
            'devis' => "DEV-{$number}/{$year}",
            default => "{$number}/{$year}",
        };
    }

    /**
     * Check if a document number already exists.
     */
    public function exists(string $number): bool
    {
        return Document::where('document_number', $number)->exists();
    }

    /**
     * Generate a unique number, retrying if it exists.
     */
    public function generateUnique(string $type, string $date): string
    {
        $maxAttempts = 10;
        $attempt = 0;

        do {
            $number = $this->generate($type, $date);

            if (!$this->exists($number)) {
                return $number;
            }

            // Ajouter un suffixe pour le rendre unique
            $number .= '-' . ($attempt + 1);
            $attempt++;

        } while ($attempt < $maxAttempts);

        // En dernier recours, ajouter un timestamp
        return $this->generate($type, $date) . '-' . time();
    }
}
