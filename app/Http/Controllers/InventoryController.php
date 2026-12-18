<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\PharmacyBranch;
use App\Models\PickupRequest;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    private function branches(Request $request): Builder
    {
        $user = $request->user();

        abort_unless($user && $user->is_active, 403);

        $query = PharmacyBranch::query()
            ->where('listing_status', 'active')
            ->whereHas('pharmacy', function (Builder $pharmacy) {
                $pharmacy->where('status', 'approved');
            });

        if ($user->isOwner()) {
            $query->whereHas('pharmacy', function (Builder $pharmacy) use ($user) {
                $pharmacy->where('owner_id', $user->id);
            });
        } elseif ($user->role === 'pharmacy_staff') {
            $query->whereHas('staffAssignments', function (Builder $assignment) use ($user) {
                $assignment->where('user_id', $user->id)
                    ->where('is_active', true);
            });
        } else {
            abort(403);
        }

        abort_unless((clone $query)->exists(), 403);

        return $query;
    }

    private function items(Request $request)
    {
        return InventoryItem::whereIn(
            'branch_id',
            $this->branches($request)->select('id')
        )->whereNull('removed_at');
    }

    private function fields(Request $request)
    {
        return $request->validate([
            'medicine_name' => 'required|string|max:255',
            'pack_unit' => 'required|string|max:60',
            'displayed_price' => 'required|numeric|decimal:0,2|min:0|max:99999999.99',
            'available_quantity' => 'required|integer|min:0|max:2147483647',
        ]);
    }

    public function index(Request $request)
    {
        return view('inventory.index', [
            'branches' => $this->branches($request)
                ->with('pharmacy')
                ->get(),

            'items' => $this->items($request)
                ->with(['pharmacy', 'branch'])
                ->orderBy('medicine_name')
                ->orderBy('id')
                ->paginate(25),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'branch_id' => 'required|integer',
        ]);

        $branch = $this->branches($request)
            ->findOrFail($request->integer('branch_id'));

        InventoryItem::forceCreate(
            $this->fields($request) + [
                'branch_id' => $branch->id,
                'pharmacy_id' => $branch->pharmacy_id,
            ]
        );

        return to_route('inventory.index')
            ->with('success', 'Listing added.');
    }

    public function edit(Request $request, int $id)
    {
        return view('inventory.edit', [
            'item' => $this->items($request)->findOrFail($id),
        ]);
    }

    public function save(Request $request, int $id)
    {
        $query = $this->items($request)->whereKey($id);

        (clone $query)->firstOrFail();

        $request->validate([
            'revision' => 'required|integer|min:0',
        ]);

        $data = $request->isMethod('delete')
            ? ['removed_at' => now()]
            : $this->fields($request);

        $updated = $query
            ->where('revision', $request->integer('revision'))
            ->update($data + [
                'revision' => DB::raw('revision + 1'),
            ]);

        if (!$updated) {
            return to_route('inventory.index')->withErrors([
                'revision' => 'The listing changed. Review its latest values.',
            ]);
        }

        return to_route('inventory.index')
            ->with('success', 'Inventory updated.');
    }

    private function customerCatalog(): Builder
    {
        return InventoryItem::whereNull('removed_at')
            ->whereHas('pharmacy', function (Builder $pharmacy) {
                $pharmacy->where('status', 'approved');
            })
            ->whereHas('branch', function (Builder $branch) {
                $branch->where('listing_status', 'active');
            });
    }

    public function catalog(Request $request)
    {
        abort_unless(
            $request->user()?->role === 'customer'
            && $request->user()->is_active,
            403
        );

        return view('inventory.catalog', [
            'items' => $this->customerCatalog()
                ->with(['pharmacy', 'branch'])
                ->orderBy('medicine_name')
                ->paginate(25),
        ]);
    }

    public function submit(Request $request, int $id)
    {
        abort_unless(
            $request->user()?->role === 'customer'
            && $request->user()->is_active,
            403
        );

        $request->validate([
            'quantity' => 'required|integer|min:1|max:2147483647',
        ]);

        DB::transaction(function () use ($request, $id) {
            $item = $this->customerCatalog()
                ->lockForUpdate()
                ->findOrFail($id);

            PickupRequest::forceCreate([
                'medicine_search_id' => null,
                'branch_id' => $item->branch_id,
                'inventory_item_id' => $item->id,
                'customer_id' => $request->user()->id,
                'requested_quantity' => $request->integer('quantity'),
                'status' => 'pending',
            ]);
        });

        return to_route('pickups.mine')
            ->with('success', 'Pickup request submitted.');
    }
}
