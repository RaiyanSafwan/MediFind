@extends('layouts.site')

@section('title', 'Staff & assignments | MediFind Admin')

@section('content')
<div class="mf-page">
    <div class="mf-card">
        <span class="mf-kicker">Admin</span>
        <h1 class="mf-h1">MediFind staff & branch assignments</h1>
        <p class="mf-lead" style="margin:0">
            MediFind staff work for the platform. Each staff member can be assigned to several approved
            pharmacy branches and can only work on those branches.
        </p>
    </div>

    @if (session('status'))
        <div class="mf-alert mf-alert-ok" style="margin-top:16px" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="mf-alert mf-alert-err" style="margin-top:16px" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($branches->isEmpty())
        <div class="mf-alert mf-alert-info" style="margin-top:16px">
            There are no approved pharmacy branches yet. Approve a pharmacy first, then assign staff to it.
        </div>
    @endif

    <div class="mf-grid" style="grid-template-columns:minmax(280px,1fr) 1.6fr;margin-top:18px;align-items:start">
        <div class="mf-card">
            <h2 class="mf-h2">Add a staff member</h2>
            <p class="mf-muted" style="margin-top:0">They log in with this email or phone number and password.</p>

            <form method="POST" action="{{ route('admin.staff.store') }}">
                @csrf
                <div class="mf-field">
                    <label for="name">Full name</label>
                    <input class="mf-input" id="name" name="name" value="{{ old('name') }}" maxlength="255" required>
                </div>
                <div class="mf-field">
                    <label for="email">Email</label>
                    <input class="mf-input" type="email" id="email" name="email" value="{{ old('email') }}" maxlength="255" required>
                </div>
                <div class="mf-field">
                    <label for="phone">Phone number</label>
                    <input class="mf-input" type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                           pattern="\+?[0-9]{10,15}" maxlength="16" placeholder="01712345678" required>
                </div>
                <div class="mf-field">
                    <label>Assigned pharmacy branches</label>
                    <div style="max-height:220px;overflow:auto;border:1.5px solid var(--mf-line);border-radius:10px;padding:8px 10px">
                        @forelse ($branches as $branch)
                            <label style="display:flex;gap:8px;align-items:flex-start;font-weight:500;margin:6px 0">
                                <input type="checkbox" name="branch_ids[]" value="{{ $branch->id }}"
                                       {{ in_array((string) $branch->id, (array) old('branch_ids', []), true) ? 'checked' : '' }}>
                                <span>{{ $branch->pharmacy_name }} · {{ $branch->name }}</span>
                            </label>
                        @empty
                            <span class="mf-muted">No approved branches.</span>
                        @endforelse
                    </div>
                </div>
                <div class="mf-field">
                    <label for="password">Password</label>
                    <input class="mf-input" type="password" id="password" name="password"
                           minlength="8" maxlength="72" autocomplete="new-password" required>
                </div>
                <div class="mf-field">
                    <label for="password_confirmation">Confirm password</label>
                    <input class="mf-input" type="password" id="password_confirmation" name="password_confirmation"
                           minlength="8" maxlength="72" autocomplete="new-password" required>
                </div>
                <button type="submit" class="mf-button mf-block" {{ $branches->isEmpty() ? 'disabled' : '' }}>Create staff account</button>
            </form>
        </div>

        <div class="mf-card">
            <h2 class="mf-h2">Staff members</h2>

            @forelse ($staff as $member)
                @php $mfAssigned = $assignments[$member->id] ?? []; @endphp
                <div style="border:1px solid var(--mf-line);border-radius:12px;padding:14px;margin-top:12px">
                    <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;align-items:center">
                        <div>
                            <b>{{ $member->name }}</b>
                            <span class="mf-pill {{ $member->is_active ? '' : 'mf-pill-amber' }}" style="margin-left:6px">
                                {{ $member->is_active ? 'Active' : 'Inactive' }}
                            </span>
                            <div class="mf-muted" style="font-size:14px">{{ $member->email }}@if ($member->phone) · {{ $member->phone }}@endif</div>
                        </div>
                        <form method="POST" action="{{ route('admin.staff.toggle', $member->id) }}" style="margin:0">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="mf-button mf-outline" style="padding:7px 12px;font-size:13.5px">
                                {{ $member->is_active ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                    </div>

                    <form method="POST" action="{{ route('admin.staff.assign', $member->id) }}" style="margin:10px 0 0">
                        @csrf
                        @method('PUT')
                        <div style="display:flex;flex-wrap:wrap;gap:6px 16px">
                            @foreach ($branches as $branch)
                                <label style="display:flex;gap:6px;align-items:center;font-size:14px;font-weight:500">
                                    <input type="checkbox" name="branch_ids[]" value="{{ $branch->id }}"
                                           {{ in_array((int) $branch->id, $mfAssigned, true) ? 'checked' : '' }}>
                                    {{ $branch->pharmacy_name }} · {{ $branch->name }}
                                </label>
                            @endforeach
                        </div>
                        <button type="submit" class="mf-button" style="padding:7px 12px;font-size:13.5px;margin-top:10px">
                            Save assignments ({{ count($mfAssigned) }} assigned)
                        </button>
                    </form>
                </div>
            @empty
                <p class="mf-muted">No staff accounts yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
