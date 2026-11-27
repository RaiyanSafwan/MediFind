<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventoryBatch extends Model
{
    protected $table = 'inventory_batches';

    /*
    |--------------------------------------------------------------------------
    | Mass Assignable Attributes
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'inventory_id',
        'batch_number',
    ];

    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'quantity_on_hand' => 'integer',
            'expiry_date' => 'date',
            'received_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(
            Inventory::class,
            'inventory_id'
        );
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(
            StockMovement::class,
            'inventory_batch_id'
        );
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(
            PickupReservation::class,
            'inventory_batch_id'
        );
    }
}
