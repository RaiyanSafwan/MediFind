<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PickupRequestItem extends Model
{
    protected $table = 'pickup_request_items';

    /*
    |--------------------------------------------------------------------------
    | Mass Assignable Attributes
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'pickup_request_id',
        'medicine_pack_id',
        'requested_quantity',
        'medicine_search_id',
        'medicine_search_item_id',
	'reported_unit_price',
    ];

    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'requested_quantity' => 'integer',
            'reported_unit_price' => 'decimal:2',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */
public function medicineSearchItem(): BelongsTo
{
    return $this->belongsTo(
        MedicineSearchItem::class,
        'medicine_search_item_id'
    );
}

    public function pickupRequest(): BelongsTo
    {
        return $this->belongsTo(
            PickupRequest::class,
            'pickup_request_id'
        );
    }

    public function medicinePack(): BelongsTo
    {
        return $this->belongsTo(
            MedicinePack::class,
            'medicine_pack_id'
        );
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(
            PickupReservation::class,
            'pickup_request_item_id'
        );
    }
}
