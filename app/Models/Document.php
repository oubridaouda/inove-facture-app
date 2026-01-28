<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_type',
        'document_number',
        'document_date',
        'client_id',
        'company_id',
        'subtotal',
        'tax',
        'total',
        'notes',
        'columns',
        'status',
        'related_document_id',
        'created_by',
    ];

    protected $casts = [
        'document_date' => 'date',
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
        'columns' => 'array',
    ];

    public static function getDefaultColumns(string $type): array
    {
        return match($type) {
            'proforma', 'devis' => [
                ['title' => 'N°', 'field' => 'number', 'width' => '8%', 'align' => 'center'],
                ['title' => 'Désignation', 'field' => 'description', 'width' => '42%', 'align' => 'left'],
                ['title' => 'Quantité', 'field' => 'quantity', 'width' => '15%', 'align' => 'center'],
                ['title' => 'Prix Unitaire', 'field' => 'unit_price', 'width' => '17%', 'align' => 'right'],
                ['title' => 'Prix Total', 'field' => 'total', 'width' => '18%', 'align' => 'right'],
            ],
            'definitive' => [
                ['title' => 'N°', 'field' => 'number', 'width' => '8%', 'align' => 'center'],
                ['title' => 'Désignation', 'field' => 'description', 'width' => '37%', 'align' => 'left'],
                ['title' => 'Nombre de mois', 'field' => 'quantity', 'width' => '15%', 'align' => 'center'],
                ['title' => 'Coût mensuel', 'field' => 'unit_price', 'width' => '20%', 'align' => 'right'],
                ['title' => 'Montant Total', 'field' => 'total', 'width' => '20%', 'align' => 'right'],
            ],
            'bordereau' => [
                ['title' => 'N°', 'field' => 'number', 'width' => '15%', 'align' => 'center'],
                ['title' => 'Désignation', 'field' => 'description', 'width' => '60%', 'align' => 'left'],
                ['title' => 'Quantité', 'field' => 'quantity', 'width' => '25%', 'align' => 'center'],
            ],
            default => [
                ['title' => 'N°', 'field' => 'number', 'width' => '8%', 'align' => 'center'],
                ['title' => 'Désignation', 'field' => 'description', 'width' => '42%', 'align' => 'left'],
                ['title' => 'Quantité', 'field' => 'quantity', 'width' => '15%', 'align' => 'center'],
                ['title' => 'Prix Unitaire', 'field' => 'unit_price', 'width' => '17%', 'align' => 'right'],
                ['title' => 'Prix Total', 'field' => 'total', 'width' => '18%', 'align' => 'right'],
            ],
        };
    }

    public function getColumnsConfigAttribute(): array
    {
        return $this->columns ?? self::getDefaultColumns($this->document_type);
    }

    /**
     * Get the client that owns the document.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the company that owns the document.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the user who created the document.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the document items.
     */
    public function items(): HasMany
    {
        return $this->hasMany(DocumentItem::class);
    }

    /**
     * Get the related document (proforma -> definitive).
     */
    public function relatedDocument(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'related_document_id');
    }

    /**
     * Get documents that reference this one.
     */
    public function derivedDocuments(): HasMany
    {
        return $this->hasMany(Document::class, 'related_document_id');
    }

    /**
     * Get formatted date.
     */
    public function getDocumentDateFormattedAttribute(): string
    {
        return $this->document_date?->format('d/m/Y') ?? '';
    }

    /**
     * Get formatted total.
     */
    public function getFormattedTotalAttribute(): string
    {
        return number_format($this->total, 0, ',', ' ') . ' FCFA';
    }

    /**
     * Alias for subtotal (total HT).
     */
    public function getTotalHtAttribute(): float
    {
        return (float) $this->subtotal;
    }

    /**
     * Alias for tax (total TVA).
     */
    public function getTotalTaxAttribute(): float
    {
        return (float) $this->tax;
    }

    /**
     * Alias for total (total TTC).
     */
    public function getTotalTtcAttribute(): float
    {
        return (float) $this->total;
    }

    /**
     * Get due date attribute.
     */
    public function getDueDateAttribute()
    {
        return $this->attributes['due_date'] ?? null;
    }

    /**
     * Get document type label.
     */
    public function getTypeLabelAttribute(): string
    {
        return match($this->document_type) {
            'proforma' => 'Facture Proforma',
            'definitive' => 'Facture Definitive',
            'devis' => 'Devis',
            'bordereau' => 'Bordereau de Livraison',
            default => $this->document_type,
        };
    }

    /**
     * Get status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'draft' => 'Brouillon',
            'sent' => 'Envoye',
            'paid' => 'Paye',
            'cancelled' => 'Annule',
            default => $this->status,
        };
    }

    /**
     * Get status color.
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'draft' => 'gray',
            'sent' => 'blue',
            'paid' => 'green',
            'cancelled' => 'red',
            default => 'gray',
        };
    }

    /**
     * Convert number to words in French.
     */
    public function getTotalInWordsAttribute(): string
    {
        $number = intval($this->total);
        return $this->numberToWords($number);
    }

    /**
     * Convert number to French words.
     */
    private function numberToWords(int $number): string
    {
        $units = ['', 'un', 'deux', 'trois', 'quatre', 'cinq', 'six', 'sept', 'huit', 'neuf', 'dix', 'onze', 'douze', 'treize', 'quatorze', 'quinze', 'seize', 'dix-sept', 'dix-huit', 'dix-neuf'];
        $tens = ['', '', 'vingt', 'trente', 'quarante', 'cinquante', 'soixante', 'soixante', 'quatre-vingt', 'quatre-vingt'];

        if ($number < 20) {
            return $units[$number];
        }

        if ($number < 100) {
            $ten = intval($number / 10);
            $unit = $number % 10;

            if ($ten == 7 || $ten == 9) {
                return $tens[$ten] . '-' . $units[10 + $unit];
            }

            if ($unit == 0) {
                return $tens[$ten] . ($ten == 8 ? 's' : '');
            }

            if ($unit == 1 && $ten != 8) {
                return $tens[$ten] . '-et-un';
            }

            return $tens[$ten] . '-' . $units[$unit];
        }

        if ($number < 1000) {
            $hundred = intval($number / 100);
            $rest = $number % 100;

            $result = $hundred == 1 ? 'cent' : $units[$hundred] . ' cent';
            if ($rest == 0 && $hundred > 1) {
                $result .= 's';
            } elseif ($rest > 0) {
                $result .= ' ' . $this->numberToWords($rest);
            }

            return $result;
        }

        if ($number < 1000000) {
            $thousand = intval($number / 1000);
            $rest = $number % 1000;

            $result = $thousand == 1 ? 'mille' : $this->numberToWords($thousand) . ' mille';
            if ($rest > 0) {
                $result .= ' ' . $this->numberToWords($rest);
            }

            return $result;
        }

        if ($number < 1000000000) {
            $million = intval($number / 1000000);
            $rest = $number % 1000000;

            $result = $this->numberToWords($million) . ' million' . ($million > 1 ? 's' : '');
            if ($rest > 0) {
                $result .= ' ' . $this->numberToWords($rest);
            }

            return $result;
        }

        return (string) $number;
    }

    /**
     * Calculate totals from items.
     */
    public function calculateTotals(): void
    {
        $this->subtotal = $this->items()->sum('total');
        $this->total = $this->subtotal + $this->tax;
        $this->save();
    }

    /**
     * Scope for filtering by type.
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('document_type', $type);
    }

    /**
     * Scope for filtering by status.
     */
    public function scopeOfStatus($query, string $status)
    {
        return $query->where('status', $status);
    }
}
