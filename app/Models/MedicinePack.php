<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MedicinePack extends Model
{
    protected $table = 'medicine_packs';

    /*
    |--------------------------------------------------------------------------
    | Mass Assignable Attributes
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'medicine_id',
        'pack_quantity',
        'unit_name',
        'pack_label',
    ];

    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'pack_quantity' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(
            Medicine::class,
            'medicine_id'
        );
    }

    public function inventories(): HasMany
    {
        return $this->hasMany(
            Inventory::class,
            'medicine_pack_id'
        );
    }

    public function pickupRequestItems(): HasMany
    {
        return $this->hasMany(
            PickupRequestItem::class,
            'medicine_pack_id'
        );
    }

    public function matchedAvailabilityRequests(): HasMany
    {
        return $this->hasMany(
            AvailabilityRequest::class,
            'matched_medicine_pack_id'
        );
    }
}
