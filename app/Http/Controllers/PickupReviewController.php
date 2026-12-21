<?php

namespace App\Http\Controllers;

use App\Models\PickupRequest;
use App\Services\PickupUpdates;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PickupReviewController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user && $user->role === 'pharmacy_staff' && !$user->pickupPharmacies()->exists()) {
            return redirect()
                ->route('staff.dashboard')
                ->with('status', 'You are not assigned to an approved pharmacy branch yet, so there are no orders to review. Ask a MediFind admin to assign you.');
        }

        abort_unless(
            $user && $user->pickupPharmacies()->exists(),
            403
        );

        $pickups = PickupRequest::forReviewer($user)
            ->with([
                'inventoryItem.pharmacy',
                'inventoryItem.branch',
                'customer',
                'attempts',
            ])
            ->orderByRaw(
                'case when status = ? then 0 else 1 end',
                [PickupRequest::PENDING]
            )
            ->orderByDesc('id')
            ->simplePaginate(20);

        return view('pickups.staff', compact('pickups'));
    }

    public function review(Request $request, int $id)
    {
        $user = $request->user();

        abort_unless(
            $user && $user->pickupPharmacies()->exists(),
            403
        );

        PickupRequest::forReviewer($user)
            ->findOrFail($id);

        $data = $request->validate([
            'decision' => [
                'required',
                Rule::in([
                    PickupRequest::DECLINED,
                    PickupRequest::READY,
                ]),
            ],
        ]);

        app(PickupUpdates::class)->change(
            $id,
            $data['decision'],
            $user
        );

        return to_route('pickups.staff')
            ->with('success', 'Pickup request reviewed.');
    }

    public function confirm(Request $request, int $id)
    {
        $user = $request->user();

        abort_unless(
            $user && $user->pickupPharmacies()->exists(),
            403
        );

        PickupRequest::forReviewer($user)
            ->findOrFail($id);

        app(PickupUpdates::class)->change(
            $id,
            'confirmed',
            $user
        );

        return to_route('pickups.staff')
            ->with('success', 'Pickup updated.');
    }

    public function consent(Request $request)
    {
        $user = $request->user();

        abort_unless(
            $user
            && $user->is_active
            && $user->role === 'customer',
            403
        );

        $request->validate([
            'consent' => 'required|boolean',
        ]);

        $user->pickup_email_consent =
            $request->boolean('consent');

        $user->save();

        return to_route('pickups.mine')
            ->with('success', 'Email preference saved.');
    }

    public function mine(Request $request)
    {
        $user = $request->user();

        abort_unless(
            $user
            && $user->is_active
            && $user->role === 'customer',
            403
        );

        $pickups = PickupRequest::query()
            ->where('customer_id', $user->id)
            ->whereNotNull('inventory_item_id')
            ->with([
                'inventoryItem.pharmacy',
                'inventoryItem.branch',
                'attempts',
            ])
            ->orderByDesc('id')
            ->simplePaginate(20);

        return view('pickups.mine', compact('pickups'));
    }
}