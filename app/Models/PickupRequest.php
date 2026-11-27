<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PickupRequest extends Model
{
    protected $table = 'pickup_requests';

    /*
    |--------------------------------------------------------------------------
    | Mass Assignable Attributes
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'customer_id',
        'branch_id',
        'customer_notes',
        'medicine_search_id',
    ];

    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
            'confirmed_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */


public function medicineSearch(): BelongsTo
{
    return $this->belongsTo(
        MedicineSearch::class,
        'medicine_search_id'
    );
}


    public function customer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'customer_id'
        );
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(
            PharmacyBranch::class,
            'branch_id'
        );
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'reviewed_by'
        );
    }

    public function items(): HasMany
    {
        return $this->hasMany(
            PickupRequestItem::class,
            'pickup_request_id'
        );
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(
            PickupReservation::class,
            'pickup_request_id'
        );
    }
}
