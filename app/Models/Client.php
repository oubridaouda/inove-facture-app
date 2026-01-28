<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
    ];

    /**
     * Get all documents for the client.
     */
    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    /**
     * Get the total revenue from this client.
     */
    public function getTotalRevenueAttribute(): float
    {
        return $this->documents()
            ->where('status', 'paid')
            ->sum('total');
    }

    /**
     * Get the number of paid documents.
     */
    public function getPaidDocumentsCountAttribute(): int
    {
        return $this->documents()
            ->where('status', 'paid')
            ->count();
    }

    /**
     * Get the number of pending documents.
     */
    public function getPendingDocumentsCountAttribute(): int
    {
        return $this->documents()
            ->where('status', 'sent')
            ->count();
    }
}
