{{-- Pickup request action for a pharmacy branch that can supply the whole search. --}}
<div style="margin-top:12px;">
    @auth
        @if (auth()->user()->role === 'customer')
            <a class="mf-button"
               style="padding:9px 14px;font-size:14px;"
               href="{{ route('customer.pickup-requests.create', ['search_id' => $pickupSearchId, 'branch_id' => $pickupBranchId]) }}">
                {{ $pickupLabel }}
            </a>
        @else
            <span class="note">Pickup requests are placed from a customer account.</span>
        @endif
    @else
        <a class="mf-button mf-outline"
           style="padding:9px 14px;font-size:14px;"
           href="{{ route('login') }}">
            Log in as a customer to request pickup
        </a>
        <div class="note" style="margin-top:6px;">After logging in, run the search again to request pickup.</div>
    @endauth
</div>
