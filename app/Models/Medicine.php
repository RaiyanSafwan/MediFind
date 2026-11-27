<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medicine extends Model
{
    protected $table = 'medicines';

    /*
    |--------------------------------------------------------------------------
    | Mass Assignable Attributes
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'generic_id',
        'manufacturer_id',
        'brand_name',
        'strength',
        'dosage_form',
    ];

    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function generic(): BelongsTo
    {
        return $this->belongsTo(
            MedicineGeneric::class,
            'generic_id'
        );
    }

    public function manufacturer(): BelongsTo
    {
        return $this->belongsTo(
            Manufacturer::class,
            'manufacturer_id'
        );
    }

    public function packs(): HasMany
    {
        return $this->hasMany(
            MedicinePack::class,
            'medicine_id'
        );
    }
}
