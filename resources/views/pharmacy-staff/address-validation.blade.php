
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Branch Address Validation | MediFind</title>

    {{-- Leaflet from the same CDN as the pharmacy map page (the local copy was never in the repository). --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            background: #f3f6fa;
            color: #172b45;
        }

        .topbar {
            min-height: 72px;
            background: #102c4e;
            color: white;
            padding: 0 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .brand span { color: #53d6b0; }

        .top-right {
            color: #d0dce9;
            font-size: 13px;
        }

        .container {
            max-width: 1320px;
            margin: 34px auto;
            padding: 0 24px;
        }

        .breadcrumb {
            color: #75859a;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .hero {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 26px;
        }

        .hero h1 {
            font-size: 30px;
            letter-spacing: -.8px;
            margin: 0 0 8px;
            color: #152e4b;
        }

        .hero p {
            color: #74849a;
            margin: 0;
            line-height: 1.6;
            font-size: 14px;
        }

        .secure-tag {
            background: #e6f5ef;
            color: #187454;
            padding: 9px 13px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .layout {
            display: grid;
            grid-template-columns: 350px minmax(0, 1fr);
            gap: 22px;
            align-items: stretch;
        }

        .panel {
            background: #fff;
            border: 1px solid #e5ebf2;
            border-radius: 16px;
            padding: 23px;
            box-shadow: 0 7px 26px rgba(24, 47, 75, .055);
            min-width: 0;
        }

        .panel-title {
            font-size: 17px;
            font-weight: 800;
            margin: 0 0 5px;
            color: #1c3654;
        }

        .panel-subtitle {
            color: #8290a2;
            font-size: 12px;
            line-height: 1.5;
            margin: 0 0 22px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 750;
            color: #43566f;
            margin-bottom: 8px;
        }

        select, input {
            width: 100%;
            min-height: 44px;
            border: 1px solid #dbe3ed;
            border-radius: 9px;
            padding: 11px 12px;
            color: #243b56;
            background: #fff;
            font-size: 13px;
            outline: none;
            transition: .2s;
        }

        select:focus, input:focus {
            border-color: #168b75;
            box-shadow: 0 0 0 3px rgba(22,139,117,.10);
        }

        .field { margin-bottom: 19px; }

        .address-box {
            min-height: 76px;
            padding: 13px;
            border: 1px solid #e7edf3;
            background: #f7f9fc;
            border-radius: 10px;
            color: #52667f;
            font-size: 13px;
            line-height: 1.65;
            overflow-wrap: anywhere;
        }

        .address-label {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            align-items: center;
        }

        .small-tag {
            font-size: 10px;
            color: #16765f;
            background: #e8f5ef;
            padding: 5px 8px;
            border-radius: 20px;
            font-weight: 800;
        }

        button {
            width: 100%;
            min-height: 44px;
            padding: 12px 15px;
            border: 0;
            border-radius: 9px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 750;
            transition: .2s;
        }

        button:disabled {
            opacity: .48;
            cursor: not-allowed;
        }

        .primary {
            background: #147d6a;
            color: #fff;
        }

        .primary:hover:not(:disabled) { background: #0f6858; }

        .secondary {
            color: #274966;
            background: #edf3f8;
            border: 1px solid #dfe8f0;
        }

        .secondary:hover:not(:disabled) { background: #e2ebf3; }

        .save {
            background: #173d68;
            color: white;
            margin-top: 15px;
        }

        .save:hover:not(:disabled) { background: #102f53; }

        .divider {
            border: 0;
            border-top: 1px solid #edf0f4;
            margin: 21px 0;
        }

        .tip {
            color: #8290a1;
            font-size: 11px;
            line-height: 1.65;
            margin: 15px 0 0;
        }

        .status {
            display: none;
            padding: 12px 13px;
            margin-top: 16px;
            border-radius: 9px;
            font-size: 12px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .status.info {
            display: block;
            background: #edf4fc;
            color: #28547d;
        }

        .status.success {
            display: block;
            background: #e9f7ef;
            color: #17643c;
        }

        .status.error {
            display: block;
            background: #fff0ef;
            color: #a3332b;
        }

        .map-panel { padding: 20px; }

        .map-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .map-heading h2 {
            margin: 0 0 5px;
            font-size: 17px;
            color: #1c3654;
        }

        .map-heading p {
            margin: 0;
            font-size: 11px;
            color: #8290a2;
        }

        .map-provider {
            background: #edf5f3;
            color: #19735f;
            border-radius: 20px;
            padding: 7px 10px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        #map {
            width: 100%;
            height: 440px;
            border-radius: 12px;
            border: 1px solid #dce5ed;
            background: #e9eef2;
            z-index: 1;
        }

        .map-help {
            display: flex;
            gap: 9px;
            align-items: flex-start;
            background: #f6f9fc;
            border: 1px solid #edf1f5;
            padding: 12px;
            border-radius: 9px;
            margin-top: 13px;
            color: #6c7f94;
            font-size: 11px;
            line-height: 1.6;
        }

        .coordinates {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 13px;
            margin-top: 21px;
        }

        .coordinate-note {
            color: #8a96a5;
            font-size: 10px;
            margin-top: 6px;
        }

        .review {
            border: 1px solid #dcebe5;
            background: #f2f8f5;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
        }

        .review label {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            line-height: 1.6;
            margin: 0;
            cursor: pointer;
            font-size: 12px;
            color: #365d50;
        }

        .review input {
            width: 16px;
            min-height: 16px;
            height: 16px;
            margin: 2px 0 0;
            accent-color: #16836d;
            flex-shrink: 0;
        }

        .footer {
            padding: 25px 15px;
            text-align: center;
            color: #8a97a6;
            font-size: 11px;
        }

        .empty {
            text-align: center;
            padding: 55px 20px;
        }

        .empty h2 { color: #233e5c; }
        .empty p { color: #78889a; font-size: 13px; }

        @media (max-width: 900px) {
            .layout { grid-template-columns: 1fr; }
            .container { margin-top: 25px; }
            #map { height: 390px; }
        }

        @media (max-width: 540px) {
            .topbar { padding: 17px 20px; }
            .top-right { display: none; }
            .container { padding: 0 13px; }
            .hero { align-items: flex-start; flex-direction: column; }
            .hero h1 { font-size: 25px; }
            .panel { padding: 17px; }
            .map-panel { padding: 13px; }
            #map { height: 330px; }
            .coordinates { grid-template-columns: 1fr; }
            .map-heading { align-items: flex-start; }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/medifind.css') }}">
</head>

<body>

@include('partials.site-header')

<main class="container">

    <div class="breadcrumb">Dashboard / Branch Management / Address Validation</div>

    <section class="hero">
        <div>
            <h1>Branch Address Validation</h1>
            <p>Verify your pharmacy location and confirm its exact map coordinates.</p>
        </div>
        <div class="secure-tag">● Location Verification</div>
    </section>

    @if($branches->isEmpty())

        <section class="panel empty">
            <h2>No assigned pharmacy branch found</h2>
            <p>Your account currently has no active branch assignment. Please contact your administrator.</p>
        </section>

    @else

        <div class="layout">

            <section class="panel">
                <h2 class="panel-title">Branch Information</h2>
                <p class="panel-subtitle">Select your assigned branch and look up its registered address.</p>

                <div class="field">
                    <label for="branchSelect">ASSIGNED PHARMACY BRANCH</label>
                    <select id="branchSelect">
                        @foreach($branches as $branch)
                            <option
                                value="{{ $branch->id }}"
                                data-address="{{ $branch->address }}"
                                data-lat="{{ $branch->latitude }}"
                                data-lng="{{ $branch->longitude }}"
                            >
                                {{ $branch->name }} — {{ $branch->pharmacy->name ?? 'Pharmacy' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <div class="address-label">
                        <label>REGISTERED ADDRESS</label>
                        <span class="small-tag">Branch Record</span>
                    </div>
                    <div class="address-box" id="branchAddress"></div>
                </div>

                <div class="field">
                    <label>ADDRESS GEOCODING</label>
                    <button type="button" class="primary" id="lookupButton">⌕ &nbsp; Find Address Coordinates</button>
                    <p class="tip">The system searches the registered address using Nominatim. Results are suggestions only and must be reviewed before saving.</p>
                </div>

                <hr class="divider">

                <div class="field">
                    <label>MANUAL LOCATION ENTRY</label>
                    <button type="button" class="secondary" id="manualButton">Enter Coordinates Manually</button>
                    <p class="tip">If the address cannot be found, enter latitude and longitude or select a position directly on the map.</p>
                </div>

                <div class="status" id="status" role="status" aria-live="polite"></div>
            </section>

            <section class="panel map-panel">
                <div class="map-heading">
                    <div>
                        <h2>Review Branch Location</h2>
                        <p>Move the pin to the exact physical location of your pharmacy.</p>
                    </div>
                    <span class="map-provider">LIVE MAP</span>
                </div>

                <div id="map"></div>

                <div class="map-help">
                    <span>📍</span>
                    <span>Drag the marker, click anywhere on the map, or enter coordinates below. Review the selected position before saving.</span>
                </div>

                <div class="coordinates">
                    <div>
                        <label for="latitude">LATITUDE</label>
                        <input id="latitude" type="number" step="any" min="-90" max="90" placeholder="e.g. 23.8103">
                        <div class="coordinate-note">Valid range: -90 to 90</div>
                    </div>

                    <div>
                        <label for="longitude">LONGITUDE</label>
                        <input id="longitude" type="number" step="any" min="-180" max="180" placeholder="e.g. 90.4125">
                        <div class="coordinate-note">Valid range: -180 to 180</div>
                    </div>
                </div>

                <div class="review">
                    <label>
                        <input type="checkbox" id="reviewCheck">
                        <span>I have reviewed the map marker and coordinates. I confirm that this is the correct branch location.</span>
                    </label>
                </div>

                <button type="button" class="save" id="saveButton" disabled>Confirm &amp; Save Branch Location</button>
            </section>

        </div>

    @endif

</main>

<footer class="footer">
    MediFind · Map data © OpenStreetMap contributors
</footer>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

@if(!$branches->isEmpty())
<script>
(() => {
    'use strict';

    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    const branchSelect = document.getElementById('branchSelect');
    const addressBox = document.getElementById('branchAddress');
    const latitudeInput = document.getElementById('latitude');
    const longitudeInput = document.getElementById('longitude');
    const lookupButton = document.getElementById('lookupButton');
    const manualButton = document.getElementById('manualButton');
    const saveButton = document.getElementById('saveButton');
    const reviewCheck = document.getElementById('reviewCheck');
    const statusBox = document.getElementById('status');

    let marker = null;
    let selectedSource = 'manual';
    let hasCoordinates = false;

    function showStatus(message, type = 'info') {
        statusBox.textContent = message;
        statusBox.className = 'status ' + type;
    }

    function clearStatus() {
        statusBox.textContent = '';
        statusBox.className = 'status';
    }

    function validCoordinates(lat, lng) {
        return Number.isFinite(lat) &&
            Number.isFinite(lng) &&
            lat >= -90 && lat <= 90 &&
            lng >= -180 && lng <= 180;
    }

    function updateSaveState() {
        const latText = latitudeInput.value.trim();
        const lngText = longitudeInput.value.trim();

        const valid = latText !== '' &&
            lngText !== '' &&
            validCoordinates(Number(latText), Number(lngText));

        hasCoordinates = valid;
        saveButton.disabled = !(valid && reviewCheck.checked);
    }

    function resetReview() {
        reviewCheck.checked = false;
        updateSaveState();
    }

    // If the map library cannot load (for example, no internet), the page still
    // works: coordinates can be typed in, reviewed and saved without the map.
    const leafletReady = typeof window.L !== 'undefined';
    const noop = function () { return this; };
    const mapStub = { setView: noop, removeLayer: noop, on: noop, invalidateSize: noop, getZoom: () => 12 };

    const map = leafletReady
        ? L.map('map', {
            zoomControl: true,
            scrollWheelZoom: true
        }).setView([23.8103, 90.4125], 12)
        : mapStub;

    const pharmacyMarkerIcon = leafletReady
        ? L.icon({
            iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
            iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
            shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        })
        : null;

    const tileLayer = leafletReady
        ? L.tileLayer(
            'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
            {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank">OpenStreetMap</a> contributors'
            }
        ).addTo(map)
        : { on: noop };

    if (!leafletReady) {
        document.getElementById('map').innerHTML =
            '<p style="padding:16px;color:#7a5b00">The map could not load. You can still enter latitude and longitude below and save them.</p>';
    }

    function updateMarker(lat, lng) {
        if (!leafletReady) {
            return;
        }

        const position = [lat, lng];

        if (!marker) {
            marker = L.marker(position, {
                draggable: true,
                icon: pharmacyMarkerIcon
            }).addTo(map);

            marker.on('dragend', () => {
                const point = marker.getLatLng();

                latitudeInput.value = point.lat.toFixed(7);
                longitudeInput.value = point.lng.toFixed(7);

                selectedSource = 'manual';
                resetReview();

                showStatus(
                    'Marker moved. Review the new coordinates before saving.',
                    'info'
                );
            });
        } else {
            marker.setLatLng(position);
        }
    }

    function setCoordinates(latValue, lngValue, zoom = 17, moveMap = true) {
        const lat = Number(latValue);
        const lng = Number(lngValue);

        if (!validCoordinates(lat, lng)) {
            showStatus('Please enter valid latitude and longitude values.', 'error');
            return false;
        }

        latitudeInput.value = lat.toFixed(7);
        longitudeInput.value = lng.toFixed(7);

        updateMarker(lat, lng);

        if (moveMap) {
            map.setView([lat, lng], zoom, { animate: true });
        }

        updateSaveState();
        return true;
    }

    function loadSelectedBranch() {
        const option = branchSelect.selectedOptions[0];

        addressBox.textContent =
            option.dataset.address || 'No registered address available';

        clearStatus();
        resetReview();

        const lat = option.dataset.lat;
        const lng = option.dataset.lng;

        selectedSource = 'manual';

        if (lat !== '' && lng !== '' && lat !== undefined && lng !== undefined) {
            if (setCoordinates(lat, lng, 16)) {
                showStatus(
                    'Existing branch coordinates loaded. Review them before saving.',
                    'info'
                );
            }
        } else {
            latitudeInput.value = '';
            longitudeInput.value = '';

            if (marker) {
                map.removeLayer(marker);
                marker = null;
            }

            updateSaveState();
            map.setView([23.8103, 90.4125], 12);

            showStatus(
                'No saved coordinates. Find the address or enter coordinates manually.',
                'info'
            );
        }
    }

    function syncManualCoordinates(moveMap) {
        selectedSource = 'manual';
        resetReview();

        const latText = latitudeInput.value.trim();
        const lngText = longitudeInput.value.trim();

        if (latText === '' || lngText === '') {
            updateSaveState();
            return;
        }

        const lat = Number(latText);
        const lng = Number(lngText);

        if (!validCoordinates(lat, lng)) {
            updateSaveState();
            return;
        }

        updateMarker(lat, lng);

        if (moveMap) {
            map.setView([lat, lng], 17, { animate: true });
        }

        updateSaveState();
    }

    branchSelect.addEventListener('change', loadSelectedBranch);

    lookupButton.addEventListener('click', async () => {
        lookupButton.disabled = true;
        lookupButton.textContent = 'Searching...';

        showStatus('Searching for the branch address...', 'info');

        try {
            const response = await fetch(
                '{{ route('staff.address-validation.lookup') }}',
                {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({
                        branch_id: branchSelect.value
                    })
                }
            );

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Address lookup failed.');
            }

            const suggestion = data.suggestion;

            if (
                !suggestion ||
                !setCoordinates(suggestion.latitude, suggestion.longitude, 17)
            ) {
                throw new Error('The geocoding service returned invalid coordinates.');
            }

            selectedSource = 'nominatim';
            resetReview();

            const isApproximate =
                data.is_approximate === true ||
                data.match_type === 'simplified_address' ||
                suggestion.match_type === 'simplified_address';

            if (isApproximate) {
                showStatus(
                    'WARNING: Only an approximate area was found. The marker may not represent the exact pharmacy building. Move it to the correct branch location and review before saving.',
                    'error'
                );
            } else {
                showStatus(
                    'Address suggestion found. Please verify the marker and adjust it to the exact branch location before saving.',
                    'success'
                );
            }

        } catch (error) {
            selectedSource = 'manual';

            showStatus(
                error.message + ' You can enter coordinates manually or select a position on the map.',
                'error'
            );

        } finally {
            lookupButton.disabled = false;
            lookupButton.textContent = '⌕  Find Address Coordinates';
        }
    });

    manualButton.addEventListener('click', () => {
        selectedSource = 'manual';
        resetReview();
        latitudeInput.focus();

        showStatus(
            'Enter both coordinates, or click on the map to select the branch location.',
            'info'
        );
    });

    latitudeInput.addEventListener('input', () => syncManualCoordinates(false));
    longitudeInput.addEventListener('input', () => syncManualCoordinates(false));

    latitudeInput.addEventListener('change', () => syncManualCoordinates(true));
    longitudeInput.addEventListener('change', () => syncManualCoordinates(true));

    reviewCheck.addEventListener('change', updateSaveState);

    map.on('click', (event) => {
        selectedSource = 'manual';

        setCoordinates(
            event.latlng.lat,
            event.latlng.lng,
            map.getZoom(),
            false
        );

        resetReview();

        showStatus(
            'Map position selected. Review the marker and coordinates before saving.',
            'info'
        );
    });

    tileLayer.on('tileerror', () => {
        showStatus(
            'Map tiles could not load. Check your internet connection or map access. You can still enter coordinates manually.',
            'error'
        );
    });

    saveButton.addEventListener('click', async () => {
        updateSaveState();

        if (!reviewCheck.checked || !hasCoordinates) {
            showStatus(
                'Please review the location and enter valid coordinates first.',
                'error'
            );
            return;
        }

        if (!confirm('Save these reviewed coordinates for the selected branch?')) {
            return;
        }

        saveButton.disabled = true;
        saveButton.textContent = 'Saving...';

        try {
            const response = await fetch(
                '{{ route('staff.address-validation.save') }}',
                {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({
                        branch_id: branchSelect.value,
                        latitude: latitudeInput.value,
                        longitude: longitudeInput.value,
                        source: selectedSource
                    })
                }
            );

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Could not save branch location.');
            }

            const option = branchSelect.selectedOptions[0];

            option.dataset.lat = data.branch.latitude;
            option.dataset.lng = data.branch.longitude;

            reviewCheck.checked = false;

            showStatus(
                data.message || 'Branch location saved successfully.',
                'success'
            );

        } catch (error) {
            showStatus(error.message, 'error');

        } finally {
            saveButton.textContent = 'Confirm & Save Branch Location';
            updateSaveState();
        }
    });

    loadSelectedBranch();

    setTimeout(() => map.invalidateSize(true), 400);

    window.addEventListener('resize', () => map.invalidateSize());

})();
</script>
@endif

@include('partials.site-footer')
</body>
</html>
