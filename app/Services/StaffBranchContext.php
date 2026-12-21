<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * MediFind staff work for the platform and can be assigned to several
 * pharmacy branches. This class answers two questions for staff pages:
 * which branches a staff member may work on, and which one is selected now.
 */
class StaffBranchContext
{
    public const SESSION_KEY = 'staff_branch_id';

    /**
     * Active branch assignments of a staff member, at approved pharmacies only.
     */
    public function assignedBranches(?User $user): Collection
    {
        if (!$user || $user->role !== 'pharmacy_staff' || !$user->is_active) {
            return collect();
        }

        return DB::table('branch_staff as bs')
            ->join('pharmacy_branches as pb', 'pb.id', '=', 'bs.branch_id')
            ->join('pharmacies as p', 'p.id', '=', 'pb.pharmacy_id')
            ->where('bs.user_id', $user->id)
            ->where('bs.is_active', true)
            ->where('p.status', 'approved')
            ->orderBy('p.name')
            ->orderBy('pb.name')
            ->get([
                'pb.id',
                'pb.name',
                'pb.address',
                'pb.listing_status',
                'p.name as pharmacy_name',
            ]);
    }

    public function assignedBranchIds(?User $user): array
    {
        return $this->assignedBranches($user)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    public function isAssigned(?User $user, int $branchId): bool
    {
        return in_array($branchId, $this->assignedBranchIds($user), true);
    }

    /**
     * The branch the staff member is working on. Falls back to their first
     * assigned branch; null when they have no assignment.
     */
    public function selectedBranchId(Request $request): ?int
    {
        $ids = $this->assignedBranchIds($request->user());

        if (!$ids) {
            return null;
        }

        $selected = (int) $request->session()->get(self::SESSION_KEY, 0);

        return in_array($selected, $ids, true) ? $selected : $ids[0];
    }

    public function selectedBranch(Request $request): ?object
    {
        $id = $this->selectedBranchId($request);

        return $id === null
            ? null
            : $this->assignedBranches($request->user())->firstWhere('id', $id);
    }

    /**
     * Selected branch id, or a 403 when the staff member has no assignment.
     */
    public function requireSelectedBranchId(Request $request): int
    {
        $id = $this->selectedBranchId($request);

        abort_if(
            $id === null,
            403,
            'You are not assigned to any approved pharmacy branch yet. Please ask a MediFind admin to assign you.'
        );

        return $id;
    }

    public function select(Request $request, int $branchId): bool
    {
        if (!$this->isAssigned($request->user(), $branchId)) {
            return false;
        }

        $request->session()->put(self::SESSION_KEY, $branchId);

        return true;
    }
}
