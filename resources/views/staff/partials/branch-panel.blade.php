{{-- Shows which assigned pharmacy branch a MediFind staff member is working on, and lets them switch. --}}
@if (session('status'))
    <div class="mf-alert mf-alert-ok" style="margin:18px 0 0" role="status">{{ session('status') }}</div>
@endif
<div class="mf-card" style="margin:18px 0;padding:18px 20px;display:flex;flex-wrap:wrap;gap:14px;align-items:center;justify-content:space-between">
    @if ($selectedBranch)
        <div>
            <span class="mf-kicker" style="margin:0">Working on</span>
            <div style="font-size:18px;font-weight:800">{{ $selectedBranch->pharmacy_name }} · {{ $selectedBranch->name }}</div>
            <div class="mf-muted" style="font-size:14px">{{ $selectedBranch->address }}</div>
        </div>

        @if ($assignedBranches->count() > 1)
            <form method="POST" action="{{ route('staff.branch.select') }}" style="display:flex;gap:8px;align-items:center;margin:0">
                @csrf
                <label for="mf-branch-select" class="mf-muted" style="font-size:14px;font-weight:600">Switch branch</label>
                <select id="mf-branch-select" name="branch_id" class="mf-input" style="width:auto;padding:9px 12px">
                    @foreach ($assignedBranches as $branch)
                        <option value="{{ $branch->id }}" {{ (int) $branch->id === (int) $selectedBranch->id ? 'selected' : '' }}>
                            {{ $branch->pharmacy_name }} · {{ $branch->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="mf-button" style="padding:9px 14px;font-size:14px">Switch</button>
            </form>
        @else
            <span class="mf-pill">Your only assigned branch</span>
        @endif
    @else
        <div class="mf-alert mf-alert-info" style="margin:0;width:100%">
            You are not assigned to any approved pharmacy branch yet. A MediFind admin can assign you from
            <b>Admin → Staff & assignments</b>.
        </div>
    @endif
</div>
