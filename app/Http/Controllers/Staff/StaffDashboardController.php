<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Services\StaffBranchContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StaffDashboardController extends Controller
{
    public function index(Request $request, StaffBranchContext $context)
    {
        $assignedBranches = $context->assignedBranches($request->user());
        $selectedBranch = $context->selectedBranch($request);
        $branchId = $selectedBranch?->id;

        $openRequests = 0;
        $matchedRequests = 0;
        $listedInventory = 0;
        $unreadNotifications = 0;
        $pendingPickups = 0;

        if ($branchId) {
            $staffUserIds = DB::table('branch_staff')
                ->where('branch_id', $branchId)
                ->where('is_active', 1)
                ->pluck('user_id');

            $openRequests = DB::table('availability_requests')
                ->where('status', 'open')
                ->count();

            $matchedRequests = DB::table('availability_requests')
                ->where('status', 'matched')
                ->where('matched_branch_id', $branchId)
                ->count();

            $listedInventory = DB::table('inventories')
                ->where('branch_id', $branchId)
                ->where('is_listed', 1)
                ->count();

            $unreadNotifications = DB::table('notifications')
                ->whereIn('user_id', $staffUserIds)
                ->where('channel', 'in_app')
                ->whereNull('read_at')
                ->count();

            $pendingPickups = DB::table('pickup_requests')
                ->where('branch_id', $branchId)
                ->where('status', 'pending')
                ->count();
        }

        return view('staff.dashboard', compact(
            'openRequests',
            'matchedRequests',
            'listedInventory',
            'unreadNotifications',
            'pendingPickups',
            'assignedBranches',
            'selectedBranch'
        ));
    }

    /**
     * Switch the branch the staff member is working on.
     */
    public function selectBranch(Request $request, StaffBranchContext $context)
    {
        $data = $request->validate([
            'branch_id' => ['required', 'integer'],
        ]);

        abort_unless(
            $context->select($request, (int) $data['branch_id']),
            403,
            'You are not assigned to this pharmacy branch.'
        );

        return back()->with('status', 'Switched pharmacy branch.');
    }
}
