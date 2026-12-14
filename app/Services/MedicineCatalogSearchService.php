<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Throwable;

class MedicineCatalogSearchService
{
    /**
     * Fetch all active local medicine variants with distinct strength, dosage form,
     * generic name, manufacturer, and available pack units.
     */
    public function getAllVariants(): Collection
    {
        $medicines = DB::table('medicines as m')
            ->join('medicine_generics as g', 'g.id', '=', 'm.generic_id')
            ->join('manufacturers as mf', 'mf.id', '=', 'm.manufacturer_id')
            ->where('m.is_active', true)
            ->select(
                'm.id as medicine_id',
                'm.brand_name',
                'm.strength',
                'm.dosage_form',
                'g.id as generic_id',
                'g.name as generic_name',
                'mf.id as manufacturer_id',
                'mf.name as manufacturer_name'
            )
            ->orderBy('m.brand_name')
            ->orderBy('m.strength')
            ->orderBy('m.dosage_form')
            ->get();

        $packsByMedicine = DB::table('medicine_packs')
            ->where('is_active', true)
            ->orderBy('pack_quantity')
            ->get()
            ->groupBy('medicine_id');

        return $medicines->map(function ($med) use ($packsByMedicine) {
            $med->packs = ($packsByMedicine->get($med->medicine_id) ?? collect())->values();
            return $med;
        });
    }

    /**
     * Intelligent typo-tolerant search across local brand & generic names.
     * Distinguishes exact/prefix matches from fuzzy/typo suggestions without auto-substituting.
     */
    public function searchLocalCatalog(string $rawQuery, ?string $dosageFormFilter = null): array
    {
        $query = trim($rawQuery);
        $variants = $this->getAllVariants();

        if ($dosageFormFilter && $dosageFormFilter !== 'all') {
            $variants = $variants->filter(
                fn ($v) => strcasecmp((string) $v->dosage_form, $dosageFormFilter) === 0
            )->values();
        }

        if ($query === '') {
            return [
                'query' => '',
                'has_typo_fallback' => false,
                'matches' => $variants->map(fn ($v) => [
                    'medicine' => $v,
                    'match_type' => 'Catalog Listing',
                    'score' => 0,
                ])->values(),
            ];
        }

        $qLower = mb_strtolower($query);
        $qTokens = array_values(array_filter(preg_split('/\s+/', $qLower)));

        $scored = [];

        foreach ($variants as $variant) {
            $brand = mb_strtolower((string) $variant->brand_name);
            $generic = mb_strtolower((string) $variant->generic_name);
            $strength = mb_strtolower((string) $variant->strength);
            $form = mb_strtolower((string) $variant->dosage_form);
            $manufacturer = mb_strtolower((string) $variant->manufacturer_name);
            $fullSignature = "{$brand} {$generic} {$strength} {$form} {$manufacturer}";

            $score = null;
            $matchType = null;

            if ($brand === $qLower || $generic === $qLower) {
                $score = 1;
                $matchType = $brand === $qLower ? 'Exact Brand Match' : 'Exact Generic Match';
            } elseif (str_starts_with($brand, $qLower)) {
                $score = 2;
                $matchType = 'Brand Prefix Match';
            } elseif (str_starts_with($generic, $qLower)) {
                $score = 3;
                $matchType = 'Generic Prefix Match';
            } elseif (str_contains($brand, $qLower) || str_contains($generic, $qLower)) {
                $score = 4;
                $matchType = str_contains($brand, $qLower) ? 'Brand Substring Match' : 'Generic Substring Match';
            } elseif (count($qTokens) > 1 && collect($qTokens)->every(fn ($t) => str_contains($fullSignature, $t))) {
                $score = 5;
                $matchType = 'Multi-Attribute Match';
            } else {
                // Typo tolerance check on brand and generic names
                $brandDist = $this->bestWordDistance($qLower, $brand);
                $genericDist = $this->bestWordDistance($qLower, $generic);
                $minDist = min($brandDist, $genericDist);
                $maxAllowedDist = mb_strlen($qLower) <= 4 ? 1 : (int) floor(mb_strlen($qLower) / 3) + 1;

                if ($minDist <= $maxAllowedDist) {
                    $score = 10 + $minDist;
                    $matchType = $brandDist <= $genericDist
                        ? 'Did you mean (Brand Suggestion)'
                        : 'Did you mean (Generic Suggestion)';
                }
            }

            if (!is_null($score)) {
                $scored[] = [
                    'medicine' => $variant,
                    'match_type' => $matchType,
                    'score' => $score,
                ];
            }
        }

        usort($scored, function ($a, $b) {
            if ($a['score'] !== $b['score']) {
                return $a['score'] <=> $b['score'];
            }
            $brandCmp = strcmp((string) $a['medicine']->brand_name, (string) $b['medicine']->brand_name);
            if ($brandCmp !== 0) {
                return $brandCmp;
            }
            return strcmp((string) $a['medicine']->strength, (string) $b['medicine']->strength);
        });

        $results = collect($scored);
        $hasTypoFallback = $results->isNotEmpty() && $results->every(fn ($item) => $item['score'] >= 10);

        return [
            'query' => $query,
            'has_typo_fallback' => $hasTypoFallback,
            'matches' => $results->values(),
        ];
    }

