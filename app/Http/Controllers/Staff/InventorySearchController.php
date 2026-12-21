<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class InventorySearchController extends Controller
{
    private function assignedBranchId(): int
    {
        // The branch currently selected by the signed-in MediFind staff member.
        return app(\App\Services\StaffBranchContext::class)
            ->requireSelectedBranchId(request());
    }

    private function stockSummary(int $inventoryId): array
    {
        $batches = DB::table('inventory_batches')
            ->where('inventory_id', $inventoryId)
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '>=', Carbon::today())
            ->where('quantity_on_hand', '>', 0)
            ->orderBy('expiry_date')
            ->get(['id', 'quantity_on_hand', 'expiry_date']);

        $usable = 0;
        $available = 0;
        $earliestExpiry = null;

        foreach ($batches as $batch) {
            $quantity = (int) $batch->quantity_on_hand;

            $reserved = DB::table('pickup_reservations')
                ->where('inventory_batch_id', $batch->id)
                ->where('status', 'active')
                ->sum('reserved_quantity');

            $batchAvailable = max(0, $quantity - (int) $reserved);

            $usable += $quantity;
            $available += $batchAvailable;

            if ($batchAvailable > 0 && $earliestExpiry === null) {
                $earliestExpiry = $batch->expiry_date;
            }
        }

        return [
            'usable_stock' => $usable,
            'available_stock' => $available,
            'earliest_expiry' => $earliestExpiry,
        ];
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $branchId = $this->assignedBranchId();

        $query = DB::table('inventories')
            ->join('medicine_packs', 'medicine_packs.id', '=', 'inventories.medicine_pack_id')
            ->join('medicines', 'medicines.id', '=', 'medicine_packs.medicine_id')
            ->where('inventories.branch_id', $branchId)
            ->where('inventories.is_listed', 1)
            ->where('medicine_packs.is_active', 1)
            ->where('medicines.is_active', 1)
            ->select(
                'inventories.id as inventory_id',
                'inventories.displayed_price',
                'medicines.brand_name',
                'medicines.strength',
                'medicines.dosage_form',
                'medicine_packs.pack_quantity',
                'medicine_packs.pack_label',
                'medicine_packs.unit_name'
            )
            ->orderBy('medicines.brand_name')
            ->orderBy('medicine_packs.pack_quantity');

        if ($search !== '') {
            $term = '%' . $search . '%';

            $query->where(function ($builder) use ($term) {
                $builder->where('medicines.brand_name', 'like', $term)
                    ->orWhere('medicines.strength', 'like', $term)
                    ->orWhere('medicines.dosage_form', 'like', $term)
                    ->orWhere('medicine_packs.pack_label', 'like', $term)
                    ->orWhere('medicine_packs.unit_name', 'like', $term);
            });
        }

        $inventory = $query->paginate(15)->withQueryString();

        $inventory->getCollection()->transform(function ($item) {
            $stock = $this->stockSummary((int) $item->inventory_id);

            $item->usable_stock = $stock['usable_stock'];
            $item->available_stock = $stock['available_stock'];
            $item->earliest_expiry = $stock['earliest_expiry'];

            return $item;
        });

        return view('staff.inventory-search.index', [
            'inventory' => $inventory,
            'search' => $search,
        ]);
    }
}