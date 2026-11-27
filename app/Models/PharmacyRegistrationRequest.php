<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PharmacyRegistrationRequest extends Model
{
    protected $table = 'pharmacy_registration_requests';

    /*
    |--------------------------------------------------------------------------
    | Mass Assignable Attributes
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'applicant_id',
        'pharmacy_name',
        'registration_number',
        'contact_email',
        'contact_phone',
        'address',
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
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'applicant_id'
        );
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'reviewed_by'
        );
    }

    public function pharmacy(): BelongsTo
    {
        return $this->belongsTo(
            Pharmacy::class,
            'pharmacy_id'
        );
    }
}
