<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pharmacy extends Model
{
    protected $table = 'pharmacies';

    protected $fillable = [
        'owner_id',
        'name',
        'registration_number',
        'contact_email',
        'contact_phone',
        'phone',
        'address',
        'city',
        'area',
        'trade_license_number',
        'trade_license_path',
        'drug_license_number',
        'drug_license_expiry',
        'drug_license_path',
        'pharmacist_name',
        'pharmacist_registration_number',
        'opening_time',
        'closing_time',
        'latitude',
        'longitude',
    ];

    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
            'drug_license_expiry' => 'date',
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'owner_id'
        );
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'approved_by'
        );
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'reviewed_by'
        );
    }

    public function branches(): HasMany
    {
        return $this->hasMany(
            PharmacyBranch::class,
            'pharmacy_id'
        );
    }

    public function registrationRequests(): HasMany
    {
        return $this->hasMany(
            PharmacyRegistrationRequest::class,
            'pharmacy_id'
        );
    }
}
