<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Api\InventoryAlertController;
use App\Http\Controllers\Controller;
use App\Services\StaffBranchContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Inventory alert data for the signed-in MediFind staff member.
 *
 * Reuses the existing alert logic, but always limits it to the branch the
 * staff member has selected, and only lets them change thresholds of
 * inventory at branches assigned to them. Alerts never change stock.
 */
class InventoryAlertDataController extends Controller
{
    public function __construct(
        private StaffBranchContext $context,
        private InventoryAlertController $alerts
    ) {
    }

    private function scoped(Request $request): Request
    {
        $request->merge([
            'branch_id' => $this->context->requireSelectedBranchId($request),
        ]);

        return $request;
    }

    public function lowStock(Request $request)
    {
        return $this->alerts->lowStock($this->scoped($request));
    }

    public function nearExpiry(Request $request)
    {
        return $this->alerts->nearExpiry($this->scoped($request));
    }

    public function thresholds(Request $request)
    {
        return $this->alerts->thresholds($this->scoped($request));
    }

    public function updateThreshold(Request $request, int $inventoryId)
    {
        $branchId = DB::table('inventories')
            ->where('id', $inventoryId)
            ->value('branch_id');

        abort_unless(
            $branchId && $this->context->isAssigned($request->user(), (int) $branchId),
            403,
            'You are not assigned to the branch of this inventory item.'
        );

        return $this->alerts->updateThreshold($request, $inventoryId);
    }
}
