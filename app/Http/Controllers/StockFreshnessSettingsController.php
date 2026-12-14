<?php

namespace App\Http\Controllers;

use App\Services\StockFreshnessService;
use Illuminate\Http\Request;

/**
 * Module 3, Feature 9: administrators configure stock freshness thresholds.
 * Only system_settings rows change; medicine and stock records do not.
 */
class StockFreshnessSettingsController extends Controller
{
    public function edit(StockFreshnessService $freshness)
    {
        return view('directory.freshness-settings', [
            'confirmedHours' => $freshness->confirmedWithinHours(),
            'filterOptions' => implode(', ', $freshness->filterOptionsHours()),
            'minHours' => StockFreshnessService::MIN_HOURS,
            'maxHours' => StockFreshnessService::MAX_HOURS,
        ]);
    }

    public function update(Request $request, StockFreshnessService $freshness)
    {
        $min = StockFreshnessService::MIN_HOURS;
        $max = StockFreshnessService::MAX_HOURS;

        $validated = $request->validate([
            'confirmed_within_hours' => ['required', 'integer', "between:{$min},{$max}"],
            'filter_options' => ['required', 'string', 'max:100'],
        ]);

        $parts = array_map('trim', explode(',', $validated['filter_options']));
        $parts = array_values(array_filter($parts, fn ($part) => $part !== ''));
        $options = $freshness->cleanOptions($parts);

        if (count($options) !== count(array_unique($parts)) || count($options) === 0 || count($options) > 6) {
            return back()
                ->withErrors([
                    'filter_options' => "Enter 1 to 6 whole numbers of hours between {$min} and {$max}, separated by commas (for example 24, 72, 168).",
                ])
                ->withInput();
        }

        $freshness->save(
            (int) $validated['confirmed_within_hours'],
            $options,
            $request->user()?->id
        );

        return redirect()
            ->route('admin.stock-freshness.edit')
            ->with('status', 'Stock freshness settings saved. Medicine and stock records were not changed.');
    }
}
