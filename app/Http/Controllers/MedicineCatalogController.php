<?php

namespace App\Http\Controllers;

use App\Services\MedicineCatalogSearchService;
use Illuminate\Http\Request;

class MedicineCatalogController extends Controller
{
    public function index(Request $request, MedicineCatalogSearchService $catalogService)
    {
        $query = (string) $request->input('q', '');
        $dosageForm = (string) $request->input('dosage_form', 'all');
        $selectedMedicineId = $request->filled('medicine_id')
            ? (int) $request->input('medicine_id')
            : null;
        $runRxNorm = $request->boolean('rxnorm', true) && trim($query) !== '';

        $allVariants = $catalogService->getAllVariants();
        $dosageForms = $allVariants
            ->pluck('dosage_form')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $searchResult = $catalogService->searchLocalCatalog($query, $dosageForm);

        $selectedMedicine = $selectedMedicineId
            ? $allVariants->firstWhere('medicine_id', $selectedMedicineId)
            : null;

        // Same generic medicines with distinct strengths/forms shown purely for variant clarity (no auto-substitution)
        $relatedVariantsSameGeneric = $selectedMedicine
            ? $allVariants
                ->where('generic_id', $selectedMedicine->generic_id)
                ->where('medicine_id', '!=', $selectedMedicine->medicine_id)
                ->values()
            : collect();

        $topLocalMatch = $searchResult['matches']->first()['medicine'] ?? null;

        if ($selectedMedicine) {
            $rxNormTerm = $selectedMedicine->generic_name;
            $rxNormContext = 'Generic terminology for ' . $selectedMedicine->brand_name . ' (' . $selectedMedicine->generic_name . ')';
        } elseif ($topLocalMatch && trim($query) !== '') {
            $rxNormTerm = $topLocalMatch->generic_name;
            $rxNormContext = 'Generic terminology for matched local medicine "' . $topLocalMatch->brand_name . '" (' . $topLocalMatch->generic_name . ')';
        } else {
            $rxNormTerm = trim($query);
            $rxNormContext = 'Supplementary lookup for "' . trim($query) . '"';
        }

        $rxNormResult = ($runRxNorm || $selectedMedicine)
            ? $catalogService->lookupRxNorm($rxNormTerm)
            : [
                'queried' => false,
                'status' => 'idle',
                'concepts' => [],
                'message' => null,
            ];

        return view('module3.catalog', [
            'query' => $query,
            'dosageForm' => $dosageForm,
            'dosageForms' => $dosageForms,
            'searchResult' => $searchResult,
            'selectedMedicine' => $selectedMedicine,
            'relatedVariantsSameGeneric' => $relatedVariantsSameGeneric,
            'rxNormResult' => $rxNormResult,
            'rxNormTerm' => $rxNormTerm,
            'rxNormContext' => $rxNormContext,
            'allVariants' => $allVariants,
        ]);
    }
}