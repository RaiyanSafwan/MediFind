<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PharmacyBranch extends Model
{
    protected $table = 'pharmacy_branches';

    /*
    |--------------------------------------------------------------------------
    | Mass Assignable Attributes
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'pharmacy_id',
        'name',
        'address',
    	'latitude',
    	'longitude',
        'contact_phone',
        'contact_email',
    ];

    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'location_verified_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function pharmacy(): BelongsTo
    {
        return $this->belongsTo(
            Pharmacy::class,
            'pharmacy_id'
        );
    }

    public function staffAssignments(): HasMany
    {
        return $this->hasMany(
            BranchStaff::class,
            'branch_id'
        );
    }

    public function openingHours(): HasMany
    {
        return $this->hasMany(
            BranchOpeningHour::class,
            'branch_id'
        );
    }

    public function inventories(): HasMany
    {
        return $this->hasMany(
            Inventory::class,
            'branch_id'
        );
    }

    public function pickupRequests(): HasMany
    {
        return $this->hasMany(
            PickupRequest::class,
            'branch_id'
        );
    }

    public function matchedAvailabilityRequests(): HasMany
    {
        return $this->hasMany(
            AvailabilityRequest::class,
            'matched_branch_id'
        );
    }
}
