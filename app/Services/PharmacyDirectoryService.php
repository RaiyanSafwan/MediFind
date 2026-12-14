<?php

namespace App\Services;

use App\Models\PharmacyBranch;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Public directory of participating pharmacy branches.
 *
 * Only eligible, published branches are shown: the pharmacy must be
 * approved and the branch listing must be active. Draft, inactive and
 * suspended listings, and branches of pending or rejected pharmacies,
 * never appear in customer results.
 */
class PharmacyDirectoryService
{
    public function __construct(private OpeningHoursService $openingHours)
    {
    }

    public function eligibleBranches(): Builder
    {
        return PharmacyBranch::query()
            ->where('listing_status', 'active')
            ->whereHas('pharmacy', function (Builder $query) {
                $query->where('status', 'approved');
            });
    }

    /**
     * Branches for the directory page.
     *
     * @return Collection<int, array>
     */
    public function search(?string $term = null, bool $openNowOnly = false, ?CarbonInterface $moment = null): Collection
    {
        $moment = $moment ?? $this->openingHours->now();
        $term = trim((string) $term);

        $query = $this->eligibleBranches()
            ->with(['pharmacy', 'openingHours']);

        if ($term !== '') {
            $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term) . '%';

            $query->where(function (Builder $query) use ($like) {
                $query->where('name', 'like', $like)
                    ->orWhere('address', 'like', $like)
                    ->orWhereHas('pharmacy', function (Builder $pharmacy) use ($like) {
                        $pharmacy->where('name', 'like', $like);
                    });
            });
        }

        $branches = $query->get()
            ->map(fn (PharmacyBranch $branch) => $this->present($branch, $moment));

        if ($openNowOnly) {
            $branches = $branches->filter(fn (array $branch) => $branch['opening_status']['state'] === 'open');
        }

        return $branches
            ->sortBy(fn (array $branch) => mb_strtolower($branch['pharmacy_name'] . ' ' . $branch['branch_name']))
            ->values();
    }

    /**
     * One eligible branch, or null when it is not published.
     */
    public function find(int $branchId, ?CarbonInterface $moment = null): ?array
    {
        $branch = $this->eligibleBranches()
            ->with(['pharmacy', 'openingHours'])
            ->find($branchId);

        return $branch ? $this->present($branch, $moment ?? $this->openingHours->now()) : null;
    }

    /**
     * Whether a branch is eligible to appear in customer results.
     */
    public function isEligible(int $branchId): bool
    {
        return $this->eligibleBranches()->whereKey($branchId)->exists();
    }

    public function present(PharmacyBranch $branch, CarbonInterface $moment): array
    {
        $hours = $branch->openingHours;

        return [
            'id' => $branch->id,
            'pharmacy_name' => $branch->pharmacy->name,
            'branch_name' => $branch->name,
            'address' => $branch->address,
            'contact_phone' => $branch->contact_phone ?: $branch->pharmacy->contact_phone,
            'contact_email' => $branch->contact_email ?: $branch->pharmacy->contact_email,
            'listing_status' => $branch->listing_status,
            'has_location' => $branch->latitude !== null && $branch->longitude !== null,
            'location_verified' => $branch->location_verified_at !== null,
            'opening_status' => $this->openingHours->status($hours, $moment),
            'today_hours' => $this->openingHours->describeDay(
                $this->openingHours->byDay($hours)[$moment->dayOfWeek] ?? null
            ),
            'weekly_hours' => $this->openingHours->weeklyTable($hours, $moment),
        ];
    }
}
