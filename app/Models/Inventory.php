<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inventory extends Model
{
    protected $table = 'inventories';

    /*
    |--------------------------------------------------------------------------
    | Mass Assignable Attributes
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'branch_id',
        'medicine_pack_id',
        'displayed_price',
        'low_stock_threshold',
    ];

    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'displayed_price' => 'decimal:2',
            'low_stock_threshold' => 'integer',
            'last_stock_updated_at' => 'datetime',
            'is_listed' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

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

    public function batches(): HasMany
    {
        return $this->hasMany(
            InventoryBatch::class,
            'inventory_id'
        );
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(
            PickupReservation::class,
            'inventory_id'
        );
    }
}
