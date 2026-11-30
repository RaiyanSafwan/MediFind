<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\InventoryBatch;
use Illuminate\Http\Request;

class InventoryAlertController extends Controller
{
    /**
     * Get inventories that have low stock.
     */
    public function lowStock(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => [
                'sometimes',
                'integer',
                'exists:pharmacy_branches,id',
            ],
        ]);

        $inventories = Inventory::query()
            ->with([
                'branch:id,name',
                'medicinePack.medicine:id,brand_name,strength,dosage_form',
            ])
            ->withSum([
                'batches as available_stock' => function ($query) {
                    $query->where('quantity_on_hand', '>', 0)
                        ->where(function ($expiryQuery) {
                            $expiryQuery->whereNull('expiry_date')
                                ->orWhereDate('expiry_date', '>=', today());
                        });
                },
            ], 'quantity_on_hand')
            ->when(
                $validated['branch_id'] ?? null,
                fn ($query, $branchId) => $query->where('branch_id', $branchId)
            )
            ->where('is_listed', true)
            ->get()
            ->filter(function ($inventory) {
                return (int) ($inventory->available_stock ?? 0)
                    <= $inventory->low_stock_threshold;
            })
            ->values()
            ->map(function ($inventory) {
                $medicine = $inventory->medicinePack?->medicine;
                $stock = (int) ($inventory->available_stock ?? 0);
                $threshold = $inventory->low_stock_threshold;

                return [
                    'inventory_id' => $inventory->id,
                    'branch_id' => $inventory->branch_id,
                    'branch_name' => $inventory->branch?->name,
                    'medicine_name' => $medicine?->brand_name,
                    'strength' => $medicine?->strength,
                    'dosage_form' => $medicine?->dosage_form,
                    'pack_label' => $inventory->medicinePack?->pack_label,
                    'available_stock' => $stock,
                    'low_stock_threshold' => $threshold,
                    'shortage' => max(0, $threshold - $stock),
                ];
            });

        return response()->json([
            'success' => true,
            'count' => $inventories->count(),
            'data' => $inventories,
        ]);
    }

    /**
     * Get batches that are approaching expiry.
     */
    public function nearExpiry(Request $request)
    {
        $validated = $request->validate([
            'days' => ['sometimes', 'integer', 'min:1', 'max:365'],
            'branch_id' => [
                'sometimes',
                'integer',
                'exists:pharmacy_branches,id',
            ],
        ]);

        $days = $validated['days'] ?? 30;

        $batches = InventoryBatch::query()
            ->with([
                'inventory.branch:id,name',
                'inventory.medicinePack.medicine:id,brand_name,strength,dosage_form',
            ])
            ->where('quantity_on_hand', '>', 0)
            ->whereBetween('expiry_date', [
                today()->toDateString(),
                today()->copy()->addDays((int) $days)->toDateString(),
            ])
            ->whereHas('inventory', function ($query) use ($validated) {
                $query->where('is_listed', true)
                    ->when(
                        $validated['branch_id'] ?? null,
                        fn ($branchQuery, $branchId) => $branchQuery->where(
                            'branch_id',
                            $branchId
                        )
                    );
            })
            ->orderBy('expiry_date')
            ->get()
            ->map(function ($batch) {
                $inventory = $batch->inventory;
                $medicine = $inventory?->medicinePack?->medicine;

                return [
                    'batch_id' => $batch->id,
                    'inventory_id' => $batch->inventory_id,
                    'branch_id' => $inventory?->branch_id,
                    'branch_name' => $inventory?->branch?->name,
                    'medicine_name' => $medicine?->brand_name,
                    'strength' => $medicine?->strength,
                    'dosage_form' => $medicine?->dosage_form,
                    'pack_label' => $inventory?->medicinePack?->pack_label,
                    'batch_number' => $batch->batch_number,
                    'quantity_on_hand' => $batch->quantity_on_hand,
                    'expiry_date' => $batch->expiry_date?->toDateString(),
                    'days_until_expiry' => (int) today()->diffInDays(
                        $batch->expiry_date,
                        false
                    ),
                ];
            });

        return response()->json([
            'success' => true,
            'days_window' => $days,
            'count' => $batches->count(),
            'data' => $batches,
        ]);
    }

    /**
     * Get all listed inventories and their current thresholds.
     */
    public function thresholds(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => [
                'sometimes',
                'integer',
                'exists:pharmacy_branches,id',
            ],
        ]);

        $inventories = Inventory::query()
            ->with([
                'branch:id,name',
                'medicinePack.medicine:id,brand_name,strength,dosage_form',
            ])
            ->where('is_listed', true)
            ->when(
                $validated['branch_id'] ?? null,
                fn ($query, $branchId) => $query->where('branch_id', $branchId)
            )
            ->orderBy('id')
            ->get()
            ->map(function ($inventory) {
                $medicine = $inventory->medicinePack?->medicine;

                return [
                    'inventory_id' => $inventory->id,
                    'branch_id' => $inventory->branch_id,
                    'branch_name' => $inventory->branch?->name,
                    'medicine_name' => $medicine?->brand_name,
                    'strength' => $medicine?->strength,
                    'dosage_form' => $medicine?->dosage_form,
                    'pack_label' => $inventory->medicinePack?->pack_label,
                    'low_stock_threshold' => $inventory->low_stock_threshold,
                ];
            });

        return response()->json([
            'success' => true,
            'count' => $inventories->count(),
            'data' => $inventories,
        ]);
    }

    /**
     * Update the low-stock threshold for an inventory.
     */
    public function updateThreshold(Request $request, int $inventoryId)
    {
        $validated = $request->validate([
            'low_stock_threshold' => [
                'required',
                'integer',
                'min:0',
                'max:4294967295',
            ],
        ]);

        $inventory = Inventory::query()
            ->where('is_listed', true)
            ->findOrFail($inventoryId);

        $inventory->low_stock_threshold =
            $validated['low_stock_threshold'];

        $inventory->save();

        return response()->json([
            'success' => true,
            'message' => 'Low-stock threshold updated successfully.',
            'data' => [
                'inventory_id' => $inventory->id,
                'low_stock_threshold' => $inventory->low_stock_threshold,
            ],
        ]);
    }
}