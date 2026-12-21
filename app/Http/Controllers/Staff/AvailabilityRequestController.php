<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\AvailabilityRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class AvailabilityRequestController extends Controller
{
    private function assignedBranchId(): int
    {
        // The branch currently selected by the signed-in MediFind staff member.
        return app(\App\Services\StaffBranchContext::class)
            ->requireSelectedBranchId(request());
    }

    /**
     * Normalize and compare medicine strength.
     * Example: 500 and 500 mg are considered equivalent.
     */
    private function strengthsMatch($requested, $actual): bool
    {
        $requested = trim((string) $requested);
        $actual = trim((string) $actual);

        preg_match(
            '/^\s*([0-9]+(?:\.[0-9]+)?)\s*([a-zµμ]*)\s*$/i',
            $requested,
            $requestedParts
        );

        preg_match(
            '/^\s*([0-9]+(?:\.[0-9]+)?)\s*([a-zµμ]*)\s*$/i',
            $actual,
            $actualParts
        );

        if (empty($requestedParts) || empty($actualParts)) {
            return mb_strtolower($requested) === mb_strtolower($actual);
        }

        if ((float) $requestedParts[1] !== (float) $actualParts[1]) {
            return false;
        }

        $requestedUnit = mb_strtolower($requestedParts[2] ?? '');
        $actualUnit = mb_strtolower($actualParts[2] ?? '');

        // Accept an omitted unit when the numeric strength is identical.
        if ($requestedUnit === '' || $actualUnit === '') {
            return true;
        }

        return $requestedUnit === $actualUnit;
    }

    /**
     * Compare requested pack size with actual inventory pack size.
     */
    private function isExactPackMatch($request, $pack): bool
    {
        $requested = trim((string) $request->pack_unit);
        $actual = trim((string) ($pack->pack_label ?? ''));

        preg_match('/\d+/', $requested, $requestedNumber);
        preg_match('/\d+/', (string) $pack->pack_quantity, $actualNumber);

        if (!empty($requestedNumber[0]) && !empty($actualNumber[0])) {
            return (int) $requestedNumber[0] === (int) $actualNumber[0];
        }

        return mb_strtolower($requested) === mb_strtolower($actual);
    }

    /**
     * Calculate usable stock from non-expired batches.
     */
    private function stockSummary(int $inventoryId): array
    {
        $batches = DB::table('inventory_batches')
            ->where('inventory_id', $inventoryId)
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '>=', Carbon::today())
            ->where('quantity_on_hand', '>', 0)
            ->orderBy('expiry_date')
            ->get(['id', 'quantity_on_hand', 'expiry_date']);

        $available = 0;
        $earliestExpiry = null;

        foreach ($batches as $batch) {
            $reserved = DB::table('pickup_reservations')
                ->where('inventory_batch_id', $batch->id)
                ->where('status', 'active')
                ->sum('reserved_quantity');

            $usable = max(
                0,
                (int) $batch->quantity_on_hand - (int) $reserved
            );

            if ($usable > 0) {
                $available += $usable;

                if ($earliestExpiry === null) {
                    $earliestExpiry = $batch->expiry_date;
                }
            }
        }

        return [
            'available_packs' => $available,
            'earliest_expiry' => $earliestExpiry,
        ];
    }

    /**
     * Find matching medicines at the assigned branch.
     * Pack size is not a filtering condition.
     */
    private function matchingOptions($availabilityRequest, int $branchId)
    {
        $packs = DB::table('medicine_packs')
            ->join('medicines', 'medicines.id', '=', 'medicine_packs.medicine_id')
            ->join('inventories', 'inventories.medicine_pack_id', '=', 'medicine_packs.id')
            ->where('inventories.branch_id', $branchId)
            ->where('inventories.is_listed', 1)
            ->where('medicine_packs.is_active', 1)
            ->where('medicines.is_active', 1)
            ->whereRaw('LOWER(TRIM(medicines.brand_name)) = ?', [
                mb_strtolower(trim($availabilityRequest->medicine_name))
            ])
            ->whereRaw('LOWER(TRIM(medicines.dosage_form)) = ?', [
                mb_strtolower(trim($availabilityRequest->dosage_form))
            ])
            ->select(
                'medicines.strength as medicine_strength',
                'medicine_packs.id as pack_id',
                'medicine_packs.pack_quantity',
                'medicine_packs.pack_label',
                'medicine_packs.unit_name',
                'inventories.id as inventory_id'
            )
            ->get();

        // Strength comparison is performed in PHP to allow 500 = 500 mg.
        $packs = $packs->filter(function ($pack) use ($availabilityRequest) {
            return $this->strengthsMatch(
                $availabilityRequest->strength,
                $pack->medicine_strength
            );
        })->values();

        return $packs->map(function ($pack) use ($availabilityRequest) {
            $stock = $this->stockSummary((int) $pack->inventory_id);

            $pack->available_packs = $stock['available_packs'];
            $pack->earliest_expiry = $stock['earliest_expiry'];

            $pack->is_exact_pack_match = $this->isExactPackMatch(
                $availabilityRequest,
                $pack
            );

            return $pack;
        })->filter(function ($pack) {
            return $pack->available_packs > 0;
        })->values();
    }

    public function index()
    {
        $branchId = $this->assignedBranchId();

        $requests = AvailabilityRequest::where('status', 'open')
            ->orderBy('created_at', 'asc')
            ->paginate(15);

        foreach ($requests as $item) {
            $item->setAttribute(
                'matchingOptions',
                $this->matchingOptions($item, $branchId)
            );
        }

        return view('staff.availability-requests.index', [
            'requests' => $requests,
        ]);
    }

    public function match(Request $request, int $id)
    {
        $branchId = $this->assignedBranchId();

        $validated = $request->validate([
            'medicine_pack_id' => [
                'required',
                'integer',
                'exists:medicine_packs,id',
            ],
        ]);

        $availabilityRequest = AvailabilityRequest::where('id', $id)
            ->where('status', 'open')
            ->firstOrFail();

        // Revalidate branch, medicine identity and strength.
        // Pack size may differ from the customer's request.
        $inventory = DB::table('inventories')
            ->join('medicine_packs', 'medicine_packs.id', '=', 'inventories.medicine_pack_id')
            ->join('medicines', 'medicines.id', '=', 'medicine_packs.medicine_id')
            ->where('inventories.branch_id', $branchId)
            ->where('inventories.medicine_pack_id', $validated['medicine_pack_id'])
            ->where('inventories.is_listed', 1)
            ->where('medicine_packs.is_active', 1)
            ->where('medicines.is_active', 1)
            ->whereRaw('LOWER(TRIM(medicines.brand_name)) = ?', [
                mb_strtolower(trim($availabilityRequest->medicine_name))
            ])
            ->whereRaw('LOWER(TRIM(medicines.dosage_form)) = ?', [
                mb_strtolower(trim($availabilityRequest->dosage_form))
            ])
            ->select(
                'medicines.strength as medicine_strength',
                'inventories.id as inventory_id',
                'inventories.medicine_pack_id'
            )
            ->get()
            ->first(function ($candidate) use ($availabilityRequest) {
                return $this->strengthsMatch(
                    $availabilityRequest->strength,
                    $candidate->medicine_strength
                );
            });

        if (!$inventory) {
            return back()->withErrors([
                'medicine_pack_id' => 'This medicine does not match the requested name, strength and dosage form at your assigned branch.',
            ]);
        }

        $result = DB::transaction(function () use (
            $availabilityRequest,
            $inventory,
            $branchId
        ) {
            $lockedRequest = AvailabilityRequest::whereKey($availabilityRequest->id)
                ->where('status', 'open')
                ->lockForUpdate()
                ->first();

            if (!$lockedRequest) {
                return 'already_processed';
            }

            $batches = DB::table('inventory_batches')
                ->where('inventory_id', $inventory->inventory_id)
                ->whereNotNull('expiry_date')
                ->whereDate('expiry_date', '>=', Carbon::today())
                ->where('quantity_on_hand', '>', 0)
                ->lockForUpdate()
                ->get(['id', 'quantity_on_hand']);

            $available = 0;

            foreach ($batches as $batch) {
                $reserved = DB::table('pickup_reservations')
                    ->where('inventory_batch_id', $batch->id)
                    ->where('status', 'active')
                    ->sum('reserved_quantity');

                $available += max(
                    0,
                    (int) $batch->quantity_on_hand - (int) $reserved
                );
            }

            if ($available < $lockedRequest->required_quantity) {
                return 'insufficient_stock';
            }

            $lockedRequest->matched_medicine_pack_id = $inventory->medicine_pack_id;
            $lockedRequest->matched_branch_id = $branchId;
            $lockedRequest->matched_at = now();
            $lockedRequest->status = 'matched';
            $lockedRequest->save();

            if ($lockedRequest->notification_consent) {
                DB::table('notifications')->insert([
                    'user_id' => $lockedRequest->customer_id,
                    'type' => 'availability_update',
                    'channel' => 'email',
                    'subject' => 'Medicine availability update',
                    'message' => 'A participating pharmacy has reported a matching medicine for your request. The available pack size may differ from your requested pack size. Availability is not guaranteed and no stock has been reserved. Please submit a separate pickup request.',
                    'status' => 'pending',
                    'related_type' => 'availability_request',
                    'related_id' => $lockedRequest->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return 'matched';
        });

        if ($result === 'already_processed') {
            return back()->withErrors([
                'request' => 'This request has already been processed.',
            ]);
        }

        if ($result === 'insufficient_stock') {
            return back()->withErrors([
                'request' => 'Available non-expired stock is now below the requested quantity. No match was made.',
            ]);
        }

        return redirect()
            ->route('staff.availability-requests.index')
            ->with('success', 'Request matched successfully. No stock was reserved.');
    }
}
