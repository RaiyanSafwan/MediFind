<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MedicineSearch extends Model
{
    protected $fillable = [
        'customer_id',
        'status',
        'max_pharmacies',
        'submitted_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'max_pharmacies' => 'integer',
            'submitted_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(
            MedicineSearchItem::class,
            'medicine_search_id'
        );
    }

    public function pickupRequests(): HasMany
    {
        return $this->hasMany(
            PickupRequest::class,
            'medicine_search_id'
        );
    }
}
