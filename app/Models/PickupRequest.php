<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class PickupRequest extends Model
{
    protected $table = 'pickup_requests';

    public const PENDING = 'pending';
    public const DECLINED = 'declined';
    public const READY = 'ready_for_confirmation';

    protected $fillable = [
        'customer_id',
        'branch_id',
        'customer_notes',
        'medicine_search_id',
        'inventory_item_id',
        'requested_quantity',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function medicineSearch(): BelongsTo
    {
        return $this->belongsTo(MedicineSearch::class, 'medicine_search_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(PharmacyBranch::class, 'branch_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PickupRequestItem::class, 'pickup_request_id');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(PickupReservation::class, 'pickup_request_id');
    }

    public function inventoryItem(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class, 'inventory_item_id');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(PickupEmailAttempt::class)->orderBy('id');
    }

    public static function forReviewer(User $user): Builder
    {
        $query = static::query()
            ->whereNotNull('inventory_item_id');

        if (!$user->is_active) {
            return $query->whereRaw('1 = 0');
        }

        if ($user->isOwner()) {
            return $query->whereHas('branch.pharmacy', function (Builder $pharmacy) use ($user) {
                $pharmacy->where('owner_id', $user->id)
                    ->where('status', 'approved');
            });
        }

        if ($user->role === 'pharmacy_staff') {
            return $query->whereHas('branch', function (Builder $branch) use ($user) {
                $branch->whereHas('pharmacy', function (Builder $pharmacy) {
                    $pharmacy->where('status', 'approved');
                })->whereHas('staffAssignments', function (Builder $assignment) use ($user) {
                    $assignment->where('user_id', $user->id)
                        ->where('is_active', true);
                });
            });
        }

        return $query->whereRaw('1 = 0');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::PENDING => 'Pending review',
            self::DECLINED => 'Declined',
            self::READY => 'Ready for final stock confirmation',
            default => Str::headline($this->status),
        };
    }
}
