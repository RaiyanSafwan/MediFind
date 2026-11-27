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
            grid-template-columns: 340px 1fr;
            gap: 18px;
        }

        #map {
            height: 560px;
            width: 100%;
            border-radius: 10px;
            z-index: 1;
        }

        #status {
            padding: 12px;
            background: #f0f4f8;
            border-radius: 7px;
            margin-bottom: 12px;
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
            max-height: 470px;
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

        .name { font-weight: bold; }
        .address { font-size: 13px; color: #4b5668; margin: 4px 0 8px; }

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

        .popup-links a {
            display: block;
            margin-top: 4px;
            color: #126b54;
        }

        .pin { background: transparent; border: none; }

        @media (max-width: 800px) {
            .layout { grid-template-columns: 1fr; }
            #map { height: 400px; }
            #branchList { max-height: none; }
        }
    </style>
</head>

<body>

<header>
    <h1>MediFind</h1>
    <div>
        Pharmacy Map &middot;
        <a href="{{ route('pharmacy-route') }}">Route Finder</a>
    </div>
</header>

<div class="container">

    <div class="panel">
        <h2 style="margin-top:0">Participating Pharmacy Branches</h2>
        <p style="margin-bottom:0">
            Select a branch from the list or the map to see its location
            and get directions.
        </p>

        <div class="legend" aria-label="Map legend">
            <span><span id="legendVerified"></span> Location verified</span>
            <span><span id="legendUnverified"></span> Location not yet verified</span>
        </div>
    </div>

    <div class="layout">
        <div class="panel">
            <div id="status">Loading pharmacy branches...</div>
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

    function directionLinks(branch) {
        const lat = branch.latitude;
        const lng = branch.longitude;

        return {
            routeFinder: ROUTE_FINDER_URL + '?branch=' + encodeURIComponent(branch.branch_id),
            googleMaps: 'https://www.google.com/maps/dir/?api=1&destination=' + lat + ',' + lng,
            openStreetMap: 'https://www.openstreetmap.org/?mlat=' + lat + '&mlon=' + lng + '#map=17/' + lat + '/' + lng
        };
    }

    function popupHtml(branch) {
        const links = directionLinks(branch);

        let html = '<b>' + escapeHtml(branch.pharmacy_name) + '</b><br>' +
            escapeHtml(branch.branch_name) + '<br>' +
            '<small>' + escapeHtml(branch.address) + '</small>';

        if (branch.contact_phone) {
            html += '<br><small>Phone: ' + escapeHtml(branch.contact_phone) + '</small>';
        }

        if (branch.verified) {
            html += '<div><span class="badge verified">&#10003; Location verified</span></div>';
        } else {
            html += '<div class="popup-warning"><b>&#9888; Location not yet verified.</b> ' +
                'The pin may be approximate. Please confirm with the pharmacy before visiting.</div>';
        }

        html += '<div class="popup-links">' +
            '<a href="' + escapeHtml(links.routeFinder) + '">Find route in MediFind</a>' +
            '<a target="_blank" rel="noopener" href="' + escapeHtml(links.googleMaps) + '">Directions in Google Maps</a>' +
            '<a target="_blank" rel="noopener" href="' + escapeHtml(links.openStreetMap) + '">View on OpenStreetMap</a>' +
            '</div>';

        return html;
    }

    function selectBranch(branchId, moveMap) {
        const branch = branches.find(item => item.branch_id === branchId);
        if (!branch) return;

        document.querySelectorAll('#branchList li').forEach(item => {
            item.classList.toggle('selected', Number(item.dataset.id) === branchId);
        });

        const marker = markers[branchId];

        if (moveMap) {
            map.setView([branch.latitude, branch.longitude], 16);
        }

        marker.openPopup();
    }

    function renderList() {
        const list = document.getElementById('branchList');
        list.innerHTML = '';

        branches.forEach(branch => {
            const item = document.createElement('li');
            item.dataset.id = branch.branch_id;
            item.tabIndex = 0;
            item.className = branch.verified ? 'verified' : 'unverified';

            item.innerHTML =
                '<div class="name">' + escapeHtml(branch.pharmacy_name) + '</div>' +
                '<div>' + escapeHtml(branch.branch_name) + '</div>' +
                '<div class="address">' + escapeHtml(branch.address) + '</div>' +
                (branch.verified
                    ? '<span class="badge verified">&#10003; Location verified</span>'
                    : '<span class="badge unverified">&#9888; Location not yet verified</span>');

            item.addEventListener('click', () => selectBranch(branch.branch_id, true));
            item.addEventListener('keydown', event => {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    selectBranch(branch.branch_id, true);
                }
            });

            list.appendChild(item);
        });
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

            // Verified branches first, then by pharmacy name.
            branches = data.branches.sort((a, b) =>
                (b.verified - a.verified) ||
                a.pharmacy_name.localeCompare(b.pharmacy_name)
            );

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

            renderList();

            const bounds = L.featureGroup(Object.values(markers)).getBounds();
            map.fitBounds(bounds, { padding: [40, 40], maxZoom: 15 });

            const unverified = branches.filter(branch => !branch.verified).length;
            setStatus(
                branches.length + ' branches: ' +
                (branches.length - unverified) + ' verified, ' +
                unverified + ' not yet verified.'
            );

        } catch (error) {
            setStatus('Unable to load pharmacy branches: ' + error.message);
        }
    }

    loadBranches();
</script>

</body>
</html>