    /**
     * External RxNorm API lookup for supplementary medicine-name terminology.
     * Displays results only when actual drug concepts are available in RxNorm,
     * parsed into user-friendly columns without exposing technical TTY codes.
     */
    public function lookupRxNorm(string $term): array
    {
        $cleanTerm = trim($term);
        if ($cleanTerm === '') {
            return [
                'queried' => false,
                'status' => 'idle',
                'concepts' => [],
                'message' => null,
            ];
        }

        try {
            $response = Http::timeout(6)
                ->acceptJson()
                ->get('https://rxnav.nlm.nih.gov/REST/drugs.json', [
                    'name' => $cleanTerm,
                ]);

            if (!$response->successful()) {
                return [
                    'queried' => true,
                    'status' => 'unavailable',
                    'concepts' => [],
                    'message' => 'RxNorm external API returned HTTP ' . $response->status() . '. Local catalog results remain unaffected.',
                ];
            }

            $payload = $response->json();
            $groups = $payload['drugGroup']['conceptGroup'] ?? [];
            $concepts = [];

            foreach ($groups as $group) {
                $tty = strtoupper(trim((string) ($group['tty'] ?? '')));
                foreach ($group['conceptProperties'] ?? [] as $prop) {
                    $rawName = trim((string) ($prop['name'] ?? ''));
                    $rawSynonym = trim((string) ($prop['synonym'] ?? ''));
                    $parsed = $this->parseRxNormConcept($rawName, $tty, $rawSynonym, $cleanTerm);

                    $concepts[] = [
                        'rxcui' => $prop['rxcui'] ?? 'N/A',
                        'ingredients' => $parsed['ingredients'],
                        'strength' => $parsed['strength'],
                        'dosage_form' => $parsed['dosage_form'],
                        'reference_name' => $parsed['reference_name'],
                    ];
                }
            }

            return [
                'queried' => true,
                'status' => count($concepts) > 0 ? 'found' : 'empty',
                'concepts' => array_slice($concepts, 0, 8),
                'message' => count($concepts) > 0
                    ? null
                    : 'No external RxNorm terminology concepts are available for "' . $cleanTerm . '".',
            ];
        } catch (Throwable $e) {
            return [
                'queried' => true,
                'status' => 'unavailable',
                'concepts' => [],
                'message' => 'Could not reach external RxNorm API right now. Local catalog results remain available.',
            ];
        }
    }

