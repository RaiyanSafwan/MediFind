<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class StaffDashboardController extends Controller
{
    public function index()
    {
        $branchId = 3;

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

        return view('staff.dashboard', compact(
            'openRequests',
            'matchedRequests',
            'listedInventory',
            'unreadNotifications'
        ));
    }
}