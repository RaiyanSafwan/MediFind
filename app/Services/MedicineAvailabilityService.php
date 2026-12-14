<?php

namespace App\Services;

use App\Models\BranchOpeningHour;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Customer medicine availability search with filters for stock
 * freshness, opening hours and pharmacy confirmation status.
 *
 * Read only: it never changes medicine or stock records.
 */
class MedicineAvailabilityService
{
    public const SORTS = ['freshest', 'price', 'name'];
    public const CONFIRMATIONS = ['all', 'confirmed', 'unconfirmed'];
    public const OPENING = ['any', 'open_now'];
    public const MAX_RESULTS = 200;

    public function __construct(
        private StockFreshnessService $freshness,
        private OpeningHoursService $openingHours
    ) {
    }

    /**
     * Turn raw query-string values into safe filter values.
     * Unknown values fall back to the defaults instead of failing.
     */
    public function normalizeFilters(array $input): array
    {
        $options = $this->freshness->filterOptionsHours();

        $updatedWithin = $input['updated_within'] ?? 'any';
        if (!in_array((string) $updatedWithin, array_map('strval', $options), true)) {
            $updatedWithin = 'any';
        } else {
            $updatedWithin = (int) $updatedWithin;
        }

        $confirmation = $input['confirmation'] ?? 'all';
        if (!in_array($confirmation, self::CONFIRMATIONS, true)) {
            $confirmation = 'all';
        }

        $open = $input['open'] ?? 'any';
        if (!in_array($open, self::OPENING, true)) {
            $open = 'any';
        }

        $sort = $input['sort'] ?? 'freshest';
        if (!in_array($sort, self::SORTS, true)) {
            $sort = 'freshest';
        }

        $term = is_string($input['q'] ?? null) ? trim(mb_substr($input['q'], 0, 100)) : '';

        return [
            'q' => $term,
            'updated_within' => $updatedWithin,
            'confirmation' => $confirmation,
            'open' => $open,
            'sort' => $sort,
        ];
    }

    /**
     * Names of medicines that at least one eligible branch currently
     * has in stock, for search suggestions. Brand names and generic
     * names are returned separately, sorted alphabetically.
     *
     * @return array{brands: string[], generics: string[]}
     */
    public function inStockMedicineNames(?CarbonImmutable $now = null): array
    {
        $now = $now ?? CarbonImmutable::now(config('app.timezone', 'UTC'));
        $today = $now->setTimezone(config('medifind.timezone', 'Asia/Dhaka'))->toDateString();

        $rows = DB::table('inventories as inv')
            ->join('pharmacy_branches as pb', 'pb.id', '=', 'inv.branch_id')
            ->join('pharmacies as p', 'p.id', '=', 'pb.pharmacy_id')
            ->join('medicine_packs as mp', 'mp.id', '=', 'inv.medicine_pack_id')
            ->join('medicines as m', 'm.id', '=', 'mp.medicine_id')
            ->join('medicine_generics as g', 'g.id', '=', 'm.generic_id')
            ->where('inv.is_listed', true)
            ->where('pb.listing_status', 'active')
            ->where('p.status', 'approved')
            ->where('m.is_active', true)
            ->where('mp.is_active', true)
            ->whereExists(function ($query) use ($today) {
                $query->select(DB::raw(1))
                    ->from('inventory_batches')
                    ->whereColumn('inventory_batches.inventory_id', 'inv.id')
                    ->where('inventory_batches.quantity_on_hand', '>', 0)
                    ->where('inventory_batches.expiry_date', '>=', $today);
            })
            ->distinct()
            ->get(['m.brand_name', 'g.name as generic_name']);

        $brands = $rows->pluck('brand_name')->unique()
            ->sortBy(fn ($name) => mb_strtolower($name))->values()->all();

        $generics = $rows->pluck('generic_name')->unique()
            ->sortBy(fn ($name) => mb_strtolower($name))->values()->all();

        return ['brands' => $brands, 'generics' => $generics];
    }

    /**
     * In-stock listings at eligible branches that match the search.
     *
     * @return Collection<int, array>
     */
    public function search(array $filters, ?CarbonImmutable $now = null): Collection
    {
        if ($filters['q'] === '') {
            return collect();
        }

        $appTimezone = config('app.timezone', 'UTC');
        $now = $now ?? CarbonImmutable::now($appTimezone);
        $localNow = $now->setTimezone(config('medifind.timezone', 'Asia/Dhaka'));
        $today = $localNow->toDateString();

        $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $filters['q']) . '%';

        $onHand = DB::table('inventory_batches')
            ->selectRaw('COALESCE(SUM(quantity_on_hand), 0)')
            ->whereColumn('inventory_batches.inventory_id', 'inv.id')
            ->where('expiry_date', '>=', $today);

        $reserved = DB::table('pickup_reservations')
            ->selectRaw('COALESCE(SUM(reserved_quantity), 0)')
            ->whereColumn('pickup_reservations.inventory_id', 'inv.id')
            ->where('status', 'active');

