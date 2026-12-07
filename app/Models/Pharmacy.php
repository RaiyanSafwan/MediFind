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
    ];

    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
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