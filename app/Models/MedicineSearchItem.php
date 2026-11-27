<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MedicineSearchItem extends Model
{
    protected $fillable = [
        'medicine_search_id',
        'medicine_pack_id',
        'entered_medicine_name',
        'entered_strength',
        'entered_dosage_form',
        'entered_pack_unit',
        'requested_quantity',
    ];

    protected function casts(): array
    {
        return [
            'requested_quantity' => 'integer',
        ];
    }

    public function medicineSearch(): BelongsTo
    {
        return $this->belongsTo(
            MedicineSearch::class,
            'medicine_search_id'
        );
    }

    public function medicinePack(): BelongsTo
    {
        return $this->belongsTo(
            MedicinePack::class,
            'medicine_pack_id'
        );
    }

    public function pickupRequestItems(): HasMany
    {
        return $this->hasMany(
            PickupRequestItem::class,
            'medicine_search_item_id'
        );
    }
}
