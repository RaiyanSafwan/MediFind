<div class="mf-site-footer" role="contentinfo">
    <div class="mf-wrap mf-foot-grid">
        <div>
            <a class="mf-logo" href="{{ \Illuminate\Support\Facades\Route::has('home') ? route('home') : url('/') }}">
                <span class="mf-logo-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M10 4h4v6h6v4h-6v6h-4v-6H4v-4h6z" fill="#ffffff"/></svg>
                </span>
                <span class="mf-logo-text">Medi<span>Find</span></span>
            </a>
            <p class="mf-foot-about">
                MediFind helps you find medicines in stock, compare prices and reach
                participating pharmacies near you, before you leave home.
            </p>
        </div>

        <div>
            <h4 class="mf-foot-title">Medicines</h4>
            @foreach ([['Find in stock', 'availability.index'], ['Multi-medicine finder', 'module1.finder'], ['Compare prices', 'module2.price-comparison'], ['Medicine catalog', 'module3.catalog']] as [$mfLabel, $mfName])
                @if (\Illuminate\Support\Facades\Route::has($mfName))
                    <a class="mf-foot-link" href="{{ route($mfName) }}">{{ $mfLabel }}</a>
                @endif
            @endforeach
        </div>

        <div>
            <h4 class="mf-foot-title">Pharmacies</h4>
            @foreach ([['Pharmacy directory', 'directory.index'], ['Pharmacy map', 'pharmacy-map'], ['Route & travel time', 'pharmacy-route'], ['Register your pharmacy', 'register']] as [$mfLabel, $mfName])
                @if (\Illuminate\Support\Facades\Route::has($mfName))
                    <a class="mf-foot-link" href="{{ route($mfName) }}">{{ $mfLabel }}</a>
                @endif
            @endforeach
        </div>

        <div>
            <h4 class="mf-foot-title">Account</h4>
            @guest
                @if (\Illuminate\Support\Facades\Route::has('login'))
                    <a class="mf-foot-link" href="{{ route('login') }}">Log in</a>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('customer.register'))
                    <a class="mf-foot-link" href="{{ route('customer.register') }}">Create an account</a>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('password.request'))
                    <a class="mf-foot-link" href="{{ route('password.request') }}">Forgot password</a>
                @endif
            @else
                <span class="mf-foot-link">Signed in as {{ auth()->user()->name }}</span>
            @endguest
        </div>
    </div>

    <div class="mf-wrap mf-foot-bottom">
        <span>© {{ date('Y') }} MediFind. All rights reserved.</span>
        <span>Medicine availability is reported by pharmacies. Please confirm before visiting.</span>
    </div>
</div>
