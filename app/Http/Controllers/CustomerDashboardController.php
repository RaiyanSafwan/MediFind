<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\AvailabilityRequest;
use App\Models\PickupRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CustomerDashboardController extends Controller
{
    /**
     * Temporary customer identity for local development.
     * Authentication will replace this later.
     */
    private function customerId(): int
    {
        // Use the signed-in customer's own account.
        if (auth()->check() && auth()->user()->role === 'customer') {
            return (int) auth()->id();
        }

        $email = 'demo.customer@medifind.test';

        $id = DB::table('users')
            ->where('email', $email)
            ->value('id');

        if (!$id) {
            $id = DB::table('users')->insertGetId([
                'name' => 'Demo Customer',
                'email' => $email,
                'password' => Hash::make(Str::random(64)),
                'role' => 'customer',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return (int) $id;
    }

    /**
     * Customer dashboard.
     */
    public function index()
    {
        $customerId = $this->customerId();

        $availabilityRequestCount = AvailabilityRequest::where(
            'customer_id',
            $customerId
        )->count();

        $pickupRequestCount = PickupRequest::where(
            'customer_id',
            $customerId
        )->count();

        $unreadNotificationCount = DB::table('notifications')
            ->where('user_id', $customerId)
            ->whereNull('read_at')
            ->count();

        return view('customer.dashboard', compact(
            'availabilityRequestCount',
            'pickupRequestCount',
            'unreadNotificationCount'
        ));
    }

    /**
     * Display availability request form.
     */
    public function createAvailabilityRequest()
    {
        $this->customerId();

        return view('customer.availability-requests.create');
    }

    /**
     * Submit a medicine availability request.
     */
    public function storeAvailabilityRequest(Request $request)
    {
        $validated = $request->validate([
            'medicine_name' => ['required', 'string', 'max:200'],
            'strength' => ['required', 'string', 'max:100'],
            'dosage_form' => ['required', 'string', 'max:100'],
            'pack_unit' => ['required', 'string', 'max:100'],
            'required_quantity' => ['required', 'integer', 'min:1', 'max:10000'],
            'preferred_contact_method' => [
                'required',
                Rule::in(['email', 'phone']),
            ],
            'contact_email' => [
                'nullable',
                'required_if:preferred_contact_method,email',
                'email',
                'max:255',
            ],
            'contact_phone' => [
                'nullable',
                'required_if:preferred_contact_method,phone',
                'string',
                'max:30',
            ],
            'notification_consent' => ['sometimes', 'boolean'],
        ]);

        $availabilityRequest = new AvailabilityRequest();

        $availabilityRequest->customer_id = $this->customerId();
        $availabilityRequest->medicine_name = $validated['medicine_name'];
        $availabilityRequest->strength = $validated['strength'];
        $availabilityRequest->dosage_form = $validated['dosage_form'];
        $availabilityRequest->pack_unit = $validated['pack_unit'];
        $availabilityRequest->required_quantity = $validated['required_quantity'];

        $availabilityRequest->preferred_contact_method =
            $validated['preferred_contact_method'];

        $availabilityRequest->contact_email =
            $validated['preferred_contact_method'] === 'email'
                ? ($validated['contact_email'] ?? null)
                : null;

        $availabilityRequest->contact_phone =
            $validated['preferred_contact_method'] === 'phone'
                ? ($validated['contact_phone'] ?? null)
                : null;

        $availabilityRequest->notification_consent =
            $request->boolean('notification_consent');

        $availabilityRequest->status = 'open';
        $availabilityRequest->save();
        // Notify active staff assigned to the demo branch.
        $staffUserIds = \Illuminate\Support\Facades\DB::table('branch_staff')
            ->where('branch_id', 3)
            ->where('is_active', 1)
            ->pluck('user_id');

        foreach ($staffUserIds as $staffUserId) {
            \Illuminate\Support\Facades\DB::table('notifications')->insert([
                'user_id' => $staffUserId,
                'type' => 'availability_request',
                'channel' => 'in_app',
                'subject' => 'New medicine availability request',
                'message' => 'A customer submitted a request for '
                    . $availabilityRequest->medicine_name
                    . ' (' . $availabilityRequest->strength . '). Please review the request.',
                'status' => 'pending',
                'related_type' => 'availability_request',
                'related_id' => $availabilityRequest->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        return redirect()
            ->route('customer.availability-requests.index')
            ->with(
                'success',
                'Your medicine availability request has been submitted successfully.'
            );
    }

    /**
     * Display only this customer's availability requests.
     */
    public function myAvailabilityRequests()
    {
        $availabilityRequests = AvailabilityRequest::where(
            'customer_id',
            $this->customerId()
        )
            ->latest()
            ->paginate(10);

        return view(
            'customer.availability-requests.index',
            compact('availabilityRequests')
        );
    }

    /**
     * Display only this customer's notifications.
     */
    public function notificationsIndex()
    {
        $customerId = $this->customerId();

        $notifications = DB::table('notifications')
            ->where('user_id', $customerId)
            ->latest()
            ->paginate(15);

        return view(
            'customer.notifications.index',
            compact('notifications')
        );
    }

    /**
     * Mark one of this customer's notifications as read.
     */
    public function markNotificationRead(int $id)
    {
        DB::table('notifications')
            ->where('id', $id)
            ->where('user_id', $this->customerId())
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('customer.notifications.index')
            ->with('success', 'Notification marked as read.');
    }
}
