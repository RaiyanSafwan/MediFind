<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AvailabilityRequest extends Model
{
    protected $table = 'availability_requests';

    /*
    |--------------------------------------------------------------------------
    | Mass Assignable Attributes
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'customer_id',
        'medicine_name',
        'strength',
        'dosage_form',
        'pack_unit',
        'required_quantity',
        'preferred_contact_method',
        'contact_email',
        'contact_phone',
    ];

    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'required_quantity' => 'integer',
            'notification_consent' => 'boolean',
            'matched_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function customer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'customer_id'
        );
    }

    public function matchedMedicinePack(): BelongsTo
    {
        return $this->belongsTo(
            MedicinePack::class,
            'matched_medicine_pack_id'
        );
    }

    public function matchedBranch(): BelongsTo
    {
        return $this->belongsTo(
            PharmacyBranch::class,
            'matched_branch_id'
        );
    }
}
