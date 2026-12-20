@csrf

@if ($errors->any())
    <div class="mf-alert mf-alert-err" role="alert">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mf-field">
    <label for="name">Full name *</label>
    <input class="mf-input" type="text" id="name" name="name" value="{{ old('name') }}"
           placeholder="Enter your full name" autocomplete="name" maxlength="255" required>
</div>

<div class="mf-field">
    <label for="email">Email address *</label>
    <input class="mf-input" type="email" id="email" name="email" value="{{ old('email') }}"
           placeholder="you@example.com" autocomplete="email" maxlength="255" required>
    <div class="mf-hint">We will send a verification link to this email.</div>
</div>

<div class="mf-field">
    <label for="phone">Phone number *</label>
    <input class="mf-input" type="tel" id="phone" name="phone" value="{{ old('phone') }}"
           placeholder="01712345678" autocomplete="tel" pattern="\+?[0-9]{10,15}" maxlength="16" required>
    <div class="mf-hint">10–15 digits, optionally starting with +. You can log in with this number too.</div>
</div>

<div class="mf-field">
    <label for="password">Password *</label>
    <input class="mf-input" type="password" id="password" name="password"
           placeholder="At least 8 characters" autocomplete="new-password" minlength="8" maxlength="72" required>
</div>

<div class="mf-field">
    <label for="password_confirmation">Confirm password *</label>
    <input class="mf-input" type="password" id="password_confirmation" name="password_confirmation"
           placeholder="Enter your password again" autocomplete="new-password" minlength="8" maxlength="72" required>
</div>
