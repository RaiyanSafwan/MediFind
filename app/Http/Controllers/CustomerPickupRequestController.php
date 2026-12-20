<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CustomerPickupRequestController extends Controller
{
    /**
     * Keep the same temporary customer identity as CustomerDashboardController.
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
     * Show the pickup request form for a search and pharmacy branch.
     */
    public function create(Request $request)
    {
        $validated = $request->validate([
            'search_id' => ['required', 'integer', 'min:1'],
            'branch_id' => ['required', 'integer', 'min:1'],
        ]);

        $customerId = $this->customerId();

        $search = DB::table('medicine_searches')
            ->where('id', $validated['search_id'])
            ->where('customer_id', $customerId)
            ->first();

        abort_unless($search, 404, 'Medicine search not found.');

        abort_unless(
            in_array($search->status, ['results_ready', 'pickup_requested'], true),
            403,
            'This medicine search is not available for pickup requests.'
        );

        $branch = DB::table('pharmacy_branches as pb')
            ->join('pharmacies as p', 'p.id', '=', 'pb.pharmacy_id')
            ->where('pb.id', $validated['branch_id'])
            ->where('pb.listing_status', 'active')
            ->where('p.status', 'approved')
            ->select(
                'pb.id',
                'pb.name as branch_name',
                'pb.address',
                'pb.contact_phone',
                'p.name as pharmacy_name'
            )
            ->first();

        abort_unless($branch, 404, 'This pharmacy branch is not available.');

        $searchItems = DB::table('medicine_search_items')
            ->where('medicine_search_id', $search->id)
            ->whereNotNull('medicine_pack_id')
            ->orderBy('id')
            ->get();

        abort_unless(
            $searchItems->isNotEmpty(),
            404,
            'No requestable medicines were found in this search.'
        );

        $existingRequest = DB::table('pickup_requests')
            ->where('medicine_search_id', $search->id)
            ->where('branch_id', $branch->id)
            ->exists();

        return view('customer.pickup-requests.create', compact(
            'search',
            'branch',
            'searchItems',
            'existingRequest'
        ));
    }

    /**
     * Store a new pending pickup request.
     *
     * This operation does not reserve or deduct inventory.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'search_id' => ['required', 'integer', 'min:1'],
            'branch_id' => ['required', 'integer', 'min:1'],
            'selected_item_ids' => ['required', 'array', 'min:1'],
            'selected_item_ids.*' => ['required', 'integer', 'distinct'],
            'quantities' => ['required', 'array'],
            'quantities.*' => ['required', 'integer', 'min:1', 'max:10000'],
            'customer_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $customerId = $this->customerId();

        $search = DB::table('medicine_searches')
            ->where('id', $validated['search_id'])
            ->where('customer_id', $customerId)
            ->first();

        if (
            !$search ||
            !in_array($search->status, ['results_ready', 'pickup_requested'], true)
        ) {
            throw ValidationException::withMessages([
                'search_id' => 'This medicine search is not available.',
            ]);
        }

        $branch = DB::table('pharmacy_branches as pb')
            ->join('pharmacies as p', 'p.id', '=', 'pb.pharmacy_id')
            ->where('pb.id', $validated['branch_id'])
            ->where('pb.listing_status', 'active')
            ->where('p.status', 'approved')
            ->select('pb.id')
            ->first();

        if (!$branch) {
            throw ValidationException::withMessages([
                'branch_id' => 'The selected pharmacy is not available.',
            ]);
        }

        $itemIds = collect($validated['selected_item_ids'])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $searchItems = DB::table('medicine_search_items')
            ->where('medicine_search_id', $search->id)
            ->whereIn('id', $itemIds)
            ->whereNotNull('medicine_pack_id')
            ->get();

        if ($searchItems->count() !== $itemIds->count()) {
            throw ValidationException::withMessages([
                'selected_item_ids' => 'One or more selected medicines are invalid.',
            ]);
        }

        foreach ($itemIds as $itemId) {
            if (!isset($validated['quantities'][$itemId])) {
                throw ValidationException::withMessages([
                    'quantities' => 'Enter a quantity for every selected medicine.',
                ]);
            }
        }

        $alreadyExists = DB::table('pickup_requests')
            ->where('medicine_search_id', $search->id)
            ->where('branch_id', $branch->id)
            ->exists();

        if ($alreadyExists) {
            throw ValidationException::withMessages([
                'branch_id' => 'A pickup request already exists for this pharmacy and search.',
            ]);
        }

        try {
            DB::transaction(function () use (
                $validated,
                $customerId,
                $searchItems,
                $itemIds
            ) {
                $now = now();

                $requestId = DB::table('pickup_requests')->insertGetId([
                    'medicine_search_id' => $validated['search_id'],
                    'customer_id' => $customerId,
                    'branch_id' => $validated['branch_id'],
                    'status' => 'pending',
                    'reviewed_by' => null,
                    'reviewed_at' => null,
                    'confirmed_at' => null,
                    'decline_reason' => null,
                    'customer_notes' => $validated['customer_notes'] ?? null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                foreach ($itemIds as $itemId) {
                    $item = $searchItems->firstWhere('id', $itemId);

                    DB::table('pickup_request_items')->insert([
                        'pickup_request_id' => $requestId,
                        'medicine_search_id' => $validated['search_id'],
                        'medicine_search_item_id' => $item->id,
                        'medicine_pack_id' => $item->medicine_pack_id,
                        'requested_quantity' => $validated['quantities'][$itemId],
                        'reported_unit_price' => null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }

                DB::table('medicine_searches')
                    ->where('id', $validated['search_id'])
                    ->update([
                        'status' => 'pickup_requested',
                        'updated_at' => $now,
                    ]);
            });
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() === '23000') {
                throw ValidationException::withMessages([
                    'branch_id' => 'A pickup request already exists or the selected data is no longer valid.',
                ]);
            }

            throw $e;
        }

        return redirect()
            ->route('customer.pickup-requests.index')
            ->with(
                'success',
                'Your pickup request has been submitted and is pending pharmacy review. No stock has been reserved.'
            );
    }

    /**
     * Show the customer's pickup request history.
     */
    public function index()
    {
        $customerId = $this->customerId();

        $requests = DB::table('pickup_requests as pr')
            ->join('pharmacy_branches as pb', 'pb.id', '=', 'pr.branch_id')
            ->join('pharmacies as p', 'p.id', '=', 'pb.pharmacy_id')
            ->where('pr.customer_id', $customerId)
            ->select(
                'pr.*',
                'pb.name as branch_name',
                'pb.address',
                'p.name as pharmacy_name'
            )
            ->orderByDesc('pr.created_at')
            ->get();

        $items = DB::table('pickup_request_items as pri')
            ->join(
                'medicine_search_items as msi',
                'msi.id',
                '=',
                'pri.medicine_search_item_id'
            )
            ->whereIn('pri.pickup_request_id', $requests->pluck('id'))
            ->select(
                'pri.*',
                'msi.entered_medicine_name',
                'msi.entered_strength',
                'msi.entered_dosage_form',
                'msi.entered_pack_unit'
            )
            ->get()
            ->groupBy('pickup_request_id');

        return view('customer.pickup-requests.index', compact(
            'requests',
            'items'
        ));
    }
}
