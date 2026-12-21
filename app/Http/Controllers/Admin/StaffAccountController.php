<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Admin creates MediFind staff accounts and assigns each staff member to one
 * or more approved pharmacy branches. Staff are platform employees, not
 * pharmacy owners, so only an admin can create them.
 */
class StaffAccountController extends Controller
{
    private function approvedBranches()
    {
        return DB::table('pharmacy_branches as pb')
            ->join('pharmacies as p', 'p.id', '=', 'pb.pharmacy_id')
            ->where('p.status', 'approved')
            ->orderBy('p.name')
            ->orderBy('pb.name')
            ->get(['pb.id', 'pb.name', 'pb.address', 'p.name as pharmacy_name']);
    }

    public function index()
    {
        $staff = User::query()
            ->where('role', 'pharmacy_staff')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'phone', 'is_active']);

        $assignments = DB::table('branch_staff')
            ->whereIn('user_id', $staff->pluck('id'))
            ->where('is_active', true)
            ->get(['user_id', 'branch_id'])
            ->groupBy('user_id')
            ->map(fn ($rows) => $rows->pluck('branch_id')->map(fn ($id) => (int) $id)->all());

        return view('admin.staff', [
            'staff' => $staff,
            'branches' => $this->approvedBranches(),
            'assignments' => $assignments,
        ]);
    }

    public function store(Request $request)
    {
        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email'))),
            'phone' => preg_replace('/\s+/', '', (string) $request->input('phone')),
        ]);

        $branchIds = $this->approvedBranches()->pluck('id')->all();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'regex:/^\+?[0-9]{10,15}$/', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
            'branch_ids' => ['required', 'array', 'min:1'],
            'branch_ids.*' => ['integer', 'distinct', 'in:' . implode(',', $branchIds ?: [0])],
        ], [
            'branch_ids.required' => 'Assign at least one pharmacy branch.',
            'branch_ids.*.in' => 'Only approved pharmacy branches can be assigned.',
            'email.unique' => 'This email is already used by another account.',
            'phone.unique' => 'This phone number is already used by another account.',
        ]);

        DB::transaction(function () use ($data) {
            $user = new User();
            $user->name = $data['name'];
            $user->email = $data['email'];
            $user->phone = $data['phone'];
            $user->password = $data['password'];
            $user->role = 'pharmacy_staff';
            $user->is_active = true;
            // Created by an admin, so no separate email check is needed.
            $user->email_verified_at = now();
            $user->save();

            $this->syncBranches($user->id, $data['branch_ids']);
        });

        return redirect()
            ->route('admin.staff.index')
            ->with('status', 'Staff account created for ' . $data['email'] . '.');
    }

    public function assign(Request $request, int $user)
    {
        $staff = User::query()->where('role', 'pharmacy_staff')->findOrFail($user);

        $branchIds = $this->approvedBranches()->pluck('id')->all();

        $data = $request->validate([
            'branch_ids' => ['nullable', 'array'],
            'branch_ids.*' => ['integer', 'distinct', 'in:' . implode(',', $branchIds ?: [0])],
        ], [
            'branch_ids.*.in' => 'Only approved pharmacy branches can be assigned.',
        ]);

        DB::transaction(fn () => $this->syncBranches($staff->id, $data['branch_ids'] ?? []));

        return redirect()
            ->route('admin.staff.index')
            ->with('status', 'Branch assignments updated for ' . $staff->name . '.');
    }

    public function toggle(int $user)
    {
        $staff = User::query()->where('role', 'pharmacy_staff')->findOrFail($user);

        $staff->is_active = !$staff->is_active;
        $staff->save();

        return redirect()
            ->route('admin.staff.index')
            ->with('status', $staff->is_active
                ? $staff->name . ' can log in again.'
                : $staff->name . ' has been deactivated and can no longer log in.');
    }

    /**
     * Make the active assignments match the chosen branches.
     * Rows are deactivated rather than deleted, so history is kept.
     */
    private function syncBranches(int $userId, array $branchIds): void
    {
        $branchIds = array_map('intval', $branchIds);
        $now = now();

        DB::table('branch_staff')
            ->where('user_id', $userId)
            ->whereNotIn('branch_id', $branchIds ?: [0])
            ->update(['is_active' => false, 'updated_at' => $now]);

        foreach ($branchIds as $branchId) {
            $exists = DB::table('branch_staff')
                ->where('user_id', $userId)
                ->where('branch_id', $branchId)
                ->exists();

            if ($exists) {
                DB::table('branch_staff')
                    ->where('user_id', $userId)
                    ->where('branch_id', $branchId)
                    ->update(['is_active' => true, 'updated_at' => $now]);
            } else {
                DB::table('branch_staff')->insert([
                    'branch_id' => $branchId,
                    'user_id' => $userId,
                    'is_active' => true,
                    'assigned_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
