<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('pickups:maintain', function () {
    $service = app(\App\Services\PickupUpdates::class);

    \App\Models\PickupRequest::where('status', 'ready_for_confirmation')
        ->where('expires_at', '<=', now())
        ->chunkById(100, function ($rows) use ($service) {
            foreach ($rows as $row) {
                $service->change($row->id, 'expired', null);
            }
        });

    \App\Models\PickupEmailAttempt::where('state', 'pending')
        ->chunkById(100, function ($rows) use ($service) {
            foreach ($rows as $row) {
                $service->send($row->id);
            }
        });

    \App\Models\PickupEmailAttempt::where('state', 'sending')
        ->where('updated_at', '<', now()->subMinutes(5))
        ->update(['state' => 'unknown']);
});

\Illuminate\Support\Facades\Schedule::command('pickups:maintain')
    ->everyMinute()
    ->withoutOverlapping(10);
