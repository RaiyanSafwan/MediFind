<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MedicinePriceComparisonController extends Controller
{
    public function index(Request $request)
    {
        $packs = DB::table('medicine_packs as mp')
            ->join('medicines as m', 'm.id', '=', 'mp.medicine_id')
            ->join('medicine_generics as g', 'g.id', '=', 'm.generic_id')
            ->join('manufacturers as mf', 'mf.id', '=', 'm.manufacturer_id')
            ->where('m.is_active', true)
            ->where('mp.is_active', true)
            ->select(
                'mp.id as pack_id',
                'mp.medicine_id',
                'mp.pack_quantity',
                'mp.unit_name',
                'mp.pack_label',
                'm.brand_name',
                'm.strength',
                'm.dosage_form',
                'g.name as generic_name',
                'mf.name as manufacturer_name'
            )
            ->orderBy('m.brand_name')
            ->orderBy('m.strength')
            ->orderBy('mp.pack_quantity')
            ->get();

        $selectedPackId = $request->filled('medicine_pack_id')
            ? (int) $request->input('medicine_pack_id')
            : null;

        $sortBy = $request->input('sort', 'price_asc');
        if (!in_array($sortBy, ['price_asc', 'price_desc', 'stock_desc', 'updated_desc'], true)) {
            $sortBy = 'price_asc';
        }

        $selectedPack = null;
        $otherPacksSameMedicine = collect();
        $comparisons = collect();
        $summary = null;

        if ($selectedPackId) {
            $selectedPack = $packs->firstWhere('pack_id', $selectedPackId);

            if ($selectedPack) {
                $otherPacksSameMedicine = $packs
                    ->where('medicine_id', $selectedPack->medicine_id)
                    ->where('pack_id', '!=', $selectedPack->pack_id)
                    ->values();

                $query = DB::table('pharmacy_branches as pb')
                    ->leftJoin('pharmacies as p', 'p.id', '=', 'pb.pharmacy_id')
                    ->leftJoin('inventories as inv', function ($join) use ($selectedPackId) {
                        $join->on('inv.branch_id', '=', 'pb.id')
                            ->where('inv.medicine_pack_id', '=', $selectedPackId)
                            ->where('inv.is_listed', '=', true);
                    })
                    ->leftJoin('inventory_batches as ib', 'ib.inventory_id', '=', 'inv.id')
                    ->where('pb.listing_status', 'active')
                    ->where(function ($q) {
                        $q->where('p.status', 'approved')->orWhereNull('p.id');
                    })
                    ->groupBy(
                        'pb.id',
                        'pb.name',
                        'pb.address',
                        'pb.contact_phone',
                        'p.name',
                        'p.status',
                        'inv.id',
                        'inv.displayed_price',
                        'inv.last_stock_updated_at',
                        'inv.is_listed'
                    )
                    ->select(
                        'pb.id as branch_id',
                        'pb.name as branch_name',
                        'pb.address',
                        'pb.contact_phone',
                        'p.name as pharmacy_name',
                        'p.status as pharmacy_status',
                        'inv.id as inventory_id',
                        'inv.displayed_price',
                        'inv.last_stock_updated_at',
                        'inv.is_listed',
                        DB::raw('COALESCE(SUM(ib.quantity_on_hand), 0) as available_qty')
                    );

                $rows = $query->get()->map(function ($row) use ($selectedPack) {
                    $availableQty = (int) $row->available_qty;
                    $isAvailable = !is_null($row->inventory_id) && $availableQty > 0;
                    $price = !is_null($row->displayed_price) ? (float) $row->displayed_price : null;
                    $packSize = max(1, (int) $selectedPack->pack_quantity);
                    $unitPrice = (!is_null($price) && $packSize > 0) ? round($price / $packSize, 2) : null;

                    return [
                        'branch_id' => (int) $row->branch_id,
                        'pharmacy_name' => $row->pharmacy_name,
                        'branch_name' => $row->branch_name,
                        'address' => $row->address,
                        'contact_phone' => $row->contact_phone,
                        'is_available' => $isAvailable,
                        'available_qty' => $availableQty,
                        'pack_price' => $price,
                        'unit_price' => $unitPrice,
                        'last_stock_updated_at' => $row->last_stock_updated_at,
                    ];
                });

                $comparisons = $rows->sort(function ($a, $b) use ($sortBy) {
                    // Available branches first
                    if ($a['is_available'] !== $b['is_available']) {
                        return $b['is_available'] <=> $a['is_available'];
                    }

                    if ($sortBy === 'price_desc') {
                        return ($b['pack_price'] ?? -1) <=> ($a['pack_price'] ?? -1);
                    }
                    if ($sortBy === 'stock_desc') {
                        return $b['available_qty'] <=> $a['available_qty'];
                    }
                    if ($sortBy === 'updated_desc') {
                        return strcmp((string) ($b['last_stock_updated_at'] ?? ''), (string) ($a['last_stock_updated_at'] ?? ''));
                    }

                    // Default: lowest pack price first (nulls last)
                    $pa = $a['pack_price'] ?? PHP_FLOAT_MAX;
                    $pb = $b['pack_price'] ?? PHP_FLOAT_MAX;
                    return $pa <=> $pb;
                })->values();

                $availableRows = $comparisons->where('is_available', true)->whereNotNull('pack_price');
                $lowestPrice = $availableRows->min('pack_price');
                $highestPrice = $availableRows->max('pack_price');

                $summary = [
                    'total_branches' => $comparisons->count(),
                    'available_branches' => $availableRows->count(),
                    'lowest_price' => $lowestPrice,
                    'highest_price' => $highestPrice,
                ];
            }
        }

        return view('module2.price-comparison', [
            'packs' => $packs,
            'selectedPackId' => $selectedPackId,
            'selectedPack' => $selectedPack,
            'otherPacksSameMedicine' => $otherPacksSameMedicine,
            'comparisons' => $comparisons,
            'summary' => $summary,
            'sortBy' => $sortBy,
        ]);
    }
}