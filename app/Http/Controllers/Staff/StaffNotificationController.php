<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StaffNotificationController extends Controller
{
    private function staffUserIds(): array
    {
        $branchId = app(\App\Services\StaffBranchContext::class)
            ->requireSelectedBranchId(request());

        return DB::table('branch_staff')
            ->where('branch_id', $branchId)
            ->where('is_active', 1)
            ->pluck('user_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    public function index()
    {
        $staffUserIds = $this->staffUserIds();

        $notifications = DB::table('notifications')
            ->whereIn('user_id', $staffUserIds)
            ->where('channel', 'in_app')
            ->latest()
            ->paginate(15);

        $unreadCount = DB::table('notifications')
            ->whereIn('user_id', $staffUserIds)
            ->where('channel', 'in_app')
            ->whereNull('read_at')
            ->count();

        return view('staff.notifications.index', compact(
            'notifications',
            'unreadCount'
        ));
    }

    public function markAsRead(Request $request, int $id)
    {
        $staffUserIds = $this->staffUserIds();

        DB::table('notifications')
            ->where('id', $id)
            ->whereIn('user_id', $staffUserIds)
            ->where('channel', 'in_app')
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('staff.notifications.index')
            ->with('success', 'Notification marked as read.');
    }
}