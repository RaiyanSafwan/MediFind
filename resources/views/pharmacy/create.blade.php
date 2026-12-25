@extends('layouts.app')

@section('title', 'Shop Details | MediFind')

@section('content')
<div class="mx-auto" style="max-width: 850px;">
    <div class="text-center mb-4">
        <h1 class="h2 fw-bold text-brand">Register Your Pharmacy</h1>
        <p class="text-muted">
            Step 2: Shop details and license documents
        </p>
    </div>

    <div class="card">
        <div class="card-body p-4 p-md-5">
            <p class="mb-4">
                Owner: <strong>{{ auth()->user()->name }}</strong><br>
                Email: {{ auth()->user()->email }}
            </p>

            <form method="POST"
                  action="{{ route('pharmacy.store') }}"
                  enctype="multipart/form-data">
                @csrf

                <h2 class="h5 fw-bold mb-3">Shop Information</h2>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">
                            Pharmacy Name *
                        </label>
                        <input type="text" id="name" name="name"
                               class="form-control"
                               value="{{ old('name') }}"
                               maxlength="255" required>
                    </div>

                    <div class="col-md-6">
                        <label for="phone" class="form-label">
                            Shop Phone Number *
                        </label>
                        <input type="tel" id="phone" name="phone"
                               class="form-control"
                               value="{{ old('phone', auth()->user()->phone) }}"
                               pattern="\+?[0-9]{10,15}"
                               maxlength="16" required>
                    </div>

                    <div class="col-12">
                        <label for="address" class="form-label">
                            Full Address *
                        </label>
                        <textarea id="address" name="address"
                                  class="form-control" rows="3"
                                  maxlength="1000"
                                  required>{{ old('address') }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label for="city" class="form-label">
                            City / District *
                        </label>
                        <input type="text" id="city" name="city"
                               class="form-control"
                               value="{{ old('city') }}"
                               placeholder="Dhaka"
                               maxlength="100" required>
                    </div>

                    <div class="col-md-6">
                        <label for="area" class="form-label">Area *</label>
                        <input type="text" id="area" name="area"
                               class="form-control"
                               value="{{ old('area') }}"
                               placeholder="Dhanmondi"
                               maxlength="100" required>
                    </div>
                </div>

                <hr class="my-4">

                <h2 class="h5 fw-bold">License Information</h2>
                <p class="text-muted small">
                    Upload PDF, JPG, or PNG files. Maximum 2 MB per file.
                    Documents are available only to you and administrators.
                </p>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="trade_license_number" class="form-label">
                            Trade License Number *
                        </label>
                        <input type="text" id="trade_license_number"
                               name="trade_license_number"
                               class="form-control"
                               value="{{ old('trade_license_number') }}"
                               maxlength="100" required>
                    </div>

                    <div class="col-md-6">
                        <label for="trade_license" class="form-label">
                            Trade License Document *
                        </label>
                        <input type="file" id="trade_license"
                               name="trade_license" class="form-control"
                               accept=".pdf,.jpg,.jpeg,.png" required>
                        <div class="form-text">PDF, JPG or PNG, up to 2 MB.</div>
                    </div>

                    <div class="col-md-6">
                        <label for="drug_license_number" class="form-label">
                            Drug License Number *
                        </label>
                        <input type="text" id="drug_license_number"
                               name="drug_license_number"
                               class="form-control"
                               value="{{ old('drug_license_number') }}"
                               maxlength="100" required>
                    </div>

                    <div class="col-md-6">
                        <label for="drug_license_expiry" class="form-label">
                            Drug License Expiry Date *
                        </label>
                        <input type="date" id="drug_license_expiry"
                               name="drug_license_expiry"
                               class="form-control"
                               value="{{ old('drug_license_expiry') }}"
                               min="{{ now()->toDateString() }}" required>
                    </div>

                    <div class="col-12">
                        <label for="drug_license" class="form-label">
                            Drug License Document *
                        </label>
                        <input type="file" id="drug_license"
                               name="drug_license" class="form-control"
                               accept=".pdf,.jpg,.jpeg,.png" required>
                        <div class="form-text">PDF, JPG or PNG, up to 2 MB.</div>
                    </div>
                </div>

                <hr class="my-4">

                <h2 class="h5 fw-bold mb-3">Additional Details (Optional)</h2>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="pharmacist_name" class="form-label">
                            Pharmacist Name
                        </label>
                        <input type="text" id="pharmacist_name"
                               name="pharmacist_name" class="form-control"
                               value="{{ old('pharmacist_name') }}"
                               maxlength="255">
                    </div>

                    <div class="col-md-6">
                        <label for="pharmacist_registration_number"
                               class="form-label">
                            Pharmacist Registration Number
                        </label>
                        <input type="text"
                               id="pharmacist_registration_number"
                               name="pharmacist_registration_number"
                               class="form-control"
                               value="{{ old('pharmacist_registration_number') }}"
                               maxlength="100">
                    </div>

                    <div class="col-md-6">
                        <label for="opening_time" class="form-label">
                            Opening Time
                        </label>
                        <input type="time" id="opening_time"
                               name="opening_time" class="form-control"
                               value="{{ old('opening_time') }}">
                    </div>

                    <div class="col-md-6">
                        <label for="closing_time" class="form-label">
                            Closing Time
                        </label>
                        <input type="time" id="closing_time"
                               name="closing_time" class="form-control"
                               value="{{ old('closing_time') }}">
                    </div>
                </div>

                <p class="small text-muted mt-4">
                    Please review your information before submitting.
                    Your application will remain pending until an
                    administrator reviews it. If validation fails,
                    you will need to select the documents again.
                </p>

                <button type="submit" class="btn btn-primary w-100 py-3">
                    Submit Pharmacy for Review
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@php
    // Upload limits of this server's PHP, so the form can warn before sending.
    $mfToBytes = function ($value) {
        $value = trim((string) $value);
        $number = (float) $value;

        return match (strtolower(substr($value, -1))) {
            'g' => (int) ($number * 1024 * 1024 * 1024),
            'm' => (int) ($number * 1024 * 1024),
            'k' => (int) ($number * 1024),
            default => (int) $number,
        };
    };
    $mfFileLimit = min(2 * 1024 * 1024, $mfToBytes(ini_get('upload_max_filesize')) ?: PHP_INT_MAX);
    $mfPostLimit = $mfToBytes(ini_get('post_max_size'));
@endphp
<script>
    (function () {
        var fileLimit = {{ (int) $mfFileLimit }};
        var postLimit = {{ (int) $mfPostLimit }};
        var inputs = document.querySelectorAll('#trade_license, #drug_license');
        var mb = function (bytes) { return (bytes / 1024 / 1024).toFixed(1) + ' MB'; };

        inputs.forEach(function (input) {
            input.addEventListener('change', function () {
                var file = input.files && input.files[0];

                if (file && file.size > fileLimit) {
                    alert(file.name + ' is ' + mb(file.size) + '. Each license file must be ' + mb(fileLimit) + ' or smaller.');
                    input.value = '';
                }
            });
        });

        var form = inputs.length ? inputs[0].form : null;

        if (form && postLimit > 0) {
            form.addEventListener('submit', function (event) {
                var total = 0;

                inputs.forEach(function (input) {
                    if (input.files && input.files[0]) {
                        total += input.files[0].size;
                    }
                });

                // Leave room for the other form fields.
                if (total > postLimit - 64 * 1024) {
                    event.preventDefault();
                    alert('Both files together are ' + mb(total) + ', but this server accepts at most ' + mb(postLimit) +
                        ' per form. Please use smaller files, or ask the site admin to raise post_max_size.');
                }
            });
        }
    })();
</script>
@endpush
