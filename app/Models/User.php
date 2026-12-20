<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'pickup_email_consent' => 'boolean',
        ];
    }

    public function branchStaffAssignments(): HasMany
    {
        return $this->hasMany(
            BranchStaff::class,
            'user_id'
        );
    }

    public function pharmacy(): HasOne
    {
        return $this->hasOne(
            Pharmacy::class,
            'owner_id'
        );
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isOwner(): bool
    {
        return $this->role === 'pharmacy_owner';
    }

    public function pickupPharmacies(): Builder
    {
        $query = Pharmacy::query()
            ->where('status', 'approved');

        if (!$this->is_active) {
            return $query->whereRaw('1 = 0');
        }

        if ($this->isOwner()) {
            return $query->where('owner_id', $this->id);
        }

        if ($this->role === 'pharmacy_staff') {
            return $query->whereHas(
                'branches.staffAssignments',
                function (Builder $assignment) {
                    $assignment
                        ->where('user_id', $this->id)
                        ->where('is_active', true);
                }
            );
        }

        return $query->whereRaw('1 = 0');
    }
}
