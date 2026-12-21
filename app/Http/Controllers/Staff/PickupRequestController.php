<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PickupRequestController extends Controller
{
    private function context(): \App\Services\StaffBranchContext
    {
        return app(\App\Services\StaffBranchContext::class);
    }

    private function findAssignedRequest(int $id)
    {
        $assignedBranchIds = $this->context()->assignedBranchIds(request()->user());

        $pickupRequest = DB::table('pickup_requests as pr')
            ->join('users as customer', 'customer.id', '=', 'pr.customer_id')
            ->join('pharmacy_branches as branch', 'branch.id', '=', 'pr.branch_id')
            ->where('pr.id', $id)
            ->whereIn('pr.branch_id', $assignedBranchIds)
            ->select(
                'pr.*',
                'customer.name as customer_name',
                'customer.email as customer_email',
                'customer.phone as customer_phone',
                'branch.name as branch_name',
                'branch.address as branch_address'
            )
            ->first();

        abort_unless($pickupRequest, 404);

        return $pickupRequest;
    }

    public function index(): View
    {
        // Requests for the branch the staff member has selected.
        $branchId = $this->context()->requireSelectedBranchId(request());

        $requests = DB::table('pickup_requests as pr')
            ->join('users as customer', 'customer.id', '=', 'pr.customer_id')
            ->join('pharmacy_branches as branch', 'branch.id', '=', 'pr.branch_id')
            ->where('pr.branch_id', $branchId)
            ->select(
                'pr.*',
                'customer.name as customer_name',
                'customer.email as customer_email',
                'branch.name as branch_name'
            )
            ->orderByRaw("
                CASE pr.status
                    WHEN 'pending' THEN 1
                    WHEN 'confirmed' THEN 2
                    WHEN 'ready' THEN 3
                    ELSE 4
                END
            ")
            ->orderByDesc('pr.created_at')
            ->paginate(15);

        $statusCounts = DB::table('pickup_requests')
            ->where('branch_id', $branchId)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('staff.pickup-requests.index', compact(
            'requests',
            'statusCounts'
        ));
    }

    public function show(int $id): View
    {
        $pickupRequest = $this->findAssignedRequest($id);

        $items = DB::table('pickup_request_items as pri')
            ->join(
                'medicine_search_items as msi',
                'msi.id',
                '=',
                'pri.medicine_search_item_id'
            )
            ->leftJoin(
                'medicine_packs as mp',
                'mp.id',
                '=',
                'pri.medicine_pack_id'
            )
            ->leftJoin('medicines as m', 'm.id', '=', 'mp.medicine_id')
            ->where('pri.pickup_request_id', $id)
            ->select(
                'pri.*',
                'msi.entered_medicine_name',
                'msi.entered_strength',
                'msi.entered_dosage_form',
                'msi.entered_pack_unit',
                'mp.pack_label',
                'mp.pack_quantity',
                'mp.unit_name',
                'm.brand_name'
            )
            ->get();

        return view('staff.pickup-requests.show', compact(
            'pickupRequest',
            'items'
        ));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'action' => 'required|in:confirmed,declined,ready,collected',
            'decline_reason' => 'nullable|string|max:2000',
        ]);

        DB::transaction(function () use ($id, $validated) {
            $pickup = DB::table('pickup_requests')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_unless($pickup, 404);

            abort_unless(
                $this->context()->isAssigned(request()->user(), (int) $pickup->branch_id),
                403,
                'You are not assigned to this pharmacy branch.'
            );

            $allowedTransitions = [
                'pending' => ['confirmed', 'declined'],
                'confirmed' => ['ready'],
                'ready' => ['collected'],
            ];

            $allowed = $allowedTransitions[$pickup->status] ?? [];

            if (!in_array($validated['action'], $allowed, true)) {
                throw ValidationException::withMessages([
                    'action' => 'This status transition is not allowed.',
                ]);
            }

            $now = now();

            $changes = [
                'status' => $validated['action'],
                'updated_at' => $now,
            ];

            if ($pickup->status === 'pending') {
                $changes['reviewed_by'] = auth()->id();
                $changes['reviewed_at'] = $now;
            }

            if ($validated['action'] === 'confirmed') {
                $changes['confirmed_at'] = $now;
                $changes['decline_reason'] = null;
            }

            if ($validated['action'] === 'declined') {
                $changes['confirmed_at'] = null;
                $changes['decline_reason'] =
                    $validated['decline_reason'] ?? null;
            }

            DB::table('pickup_requests')
                ->where('id', $id)
                ->update($changes);
        });

        return redirect()
            ->route('staff.pickup-requests.show', $id)
            ->with('success', 'Pickup request status updated successfully.');
    }
}