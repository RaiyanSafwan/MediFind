<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PickupReservation extends Model
{
    protected $table = 'pickup_reservations';

    /*
    |--------------------------------------------------------------------------
    | Mass Assignable Attributes
    |--------------------------------------------------------------------------
    |
    | Reservation creation and lifecycle changes must be
    | controlled through authorized, transactional operations.
    |
    */

    protected $fillable = [];

    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'reserved_quantity' => 'integer',
            'reserved_at' => 'datetime',
            'released_at' => 'datetime',
            'fulfilled_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function pickupRequestItem(): BelongsTo
    {
        return $this->belongsTo(
            PickupRequestItem::class,
            'pickup_request_item_id'
        );
    }

    public function pickupRequest(): BelongsTo
    {
        return $this->belongsTo(
            PickupRequest::class,
            'pickup_request_id'
        );
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(
            PharmacyBranch::class,
            'branch_id'
        );
    }

    public function medicinePack(): BelongsTo
    {
        return $this->belongsTo(
            MedicinePack::class,
            'medicine_pack_id'
        );
    }

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(
            Inventory::class,
            'inventory_id'
        );
    }

    public function inventoryBatch(): BelongsTo
    {
        return $this->belongsTo(
            InventoryBatch::class,
            'inventory_batch_id'
        );
    }
}
