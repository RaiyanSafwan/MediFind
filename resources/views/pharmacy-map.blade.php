<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediFind - Pharmacy Map</title>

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

        .layout {
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 18px;
        }

        #map {
            height: 600px;
            width: 100%;
            border-radius: 10px;
            z-index: 1;
        }

        .toolbar {
            display: grid;
            gap: 10px;
            margin-bottom: 12px;
        }

        .toolbar input,
        .toolbar select,
        .toolbar button {
            padding: 11px;
            border-radius: 7px;
            border: 1px solid #ccd5df;
            font-size: 14px;
            width: 100%;
            box-sizing: border-box;
        }

        .toolbar .row {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 10px;
        }

        .toolbar button {
            background: #126b54;
            color: white;
            border: none;
            cursor: pointer;
            width: auto;
            white-space: nowrap;
        }

        .toolbar button:hover { background: #0d503f; }

        #status {
            padding: 12px;
            background: #f0f4f8;
            border-radius: 7px;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .legend {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            margin-top: 12px;
            font-size: 14px;
        }

        .legend span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        #branchList {
            list-style: none;
            margin: 0;
            padding: 0;
            max-height: 430px;
            overflow-y: auto;
        }

        #branchList li {
            border: 1px solid #e1e7ee;
            border-radius: 9px;
            padding: 12px;
            margin-bottom: 10px;
            cursor: pointer;
        }

        #branchList li:hover,
        #branchList li:focus { border-color: #126b54; outline: none; }

        #branchList li.selected {
            border-color: #126b54;
            background: #edf7f3;
        }

        #branchList li.unverified { border-left: 5px solid #d97706; }
        #branchList li.verified { border-left: 5px solid #1f8a4c; }

        #branchList li.empty {
            cursor: default;
            border-left: 1px solid #e1e7ee;
            color: #4b5668;
        }

        .name { font-weight: bold; }
        .address { font-size: 13px; color: #4b5668; margin: 4px 0 8px; }

        .distance {
            float: right;
            font-size: 13px;
            font-weight: bold;
            color: #126b54;
        }

        .badge {
            display: inline-block;
            font-size: 12px;
            font-weight: bold;
            padding: 3px 8px;
            border-radius: 20px;
        }

        .badge.verified { background: #dcf3e5; color: #1f6b3d; }
        .badge.unverified { background: #fdecd3; color: #8a4b00; }

        .popup-warning {
            background: #fdecd3;
            color: #8a4b00;
            padding: 8px;
            border-radius: 6px;
            margin: 8px 0;
            font-size: 13px;
        }

        .popup-verified {
            margin: 8px 0;
            font-size: 13px;
            color: #1f6b3d;
        }

        .popup-links a {
            display: block;
            margin-top: 4px;
            color: #126b54;
        }

        .pin { background: transparent; border: none; }

        a { color: #126b54; }

        @media (max-width: 860px) {
            .layout { grid-template-columns: 1fr; }
            #map { height: 420px; }
            #branchList { max-height: none; }
        }
    </style>
</head>

<body>

<header>
    <h1>MediFind</h1>
    <div>
        Pharmacy Map &middot;
        <a href="{{ route('pharmacy-route') }}">Route Finder</a> &middot;
        <a href="{{ route('directory.index') }}">Pharmacy Directory</a>
    </div>
</header>

<div class="container">

    <div class="panel">
        <h2 style="margin-top:0">Participating Pharmacy Branches</h2>
        <p style="margin-bottom:0">
            Select a branch from the list or the map to see its location
            and get directions. Use <b>Near me</b> to sort branches by
            distance from you.
        </p>

        <div class="legend" aria-label="Map legend">
            <span><span id="legendVerified"></span> Location verified</span>
            <span><span id="legendUnverified"></span> Location not yet verified</span>
        </div>
    </div>

    <div class="layout">
        <div class="panel">
            <div class="toolbar">
                <input type="search" id="searchInput"
                    placeholder="Search pharmacy, branch or area"
                    aria-label="Search pharmacy, branch or area">

                <div class="row">
                    <select id="verificationFilter" aria-label="Location status">
                        <option value="all">All branches</option>
                        <option value="verified">Verified locations only</option>
                        <option value="unverified">Not yet verified only</option>
                    </select>

                    <button type="button" id="nearMeButton">Near me</button>
                </div>
            </div>

            <div id="status" role="status">Loading pharmacy branches...</div>
            <ul id="branchList"></ul>
        </div>

        <div class="panel">
            <div id="map"></div>
        </div>
    </div>

</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    const ROUTE_FINDER_URL = @json(route('pharmacy-route'));

    const map = L.map('map').setView([23.7808, 90.4000], 12);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution:
            '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    let branches = [];
    const markers = {};
    let selectedId = null;
    let userLocation = null;
    let userMarker = null;

    // Pin icons: verified = green with a tick, unverified = orange with "!".
    // Shape and symbol differ too, so the status is not shown by colour alone.
    function pinSvg(verified, size) {
        const color = verified ? '#1f8a4c' : '#d97706';
        const symbol = verified
            ? '<path d="M8 12.5l3 3 5-6" fill="none" stroke="white" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>'
            : '<text x="12" y="16.5" text-anchor="middle" font-size="11" font-weight="bold" fill="white" font-family="Arial">!</text>';
        const dash = verified ? '' : ' stroke-dasharray="3 2"';

        return '<svg width="' + size + '" height="' + Math.round(size * 1.33) +
            '" viewBox="0 0 24 32" xmlns="http://www.w3.org/2000/svg">' +
            '<path d="M12 31s10-11.2 10-19A10 10 0 0 0 2 12c0 7.8 10 19 10 19z" fill="' +
            color + '" stroke="#ffffff" stroke-width="1.5"' + dash + '/>' +
            symbol + '</svg>';
    }

    function pinIcon(verified) {
        return L.divIcon({
            className: 'pin',
            html: pinSvg(verified, 30),
            iconSize: [30, 40],
            iconAnchor: [15, 40],
            popupAnchor: [0, -36]
        });
    }

    document.getElementById('legendVerified').innerHTML = pinSvg(true, 16);
    document.getElementById('legendUnverified').innerHTML = pinSvg(false, 16);

    function escapeHtml(value) {
        const element = document.createElement('div');
        element.textContent = value == null ? '' : String(value);
        return element.innerHTML;
    }

    function setStatus(message) {
        document.getElementById('status').textContent = message;
    }

    function formatDate(isoDate) {
        const date = new Date(isoDate);

        if (isNaN(date.getTime())) return null;

        return date.toLocaleDateString('en-GB', {
            day: 'numeric',
            month: 'short',
            year: 'numeric'
        });
    }

    // Straight-line (great-circle) distance in km between two points.
    function distanceKm(lat1, lng1, lat2, lng2) {
        const toRad = degrees => degrees * Math.PI / 180;
        const dLat = toRad(lat2 - lat1);
        const dLng = toRad(lng2 - lng1);
        const a = Math.sin(dLat / 2) ** 2 +
            Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLng / 2) ** 2;

        return 6371 * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    }

    function formatKm(km) {
        return km < 1 ? Math.round(km * 1000) + ' m' : km.toFixed(1) + ' km';
    }

    function directionLinks(branch) {
        const lat = branch.latitude;
        const lng = branch.longitude;

        return {
            routeFinder: ROUTE_FINDER_URL + '?branch=' + encodeURIComponent(branch.branch_id),
            googleMaps: 'https://www.google.com/maps/dir/?api=1&destination=' + lat + ',' + lng,
            openStreetMap: 'https://www.openstreetmap.org/?mlat=' + lat + '&mlon=' + lng + '#map=17/' + lat + '/' + lng
        };
    }

    function phoneHtml(phone) {
        return '<a href="tel:' + escapeHtml(phone) + '">' + escapeHtml(phone) + '</a>';
    }

    function popupHtml(branch) {
        const links = directionLinks(branch);

        let html = '<b>' + escapeHtml(branch.pharmacy_name) + '</b><br>' +
            escapeHtml(branch.branch_name) + '<br>' +
            '<small>' + escapeHtml(branch.address) + '</small>';

        if (branch.contact_phone) {
            html += '<br><small>Phone: ' + phoneHtml(branch.contact_phone) + '</small>';
        }

        if (branch.verified) {
            const verifiedOn = branch.verified_at ? formatDate(branch.verified_at) : null;

            html += '<div class="popup-verified"><span class="badge verified">&#10003; Location verified</span>' +
                (verifiedOn ? ' on ' + escapeHtml(verifiedOn) : '') + '</div>';
        } else {
            html += '<div class="popup-warning"><b>&#9888; Location not yet verified.</b> ' +
                'The pin may be approximate. Please confirm with the pharmacy before visiting.</div>';
        }

        html += '<div class="popup-links">' +
            '<a href="' + escapeHtml(links.routeFinder) + '">Route, travel time &amp; distance (MediFind)</a>' +
            '<a target="_blank" rel="noopener" href="' + escapeHtml(links.googleMaps) + '">Directions in Google Maps</a>' +
            '<a target="_blank" rel="noopener" href="' + escapeHtml(links.openStreetMap) + '">View on OpenStreetMap</a>' +
            '</div>';

        return html;
    }

    function matchesFilters(branch) {
        const query = document.getElementById('searchInput').value.trim().toLowerCase();
        const status = document.getElementById('verificationFilter').value;

        if (status === 'verified' && !branch.verified) return false;
        if (status === 'unverified' && branch.verified) return false;

        if (query === '') return true;

        return [branch.pharmacy_name, branch.branch_name, branch.address]
            .some(text => String(text || '').toLowerCase().includes(query));
    }

    function visibleBranches() {
        const list = branches.filter(matchesFilters);

        if (userLocation) {
            return list.sort((a, b) => a.distance - b.distance);
        }

        // Verified branches first, then by pharmacy name.
        return list.sort((a, b) =>
            (Number(b.verified) - Number(a.verified)) ||
            String(a.pharmacy_name).localeCompare(String(b.pharmacy_name))
        );
    }

    // Keep the selected branch in the address bar so the page can be shared.
    function rememberSelection(branchId) {
        const url = new URL(window.location.href);

        if (branchId === null) {
            url.searchParams.delete('branch');
        } else {
            url.searchParams.set('branch', branchId);
        }

        window.history.replaceState(null, '', url);
    }

    function selectBranch(branchId, moveMap) {
        const branch = branches.find(item => item.branch_id === branchId);
        if (!branch) return;

        selectedId = branchId;

        document.querySelectorAll('#branchList li[data-id]').forEach(item => {
            item.classList.toggle('selected', Number(item.dataset.id) === branchId);
        });

        const marker = markers[branchId];

        if (!map.hasLayer(marker)) {
            marker.addTo(map);
        }

        if (moveMap) {
            map.setView([branch.latitude, branch.longitude], 16);
        }

        marker.openPopup();
        rememberSelection(branchId);
    }

    function render() {
        const visible = visibleBranches();
        const visibleIds = new Set(visible.map(branch => branch.branch_id));

        // Show only the pins that match the search and filter.
        branches.forEach(branch => {
            const marker = markers[branch.branch_id];
            const shouldShow = visibleIds.has(branch.branch_id);

            if (shouldShow && !map.hasLayer(marker)) marker.addTo(map);
            if (!shouldShow && map.hasLayer(marker)) map.removeLayer(marker);
        });

        const list = document.getElementById('branchList');
        list.innerHTML = '';

        if (visible.length === 0) {
            const empty = document.createElement('li');
            empty.className = 'empty';
            empty.textContent = 'No pharmacy branches match your search.';
            list.appendChild(empty);
        }

        visible.forEach(branch => {
            const item = document.createElement('li');
            item.dataset.id = branch.branch_id;
            item.tabIndex = 0;
            item.className = branch.verified ? 'verified' : 'unverified';

            if (branch.branch_id === selectedId) {
                item.classList.add('selected');
            }

            item.innerHTML =
                (userLocation
                    ? '<span class="distance">' + formatKm(branch.distance) + '</span>'
                    : '') +
                '<div class="name">' + escapeHtml(branch.pharmacy_name) + '</div>' +
                '<div>' + escapeHtml(branch.branch_name) + '</div>' +
                '<div class="address">' + escapeHtml(branch.address) +
                (branch.contact_phone ? '<br>Phone: ' + phoneHtml(branch.contact_phone) : '') +
                '</div>' +
                (branch.verified
                    ? '<span class="badge verified">&#10003; Location verified</span>'
                    : '<span class="badge unverified">&#9888; Location not yet verified</span>');

            item.addEventListener('click', event => {
                // Let the phone link work without moving the map.
                if (event.target.closest('a')) return;
                selectBranch(branch.branch_id, true);
            });

            item.addEventListener('keydown', event => {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    selectBranch(branch.branch_id, true);
                }
            });

            list.appendChild(item);
        });

        const verifiedCount = visible.filter(branch => branch.verified).length;
        const total = branches.length;

        setStatus(
            (visible.length === total
                ? total + ' branches'
                : 'Showing ' + visible.length + ' of ' + total + ' branches') +
            ': ' + verifiedCount + ' verified, ' +
            (visible.length - verifiedCount) + ' not yet verified.' +
            (userLocation ? ' Sorted by straight-line distance from you.' : '')
        );
    }

    function useMyLocation() {
        if (!navigator.geolocation) {
            setStatus('Your browser does not support location. You can still search the list.');
            return;
        }

        setStatus('Requesting your location...');

        navigator.geolocation.getCurrentPosition(
            position => {
                userLocation = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };

                branches.forEach(branch => {
                    branch.distance = distanceKm(
                        userLocation.lat, userLocation.lng,
                        branch.latitude, branch.longitude
                    );
                });

                if (userMarker) map.removeLayer(userMarker);

                userMarker = L.circleMarker([userLocation.lat, userLocation.lng], {
                    radius: 9,
                    color: '#ffffff',
                    weight: 3,
                    fillColor: '#1769d2',
                    fillOpacity: 1
                }).addTo(map).bindPopup('Your location');

                render();

                const nearest = visibleBranches()[0];

                if (nearest) {
                    map.fitBounds(
                        L.featureGroup([userMarker, markers[nearest.branch_id]]).getBounds(),
                        { padding: [60, 60], maxZoom: 16 }
                    );
                }
            },
            () => {
                setStatus('Location permission unavailable. You can still search the list.');
            },
            { enableHighAccuracy: true, timeout: 15000 }
        );
    }

    async function loadBranches() {
        try {
            const response = await fetch('/api/pharmacies/map', {
                headers: { 'Accept': 'application/json' }
            });
            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error('Could not load pharmacy branches.');
            }

            branches = data.branches;

            if (branches.length === 0) {
                setStatus('No participating pharmacy branches have a location yet.');
                return;
            }

            branches.forEach(branch => {
                const marker = L.marker([branch.latitude, branch.longitude], {
                    icon: pinIcon(branch.verified),
                    title: branch.pharmacy_name + ' - ' + branch.branch_name +
                        (branch.verified ? '' : ' (location not verified)')
                }).addTo(map);

                marker.bindPopup(popupHtml(branch));
                marker.on('click', () => selectBranch(branch.branch_id, false));

                markers[branch.branch_id] = marker;
            });

            render();

            const bounds = L.featureGroup(Object.values(markers)).getBounds();
            map.fitBounds(bounds, { padding: [40, 40], maxZoom: 15 });

            // Opened with ?branch=ID (for example a shared link).
            const requestedId = Number(new URLSearchParams(window.location.search).get('branch'));

            if (requestedId && markers[requestedId]) {
                selectBranch(requestedId, true);
            }

        } catch (error) {
            setStatus('Unable to load pharmacy branches: ' + error.message);
        }
    }

    document.getElementById('searchInput').addEventListener('input', render);
    document.getElementById('verificationFilter').addEventListener('change', render);
    document.getElementById('nearMeButton').addEventListener('click', useMyLocation);

    loadBranches();
</script>

</body>
</html>
