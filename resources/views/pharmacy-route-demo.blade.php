<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediFind - Pharmacy Route Finder</title>

    <link rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f6fa;
            color: #172033;
        }

        header {
            background: #126b54;
            color: white;
            padding: 22px 30px;
        }

        header h1 { margin: 0 0 6px; }

        header a { color: #d7f3e8; }

        .container {
            max-width: 1200px;
            margin: 25px auto;
            padding: 0 18px;
        }

        .panel {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 18px;
            box-shadow: 0 2px 10px #0000000d;
        }

        .panel h2 { margin-top: 0; }

        .controls {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
        }

        select, button {
            padding: 12px;
            border-radius: 7px;
            border: 1px solid #ccd5df;
            font-size: 14px;
        }

        select { min-width: 280px; max-width: 100%; }

        .controls button {
            background: #126b54;
            color: white;
            border: none;
            cursor: pointer;
        }

        .controls button:hover { background: #0d503f; }

        .controls button:disabled {
            background: #8fb5a9;
            cursor: wait;
        }

        .layout {
            display: grid;
            grid-template-columns: 1fr 360px;
            gap: 18px;
            align-items: start;
        }

        .layout .panel { margin-bottom: 0; }

        #map {
            height: 560px;
            width: 100%;
            border-radius: 10px;
            z-index: 1;
        }

        #status {
            margin-top: 15px;
            padding: 12px;
            background: #f0f4f8;
            border-radius: 7px;
        }

        #status.warning {
            background: #fdecd3;
            color: #8a4b00;
        }

        .modes {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .mode {
            text-align: left;
            background: #f6f9fc;
            color: #172033;
            border: 2px solid #e1e7ee;
            border-radius: 10px;
            padding: 16px;
            cursor: pointer;
            font: inherit;
        }

        .mode:hover { border-color: #9cc9b9; }

        .mode.selected {
            border-color: #126b54;
            background: #edf7f3;
        }

        .mode.unavailable {
            cursor: default;
            opacity: 0.75;
        }

        .mode-head {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: bold;
        }

        .mode-line {
            display: inline-block;
            width: 26px;
            height: 0;
            border-top: 4px solid;
        }

        .mode-time {
            font-size: 26px;
            font-weight: bold;
            color: #126b54;
            margin: 10px 0 2px;
        }

        .mode-distance { color: #4b5668; }

        .mode-note {
            font-size: 13px;
            margin-top: 8px;
            color: #4b5668;
        }

        .mode-note a { color: #126b54; }

        .hint {
            font-size: 13px;
            color: #4b5668;
            margin: 14px 0 0;
        }

        #pharmacyInfo { margin-top: 18px; }

        #mapLinks a {
            display: inline-block;
            margin: 8px 18px 0 0;
        }

        a { color: #126b54; }

        @media (max-width: 960px) {
            .layout { grid-template-columns: 1fr; }
            .modes { grid-template-columns: repeat(3, 1fr); }
            #map { height: 420px; }
        }

        @media (max-width: 760px) {
            .modes { grid-template-columns: 1fr; }
            #map { height: 380px; }
            select { min-width: 0; width: 100%; }
        }
    </style>
</head>

<body>

<header>
    <h1>MediFind</h1>
    <div>Pharmacy Location &amp; Route Finder &middot;
        <a href="{{ route('pharmacy-map') }}">Pharmacy Map</a> &middot;
        <a href="{{ route('directory.index') }}">Pharmacy Directory</a></div>
</header>

<div class="container">

    <div class="panel">
        <h2>Find a Pharmacy</h2>
        <p>Select a pharmacy, then set your starting point with
            <b>Use My Location</b> or by clicking on the map.</p>

        <div class="controls">
            <select id="pharmacySelect" aria-label="Pharmacy">
                <option value="">Loading pharmacies...</option>
            </select>

            <button type="button" id="locationButton" onclick="useMyLocation()">
                Use My Location
            </button>

            <button type="button" id="routeButton" onclick="calculateRoute()">
                Find Route
            </button>
        </div>

        <div id="status" role="status">Loading pharmacy locations...</div>
    </div>

    <div class="layout">

    <div class="panel">
        <h2>Pharmacy Map</h2>
        <div id="map"></div>
    </div>

    <div class="panel">
        <h2>Travel Time &amp; Distance</h2>

        <div class="modes" id="modeCards"></div>

        <p class="hint">
            Estimated by OpenRouteService for the selected starting point.
            Car times do not include live traffic. Select an option to show
            its route on the map.
        </p>

        <div id="pharmacyInfo">
            Select a pharmacy to view its details.
        </div>

        <div id="mapLinks"></div>
    </div>

    </div>

</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    // Travel modes calculated with OpenRouteService.
    const MODES = [
        {
            id: 'driving',
            label: 'Car',
            icon: '\u{1F697}',
            color: '#1769d2',
            dashArray: null,
            osmEngine: 'fossgis_osrm_car',
            googleMode: 'driving'
        },
        {
            id: 'cycling',
            label: 'Bicycle',
            icon: '\u{1F6B2}',
            color: '#1f8a4c',
            dashArray: null,
            osmEngine: 'fossgis_osrm_bike',
            googleMode: 'bicycling'
        },
        {
            id: 'walking',
            label: 'Walking',
            icon: '\u{1F6B6}',
            color: '#d97706',
            dashArray: '8 8',
            osmEngine: 'fossgis_osrm_foot',
            googleMode: 'walking'
        }
    ];

    const map = L.map('map').setView([23.7373, 90.3962], 14);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution:
            '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors' +
            ' | Routes &copy; <a href="https://openrouteservice.org/">openrouteservice.org</a> by HeiGIT'
    }).addTo(map);

    let pharmacies = [];
    let markers = [];
    let routeLayer = null;
    let originMarker = null;

    // No default origin: the route is only calculated after the
    // customer shares their location or clicks on the map.
    let origin = null;

    // Results of the latest search, one entry per travel mode:
    // { state: 'idle' | 'loading' | 'ok' | 'failed', data: {...} }
    let results = {};
    let selectedMode = 'driving';

    // Ignore answers from an older search after a new one starts.
    let searchId = 0;

    function escapeHtml(value) {
        const element = document.createElement('div');
        element.textContent = value == null ? '' : String(value);
        return element.innerHTML;
    }

    function setStatus(message, isWarning) {
        const status = document.getElementById('status');
        status.textContent = message;
        status.classList.toggle('warning', Boolean(isWarning));
    }

    function formatDistance(meters) {
        if (meters < 1000) {
            return Math.max(10, Math.round(meters / 10) * 10) + ' m';
        }

        const km = meters / 1000;
        return (km >= 100 ? Math.round(km) : km.toFixed(1)) + ' km';
    }

    function formatDuration(seconds) {
        const minutes = Math.round(seconds / 60);

        if (minutes < 1) return 'Under 1 min';
        if (minutes < 60) return minutes + ' min';

        const hours = Math.floor(minutes / 60);
        const rest = minutes % 60;

        return hours + ' h' + (rest ? ' ' + rest + ' min' : '');
    }

    function getMode(id) {
        return MODES.find(mode => mode.id === id);
    }

    function getSelectedPharmacy() {
        const id = document.getElementById('pharmacySelect').value;

        return pharmacies.find(
            branch => String(branch.branch_id) === String(id)
        );
    }

    // External map links, so customers can always get directions.
    function externalLinks(branch, mode) {
        const destination = branch.latitude + ',' + branch.longitude;
        const from = origin ? origin.lat + ',' + origin.lng : '';

        return {
            pharmacyMap: 'https://www.openstreetmap.org/?mlat=' +
                branch.latitude + '&mlon=' + branch.longitude +
                '#map=17/' + branch.latitude + '/' + branch.longitude,
            osmDirections: 'https://www.openstreetmap.org/directions?engine=' +
                mode.osmEngine + '&route=' + from + ';' + destination,
            googleMaps: 'https://www.google.com/maps/dir/?api=1' +
                (from ? '&origin=' + from : '') +
                '&destination=' + destination +
                '&travelmode=' + mode.googleMode
        };
    }

    function renderModeCards() {
        const container = document.getElementById('modeCards');
        const branch = getSelectedPharmacy();
        container.innerHTML = '';

        MODES.forEach(mode => {
            const result = results[mode.id] || { state: 'idle' };
            const card = document.createElement('button');
            card.type = 'button';
            card.className = 'mode';
            card.dataset.mode = mode.id;

            if (mode.id === selectedMode && result.state === 'ok') {
                card.classList.add('selected');
            }

            if (result.state === 'failed') {
                card.classList.add('unavailable');
            }

            const line = '<span class="mode-line" style="border-top-color:' +
                mode.color + (mode.dashArray ? ';border-top-style:dashed' : '') +
                '"></span>';

            let body = '';

            if (result.state === 'ok') {
                body =
                    '<div class="mode-time">' + formatDuration(result.data.duration_seconds) + '</div>' +
                    '<div class="mode-distance">' + formatDistance(result.data.distance_meters) + '</div>' +
                    '<div class="mode-note">' +
                    (mode.id === selectedMode ? 'Shown on map' : 'Show on map') +
                    '</div>';
            } else if (result.state === 'loading') {
                body =
                    '<div class="mode-time">...</div>' +
                    '<div class="mode-distance">Calculating</div>';
            } else if (result.state === 'failed') {
                const links = branch ? externalLinks(branch, mode) : null;

                body =
                    '<div class="mode-time">--</div>' +
                    '<div class="mode-distance">Not available right now</div>' +
                    (links
                        ? '<div class="mode-note"><a target="_blank" rel="noopener" href="' +
                          escapeHtml(links.googleMaps) + '">Check in Google Maps</a></div>'
                        : '');
            } else {
                body =
                    '<div class="mode-time">--</div>' +
                    '<div class="mode-distance">Set a starting point</div>';
            }

            card.innerHTML =
                '<div class="mode-head"><span aria-hidden="true">' + mode.icon + '</span> ' +
                escapeHtml(mode.label) + ' ' + line + '</div>' + body;

            card.addEventListener('click', event => {
                // Let the Google Maps link inside a card open normally.
                if (event.target.closest('a')) return;

                if (result.state === 'ok') {
                    selectMode(mode.id);
                }
            });

            container.appendChild(card);
        });
    }

    function renderLinks() {
        const branch = getSelectedPharmacy();
        const element = document.getElementById('mapLinks');

        if (!branch) {
            element.innerHTML = '';
            return;
        }

        const mode = getMode(selectedMode);
        const links = externalLinks(branch, mode);

        let html =
            '<a target="_blank" rel="noopener" href="' + escapeHtml(links.pharmacyMap) +
            '">Open Pharmacy Map</a>';

        if (origin) {
            html +=
                '<a target="_blank" rel="noopener" href="' + escapeHtml(links.osmDirections) +
                '">Open External Directions (' + escapeHtml(mode.label) + ')</a>' +
                '<a target="_blank" rel="noopener" href="' + escapeHtml(links.googleMaps) +
                '">Open in Google Maps</a>';
        }

        element.innerHTML = html;
    }

    function showPharmacy(branch) {
        if (!branch) return;

        map.setView([branch.latitude, branch.longitude], 15);

        let html =
            '<b>' + escapeHtml(branch.pharmacy_name) + '</b> &middot; ' +
            escapeHtml(branch.branch_name) + '<br>' +
            escapeHtml(branch.address);

        if (branch.contact_phone) {
            html += '<br>Phone: <a href="tel:' + escapeHtml(branch.contact_phone) + '">' +
                escapeHtml(branch.contact_phone) + '</a>';
        }

        document.getElementById('pharmacyInfo').innerHTML = html;

        renderLinks();
    }

    function clearRoute() {
        if (routeLayer) {
            map.removeLayer(routeLayer);
            routeLayer = null;
        }
    }

    function resetResults() {
        searchId++;
        results = {};
        document.getElementById('routeButton').disabled = false;
        clearRoute();
        renderModeCards();
        renderLinks();
    }

    function drawRoute(modeId, fitMap) {
        clearRoute();

        const result = results[modeId];
        if (!result || result.state !== 'ok') return;

        const mode = getMode(modeId);

        routeLayer = L.geoJSON(result.data.geometry, {
            style: {
                color: mode.color,
                weight: 5,
                opacity: 0.9,
                dashArray: mode.dashArray
            }
        }).addTo(map);

        if (fitMap) {
            map.fitBounds(routeLayer.getBounds(), { padding: [40, 40] });
        }
    }

    function selectMode(modeId) {
        selectedMode = modeId;
        drawRoute(modeId, true);
        renderModeCards();
        renderLinks();
    }

    async function loadPharmacies() {
        try {
            const response = await fetch('/api/pharmacies/map', {
                headers: { 'Accept': 'application/json' }
            });
            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error('Could not load pharmacies.');
            }

            pharmacies = data.branches;

            const select = document.getElementById('pharmacySelect');
            select.innerHTML = '<option value="">Select Pharmacy</option>';

            pharmacies.forEach(branch => {
                const option = document.createElement('option');
                option.value = branch.branch_id;
                option.textContent =
                    branch.pharmacy_name + ' - ' + branch.branch_name;

                select.appendChild(option);

                const marker = L.marker([
                    branch.latitude,
                    branch.longitude
                ]).addTo(map);

                marker.bindPopup(
                    '<b>' + escapeHtml(branch.pharmacy_name) +
                    '</b><br>' + escapeHtml(branch.branch_name) +
                    '<br>' + escapeHtml(branch.address)
                );

                // Clicking a pharmacy pin selects it in the list.
                marker.on('click', () => {
                    select.value = branch.branch_id;
                    resetResults();
                    showPharmacy(branch);
                });

                markers.push(marker);
            });

            if (pharmacies.length === 0) {
                setStatus('No pharmacies with a location are available yet.', true);
                renderModeCards();
                return;
            }

            const bounds = L.featureGroup(markers).getBounds();
            map.fitBounds(bounds, { padding: [40, 40] });

            // Opened from the Pharmacy Map with ?branch=ID:
            // preselect that branch, otherwise the first one.
            const requestedId = new URLSearchParams(window.location.search).get('branch');
            const requested = pharmacies.find(
                branch => String(branch.branch_id) === String(requestedId)
            );
            const initial = requested || pharmacies[0];

            select.value = initial.branch_id;
            showPharmacy(initial);
            renderModeCards();

            setStatus(
                pharmacies.length + ' pharmacies loaded. Set your starting point, then click Find Route.'
            );

        } catch (error) {
            setStatus('Unable to load pharmacies: ' + error.message, true);
            renderModeCards();
        }
    }

    document.getElementById('pharmacySelect')
        .addEventListener('change', function () {
            resetResults();
            showPharmacy(getSelectedPharmacy());
        });

    function useMyLocation() {
        if (!navigator.geolocation) {
            setStatus('Geolocation is not supported by this browser. Click on the map to choose your starting point.', true);
            return;
        }

        setStatus('Requesting your location...');

        navigator.geolocation.getCurrentPosition(
            position => {
                setOrigin(
                    position.coords.latitude,
                    position.coords.longitude,
                    'Your Location'
                );

                map.setView([origin.lat, origin.lng], 14);

                setStatus('Your location detected. Click Find Route.');
            },
            () => {
                setStatus(
                    'Location permission unavailable. Click on the map to choose your starting point.',
                    true
                );
            },
            { enableHighAccuracy: true, timeout: 15000 }
        );
    }

    function setOrigin(lat, lng, label) {
        origin = { lat: lat, lng: lng };

        resetResults();

        if (originMarker) map.removeLayer(originMarker);

        originMarker = L.circleMarker([lat, lng], {
            radius: 9,
            color: '#ffffff',
            weight: 3,
            fillColor: '#1769d2',
            fillOpacity: 1
        }).addTo(map).bindPopup(label);

        originMarker.openPopup();
    }

    // Customers can also pick their starting point on the map.
    map.on('click', function (event) {
        setOrigin(
            event.latlng.lat,
            event.latlng.lng,
            'Starting Point'
        );

        setStatus('Starting point selected. Click Find Route.');
    });

    async function fetchModeRoute(branch, mode, currentSearch) {
        const url = '/api/pharmacies/' + encodeURIComponent(branch.branch_id) +
            '/route?origin_lat=' + encodeURIComponent(origin.lat) +
            '&origin_lng=' + encodeURIComponent(origin.lng) +
            '&mode=' + encodeURIComponent(mode.id);

        let result;

        try {
            const response = await fetch(url, {
                headers: { 'Accept': 'application/json' }
            });

            const data = await response.json();

            result = data.success
                ? { state: 'ok', data: data }
                : { state: 'failed', data: data };

        } catch (error) {
            // Network error: treat it like an unavailable provider.
            result = { state: 'failed', data: {} };
        }

        if (currentSearch !== searchId) return null;

        results[mode.id] = result;
        renderModeCards();

        return result;
    }

    async function calculateRoute() {
        const branch = getSelectedPharmacy();

        if (!branch) {
            setStatus('Please select a pharmacy first.', true);
            return;
        }

        if (!origin) {
            setStatus(
                'Please click Use My Location or click on the map to set your starting point.',
                true
            );
            return;
        }

        resetResults();
        showPharmacy(branch);

        const currentSearch = searchId;
        const button = document.getElementById('routeButton');
        button.disabled = true;

        MODES.forEach(mode => {
            results[mode.id] = { state: 'loading' };
        });
        renderModeCards();

        setStatus('Calculating travel time by car, bicycle and walking...');

        const finished = await Promise.all(
            MODES.map(mode => fetchModeRoute(branch, mode, currentSearch))
        );

        if (currentSearch !== searchId) return;

        button.disabled = false;

        const available = MODES.filter((mode, index) =>
            finished[index] && finished[index].state === 'ok'
        );

        if (available.length === 0) {
            showFallback();
            return;
        }

        // Show the car route first, or the first option that worked.
        const preferred = available.find(mode => mode.id === selectedMode) || available[0];
        selectMode(preferred.id);

        if (available.length === MODES.length) {
            setStatus('Route calculated for car, bicycle and walking.');
        } else {
            const missing = MODES
                .filter(mode => !available.includes(mode))
                .map(mode => mode.label.toLowerCase())
                .join(' and ');

            const plural = MODES.length - available.length > 1;

            setStatus(
                'Route calculated. The ' + missing +
                (plural ? ' routes are' : ' route is') +
                ' not available right now; use Google Maps for ' +
                (plural ? 'them.' : 'it.'),
                true
            );
        }
    }

    function showFallback() {
        const branch = getSelectedPharmacy();

        clearRoute();

        setStatus(
            'Route service is unavailable right now. The pharmacy location is still shown on the map. ' +
            'Use the links below to open an external map for directions.',
            true
        );

        if (branch) {
            showPharmacy(branch);
        }
    }

    renderModeCards();
    loadPharmacies();
</script>

</body>
</html>
