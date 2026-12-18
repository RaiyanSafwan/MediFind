<?php

namespace App\Services;

use App\Models\InventoryItem;
use App\Models\PickupRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Throwable;

class PickupUpdates
{
    public function change(
        int $id,
        string $event,
        ?User $staff
    ): void {
        abort_unless(
            in_array($event, [
                PickupRequest::READY,
                PickupRequest::DECLINED,
                'confirmed',
                'expired',
            ], true),
            422
        );

        abort_unless($staff || $event === 'expired', 403);

        $attempt = DB::transaction(function () use ($id, $event, $staff) {
            $scope = $staff
                ? PickupRequest::forReviewer($staff)
                : PickupRequest::query()
                    ->whereNotNull('inventory_item_id');

            $pickup = $scope->lockForUpdate()->findOrFail($id);

            $due = $pickup->status === PickupRequest::READY
                && $pickup->expires_at
                && now()->gte($pickup->expires_at);

            if ($event === 'expired' && !$due) {
                return null;
            }

            if ($event === 'confirmed' && $due) {
                $event = 'expired';
            }

            $review = in_array($event, [
                PickupRequest::READY,
                PickupRequest::DECLINED,
            ], true);

            $expectedStatus = $review
                ? PickupRequest::PENDING
                : PickupRequest::READY;

            if ($pickup->status !== $expectedStatus) {
                throw ValidationException::withMessages([
                    'decision' => 'This pickup has already changed.',
                ]);
            }

            if (
                $event === PickupRequest::READY
                || $event === 'confirmed'
            ) {
                $item = InventoryItem::query()
                    ->where('branch_id', $pickup->branch_id)
                    ->whereHas('branch', function ($branch) {
                        $branch->where('listing_status', 'active');
                    })
                    ->whereHas('pharmacy', function ($pharmacy) {
                        $pharmacy->where('status', 'approved');
                    })
                    ->lockForUpdate()
                    ->find($pickup->inventory_item_id);

                if (
                    !$item
                    || $item->removed_at
                    || $pickup->requested_quantity < 1
                    || $item->available_quantity
                        < $pickup->requested_quantity
                ) {
                    throw ValidationException::withMessages([
                        'decision' =>
                            'An active listing and sufficient stock are required.',
                    ]);
                }

                // Stock is deducted only at final confirmation.
                if ($event === 'confirmed') {
                    $item->available_quantity -=
                        $pickup->requested_quantity;

                    $item->revision++;
                    $item->save();

                    $pickup->confirmed_at = now();
                }
            }

            if ($review) {
                $pickup->reviewed_by = $staff->id;
                $pickup->reviewed_at = now();
            }

            if ($event === PickupRequest::READY) {
                $pickup->expires_at = now()->addHours(48);
            }

            $pickup->status = $event;
            $pickup->save();

            return DB::table('pickup_email_attempts')
                ->insertGetId([
                    'pickup_request_id' => $pickup->id,
                    'event' => $event,
                    'state' => $pickup->customer->pickup_email_consent
                        ? 'pending'
                        : 'skipped',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
        }, 3);

        if ($attempt) {
            $this->send($attempt);
        }
    }

    public function send(int $id): void
    {
        $rows = DB::table('pickup_email_attempts')
            ->where('id', $id);

        $claimed = (clone $rows)
            ->where('state', 'pending')
            ->update([
                'state' => 'sending',
                'updated_at' => now(),
            ]);

        if (!$claimed) {
            return;
        }

        $attempt = $rows->first();

        $pickup = PickupRequest::with('customer')
            ->findOrFail($attempt->pickup_request_id);

        $result = ['state' => 'skipped'];

        if ($pickup->customer->pickup_email_consent) {
            $key = config('services.resend.key');
            $from = config('services.resend.from');

            $result = [
                'state' => 'failed',
                'detail' => 'Email configuration missing.',
            ];

            if ($key && $from) {
                try {
                    $label = match ($attempt->event) {
                        PickupRequest::READY =>
                            'Ready for final stock confirmation',
                        'confirmed' => 'Confirmed',
                        'declined' => 'Declined',
                        'expired' => 'Expired',
                        default => ucfirst($attempt->event),
                    };

                    $response = Http::withToken($key)
                        ->acceptJson()
                        ->connectTimeout(3)
                        ->timeout(8)
                        ->withHeaders([
                            'Idempotency-Key' =>
                                'medifind-'
                                .substr(hash(
                                    'sha256',
                                    config('app.key')
                                ), 0, 16)
                                .'-'.$id
                                .'-'.$attempt->event,
                        ])
                        ->post('https://api.resend.com/emails', [
                            'from' => $from,
                            'to' => [$pickup->customer->email],
                            'subject' =>
                                'MediFind pickup #'.$pickup->id
                                .' - '.$label,
                            'text' =>
                                'Your pickup #'.$pickup->id
                                .' is now marked '.$label
                                .'. See My pickups for details.',
                        ]);

                    $result = [
                        'http_status' => $response->status(),
                        'state' => $response->clientError()
                            ? 'failed'
                            : 'unknown',
                    ];

                    if (
                        $response->successful()
                        && is_string($response->json('id'))
                        && $response->json('id') !== ''
                    ) {
                        $result['state'] = 'accepted';
                        $result['provider_id'] =
                            $response->json('id');
                    }
                } catch (Throwable $exception) {
                    $result = [
                        'state' => 'unknown',
                        'detail' => 'Email delivery could not be verified.',
                    ];
                }
            }
        }

        $rows->update($result + [
            'updated_at' => now(),
        ]);
    }
}