        $query = DB::table('inventories as inv')
            ->join('pharmacy_branches as pb', 'pb.id', '=', 'inv.branch_id')
            ->join('pharmacies as p', 'p.id', '=', 'pb.pharmacy_id')
            ->join('medicine_packs as mp', 'mp.id', '=', 'inv.medicine_pack_id')
            ->join('medicines as m', 'm.id', '=', 'mp.medicine_id')
            ->join('medicine_generics as g', 'g.id', '=', 'm.generic_id')
            ->leftJoin('manufacturers as mf', 'mf.id', '=', 'm.manufacturer_id')
            ->where('inv.is_listed', true)
            ->where('pb.listing_status', 'active')
            ->where('p.status', 'approved')
            ->where('m.is_active', true)
            ->where('mp.is_active', true)
            ->where(function ($query) use ($like) {
                $query->where('m.brand_name', 'like', $like)
                    ->orWhere('g.name', 'like', $like);
            })
            ->select([
                'inv.id as inventory_id',
                'inv.displayed_price',
                'inv.last_stock_updated_at',
                'pb.id as branch_id',
                'pb.name as branch_name',
                'pb.address',
                'pb.contact_phone',
                'p.name as pharmacy_name',
                'mp.id as pack_id',
                'mp.pack_label',
                'mp.pack_quantity',
                'mp.unit_name',
                'm.brand_name',
                'm.strength',
                'm.dosage_form',
                'g.name as generic_name',
                'mf.name as manufacturer_name',
            ])
            ->selectSub($onHand, 'on_hand')
            ->selectSub($reserved, 'reserved');

        $confirmedCutoff = $now->subHours($this->freshness->confirmedWithinHours());

        // Pharmacy confirmation status: confirmed stock was updated within
        // the configured threshold; anything older (or never) is unconfirmed.
        if ($filters['confirmation'] === 'confirmed') {
            $query->where('inv.last_stock_updated_at', '>=', $confirmedCutoff->format('Y-m-d H:i:s'));
        } elseif ($filters['confirmation'] === 'unconfirmed') {
            $query->where(function ($query) use ($confirmedCutoff) {
                $query->whereNull('inv.last_stock_updated_at')
                    ->orWhere('inv.last_stock_updated_at', '<', $confirmedCutoff->format('Y-m-d H:i:s'));
            });
        }

        // Inventory freshness: updated within the chosen number of hours.
        if ($filters['updated_within'] !== 'any') {
            $query->where(
                'inv.last_stock_updated_at',
                '>=',
                $now->subHours((int) $filters['updated_within'])->format('Y-m-d H:i:s')
            );
        }

        $rows = $query->limit(1000)->get()
            ->map(function ($row) {
                $row->available_quantity = max(0, (int) $row->on_hand - (int) $row->reserved);
                return $row;
            })
            ->filter(fn ($row) => $row->available_quantity > 0);

        $hoursByBranch = BranchOpeningHour::query()
            ->whereIn('branch_id', $rows->pluck('branch_id')->unique()->values())
            ->get()
            ->groupBy('branch_id');

        $results = $rows->map(function ($row) use ($hoursByBranch, $localNow, $appTimezone) {
            $updatedAt = $row->last_stock_updated_at
                ? CarbonImmutable::parse($row->last_stock_updated_at, $appTimezone)
                : null;

            $hours = $hoursByBranch->get($row->branch_id, collect());

            return [
                'inventory_id' => (int) $row->inventory_id,
                'branch_id' => (int) $row->branch_id,
                'pharmacy_name' => $row->pharmacy_name,
                'branch_name' => $row->branch_name,
                'address' => $row->address,
                'contact_phone' => $row->contact_phone,
                'pack_id' => (int) $row->pack_id,
                'brand_name' => $row->brand_name,
                'generic_name' => $row->generic_name,
                'strength' => $row->strength,
                'dosage_form' => $row->dosage_form,
                'manufacturer_name' => $row->manufacturer_name,
                'pack_label' => $row->pack_label,
                'price' => $row->displayed_price !== null ? (float) $row->displayed_price : null,
                'available_quantity' => $row->available_quantity,
                'updated_at' => $updatedAt,
                'freshness' => $this->freshness->classify($updatedAt, $localNow),
                'opening_status' => $this->openingHours->status($hours, $localNow),
            ];
        });

        if ($filters['open'] === 'open_now') {
            $results = $results->filter(fn ($row) => $row['opening_status']['state'] === 'open');
        }

        $results = match ($filters['sort']) {
            'price' => $results->sortBy([
                fn ($a, $b) => ($a['price'] ?? PHP_FLOAT_MAX) <=> ($b['price'] ?? PHP_FLOAT_MAX),
                fn ($a, $b) => strcmp($a['pharmacy_name'], $b['pharmacy_name']),
            ]),
            'name' => $results->sortBy([
                fn ($a, $b) => strcmp(mb_strtolower($a['brand_name']), mb_strtolower($b['brand_name'])),
                fn ($a, $b) => strcmp($a['pharmacy_name'], $b['pharmacy_name']),
            ]),
            default => $results->sortBy([
                fn ($a, $b) => ($b['updated_at']?->getTimestamp() ?? 0) <=> ($a['updated_at']?->getTimestamp() ?? 0),
                fn ($a, $b) => strcmp($a['pharmacy_name'], $b['pharmacy_name']),
            ]),
        };

        return $results->take(self::MAX_RESULTS)->values();
    }
}
