<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationAttempt extends Model
{
    protected $table = 'notification_attempts';

    /*
    |--------------------------------------------------------------------------
    | Mass Assignable Attributes
    |--------------------------------------------------------------------------
    |
    | Delivery attempts should be recorded through
    | controlled and authorized operations.
    |
    */

    protected $fillable = [];

    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'attempt_number' => 'integer',
            'http_status_code' => 'integer',
            'attempted_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function notification(): BelongsTo
    {
        return $this->belongsTo(
            Notification::class,
            'notification_id'
        );
    }
}
