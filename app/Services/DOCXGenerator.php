<?php

namespace App\Services;

use App\Models\Document;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\Style\Font;

class DOCXGenerator
{
    public function generate(Document $document): string
    {
        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Times New Roman');
        $phpWord->setDefaultFontSize(12);

        $company = $document->company;
        $client = $document->client;
        $items = $document->items;
        $cols = $document->columns_config;

        $section = $phpWord->addSection([
            'marginTop' => 600,
            'marginBottom' => 1000,
            'marginLeft' => 800,
            'marginRight' => 800,
        ]);

        // === HEADER ===
        $headerTable = $section->addTable([
            'borderSize' => 12,
            'borderColor' => '000000',
        ]);
        $headerTable->addRow();

        // Logo cell
        $logoCell = $headerTable->addCell(2000, [
            'valign' => 'center',
            'borderLeftSize' => 24,
            'borderLeftColor' => 'FFD700',
        ]);
        $logoPath = $company->logo ? public_path('storage/' . $company->logo) : null;
        if ($logoPath && file_exists($logoPath)) {
            $logoCell->addImage($logoPath, ['width' => 80, 'height' => 80]);
        } else {
            $logoCell->addText('ITS', ['bold' => true, 'size' => 24, 'color' => '4CAF50'], ['alignment' => Jc::CENTER]);
        }

        // Company info cell
        $companyCell = $headerTable->addCell(8000, ['valign' => 'center']);
        $companyCell->addText('Inove Tech Service', ['bold' => true, 'size' => 28], ['alignment' => Jc::CENTER]);
        $companyCell->addText(
            'E-Mail: ' . $company->email . ' / Contact: ' . $company->phone1 . ($company->phone2 ? ' / ' . $company->phone2 : ''),
            ['size' => 10, 'italic' => true],
            ['alignment' => Jc::CENTER]
        );

        // Black line
        $section->addText('', [], ['borderBottomSize' => 18, 'borderBottomColor' => '000000', 'spaceAfter' => 400]);

        // === DATE ===
        $section->addText(
            'OUAGADOUGOU LE ' . strtoupper($document->document_date->translatedFormat('d/m/Y')),
            ['bold' => true, 'italic' => true, 'size' => 12],
            ['alignment' => Jc::END, 'spaceAfter' => 200]
        );

        // === TITRE ===
        $title = match($document->document_type) {
            'proforma' => 'FACTURE PROFORMA N°' . $document->document_number,
            'definitive' => 'FACTURE DEFINITIVE N°' . $document->document_number,
            'devis' => 'DEVIS N°' . $document->document_number,
            'bordereau' => 'BORDEREAU DE LIVRAISON',
            default => $document->document_number,
        };
        $section->addText($title, ['bold' => true, 'size' => 14], ['alignment' => Jc::CENTER, 'spaceAfter' => 200]);

        // === OBJET ===
        if ($document->notes && $document->document_type !== 'bordereau') {
            $section->addText('Objet : ' . $document->notes, ['bold' => true, 'size' => 12], ['spaceAfter' => 100]);
        }

        // === CLIENT ===
        $section->addText('Doit : ' . $client->name, ['bold' => true, 'size' => 12], ['spaceAfter' => 200]);

        // === TABLEAU ===
        $colCount = count($cols);
        $tableWidth = 10000;

        // Calculate widths
        $colWidths = [];
        foreach ($cols as $col) {
            $pct = intval(str_replace('%', '', $col['width'] ?? '20'));
            $colWidths[] = intval($tableWidth * $pct / 100);
        }

        $tableCellStyle = [
            'borderSize' => 12,
            'borderColor' => '000000',
            'valign' => 'center',
        ];

        $table = $section->addTable([
            'borderSize' => 12,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ]);

        // Header row
        $table->addRow();
        foreach ($cols as $i => $col) {
            $cell = $table->addCell($colWidths[$i], array_merge($tableCellStyle, ['bgColor' => 'F5F5F5']));
            $align = match($col['align'] ?? 'center') {
                'left' => Jc::START,
                'right' => Jc::END,
                default => Jc::CENTER,
            };
            $cell->addText($col['title'], ['bold' => true, 'size' => 11], ['alignment' => $align]);
        }

        // Data rows
        foreach ($items as $index => $item) {
            $table->addRow();
            foreach ($cols as $i => $col) {
                $cell = $table->addCell($colWidths[$i], $tableCellStyle);
                $value = match($col['field']) {
                    'number' => str_pad($index + 1, 2, '0', STR_PAD_LEFT),
                    'description' => $item->description,
                    'quantity' => number_format($item->quantity, 0, ',', ' '),
                    'unit_price' => number_format($item->unit_price, 0, ',', ' '),
                    'total' => number_format($item->total, 0, ',', ' '),
                    default => '',
                };
                $align = match($col['align'] ?? 'left') {
                    'center' => Jc::CENTER,
                    'right' => Jc::END,
                    default => Jc::START,
                };
                $bold = $col['field'] === 'number';
                $cell->addText($value, ['size' => 11, 'bold' => $bold], ['alignment' => $align]);
            }
        }

        // Total row (if has total column)
        $hasTotalCol = collect($cols)->contains('field', 'total');
        if ($hasTotalCol) {
            $table->addRow();
            $mergeSpan = $colCount - 1;
            $mergedWidth = 0;
            for ($i = 0; $i < $mergeSpan; $i++) {
                $mergedWidth += $colWidths[$i];
            }
            $totalLabelCell = $table->addCell($mergedWidth, array_merge($tableCellStyle, ['bgColor' => 'F9F9F9', 'gridSpan' => $mergeSpan]));
            $totalLabelCell->addText('TOTAL', ['bold' => true, 'size' => 11], ['alignment' => Jc::END]);

            $totalValueCell = $table->addCell($colWidths[$colCount - 1], array_merge($tableCellStyle, ['bgColor' => 'F9F9F9']));
            $totalValueCell->addText(
                number_format($document->total, 0, ',', ' ') . ' Fcfa',
                ['bold' => true, 'size' => 11],
                ['alignment' => Jc::END]
            );
        }

        // === MONTANT EN LETTRES ===
        if ($document->document_type !== 'bordereau') {
            $label = match($document->document_type) {
                'proforma' => 'Arrêté la présente facture proforma',
                'definitive' => 'Arrêté la présente facture définitive',
                'devis' => 'Arrêté le présent devis',
                default => 'Arrêté le présent document',
            };
            $section->addText('');
            $section->addText(
                $label . ' à la somme de : ' . $document->total_in_words . ' (' . number_format($document->total, 0, ',', ' ') . ') F CFA.',
                ['bold' => true, 'size' => 12],
                ['alignment' => Jc::BOTH, 'spaceAfter' => 400]
            );
        }

        // === SIGNATURE ===
        if ($document->document_type === 'bordereau') {
            $sigTable = $section->addTable();
            $sigTable->addRow();
            $sigTable->addCell(5000)->addText('Reception', ['underline' => 'single', 'size' => 12], ['alignment' => Jc::START]);
            $sigTable->addCell(5000)->addText('Fournisseur', ['underline' => 'single', 'size' => 12], ['alignment' => Jc::END]);
        } else {
            $section->addTextBreak(3);
            $section->addText('Le responsable de développement', ['size' => 12], ['alignment' => Jc::END]);
            $section->addTextBreak(3);
            $section->addText($company->manager_name ?? 'OUBRI DAOUDA', ['bold' => true, 'size' => 13], ['alignment' => Jc::END]);
        }

        // === FOOTER ===
        $footer = $section->addFooter();
        $footer->addText(
            'N°RCCM: ' . $company->rccm . '      IFU: ' . $company->ifu,
            ['bold' => true, 'size' => 10],
            ['alignment' => Jc::CENTER]
        );

        // Save to temp file
        $tempFile = tempnam(sys_get_temp_dir(), 'docx_');
        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($tempFile);

        return $tempFile;
    }

    public function getFilename(Document $document): string
    {
        $prefix = match($document->document_type) {
            'proforma' => 'Proforma',
            'definitive' => 'Facture',
            'devis' => 'Devis',
            'bordereau' => 'BL',
            default => 'Document',
        };
        $number = str_replace('/', '-', $document->document_number);
        return "{$prefix}_{$number}.docx";
    }
}