    /**
     * Breaks an RxNorm concept name into user-friendly ingredient, strength,
     * dosage form/pack, and reference name fields.
     */
    private function parseRxNormConcept(string $name, string $tty, string $synonym, string $fallbackTerm): array
    {
        $isPack = in_array($tty, ['GPCK', 'BPCK'], true)
            || str_starts_with($name, '{')
            || (bool) preg_match('/\bPack\b/i', $name);

        // Extract strengths such as "500 MG", "80 MG", "4 MG/ML", "0.5 MG/ML"
        preg_match_all('/\b\d+(?:\.\d+)?\s*(?:MCG|MG|G|ML|MEQ|UNIT|UNITS)(?:\s*\/\s*\d*(?:\.\d+)?\s*(?:MCG|MG|G|ML|HR))?\b/i', $name, $strengthMatches);
        $strengths = [];
        foreach ($strengthMatches[0] ?? [] as $s) {
            $normalizedStrength = preg_replace('/\s+/', ' ', strtoupper(trim($s)));
            if (!in_array($normalizedStrength, $strengths, true)) {
                $strengths[] = $normalizedStrength;
            }
        }
        $strengthText = count($strengths) > 0
            ? implode(' / ', array_slice($strengths, 0, 4))
            : '—';

        // Extract common dosage forms
        preg_match_all('/\b(?:Oral\s+)?(?:Tablet|Capsule|Suspension|Solution|Syrup|Injection|Cream|Ointment|Gel|Drops|Spray|Inhaler|Patch|Powder|Chewable\s+Tablet|Extended\s+Release\s+Tablet)\b/i', $name, $formMatches);
        $forms = [];
        foreach ($formMatches[0] ?? [] as $f) {
            $normalizedForm = ucwords(strtolower(preg_replace('/\s+/', ' ', trim($f))));
            if (!in_array($normalizedForm, $forms, true)) {
                $forms[] = $normalizedForm;
            }
        }

        if ($isPack) {
            $dosageFormText = count($forms) > 0
                ? 'Multi-Item Pack (' . implode(', ', array_slice($forms, 0, 2)) . ')'
                : 'Multi-Item / Combo Pack';
        } else {
            $dosageFormText = count($forms) > 0
                ? implode(', ', array_slice($forms, 0, 2))
                : 'Standard Formulation';
        }

        // Extract ingredient words/phrases before numbers or brackets
        $cleanedForIngredients = preg_replace('/\[[^\]]*\]/', ' ', $name);
        $cleanedForIngredients = preg_replace('/[{}()\/]/', ' ', (string) $cleanedForIngredients);
        $cleanedForIngredients = preg_replace('/\b\d+(?:\.\d+)?\s*(?:MCG|MG|G|ML|MEQ|UNIT|UNITS|DAYTIME|NIGHTTIME)\b/i', ' ', (string) $cleanedForIngredients);
        $cleanedForIngredients = preg_replace('/\b(?:Oral|Tablet|Capsule|Suspension|Solution|Syrup|Injection|Cream|Ointment|Gel|Drops|Spray|Inhaler|Patch|Powder|Chewable|Extended|Release|Pack|Kit)\b/i', ' ', (string) $cleanedForIngredients);

        preg_match_all('/\b[a-zA-Z][a-zA-Z\-]{2,}\b/', (string) $cleanedForIngredients, $wordMatches);
        $ingredients = [];
        foreach ($wordMatches[0] ?? [] as $w) {
            $lower = strtolower($w);
            if (in_array($lower, ['and', 'with', 'per', 'for', 'the'], true)) {
                continue;
            }
            $formattedWord = ucfirst($lower);
            if (!in_array($formattedWord, $ingredients, true)) {
                $ingredients[] = $formattedWord;
            }
        }

        $ingredientsText = count($ingredients) > 0
            ? implode(', ', array_slice($ingredients, 0, 4))
            : ucfirst(trim($fallbackTerm));

        $referenceName = $synonym !== ''
            ? $synonym
            : ($name !== '' ? $name : '—');

        return [
            'ingredients' => $ingredientsText,
            'strength' => $strengthText,
            'dosage_form' => $dosageFormText,
            'reference_name' => $referenceName,
        ];
    }

    private function bestWordDistance(string $query, string $target): int
    {
        $words = array_filter(preg_split('/[\s\-\/\(\)]+/', $target));
        $best = levenshtein(substr($query, 0, 255), substr($target, 0, 255));

        foreach ($words as $word) {
            $dist = levenshtein(substr($query, 0, 255), substr($word, 0, 255));
            if ($dist < $best) {
                $best = $dist;
            }
            // Also compare prefix of word matching query length for partial typos
            if (mb_strlen($word) > mb_strlen($query)) {
                $prefix = mb_substr($word, 0, mb_strlen($query));
                $prefixDist = levenshtein(substr($query, 0, 255), substr($prefix, 0, 255));
                if ($prefixDist < $best) {
                    $best = $prefixDist;
                }
            }
        }

        return $best;
    }
}