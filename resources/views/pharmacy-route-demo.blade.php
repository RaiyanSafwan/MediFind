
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

        button {
            background: #126b54;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover { background: #0d503f; }

        #map {
            height: 470px;
            width: 100%;
            border-radius: 10px;
            z-index: 1;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .stat {
            background: #edf7f3;
            padding: 18px;
            border-radius: 9px;
        }

        .stat h2 {
            color: #126b54;
            margin: 5px 0;
        }

        #status {
            margin-top: 15px;
            padding: 12px;
            background: #f0f4f8;
            border-radius: 7px;
        }

        a { color: #126b54; }

        @media (max-width: 600px) {
            .stats { grid-template-columns: 1fr; }
            #map { height: 380px; }
        }
    </style>
</head>

<body>

<header>
    <h1>MediFind</h1>
    <div>Pharmacy Location & Route Finder</div>
</header>

<div class="container">

    <div class="panel">
        <h2>Find a Pharmacy</h2>
        <p>Select a pharmacy to view its location and estimated route.</p>

        <div class="controls">
            <select id="pharmacySelect">
                <option value="">Loading pharmacies...</option>
            </select>

            <button onclick="useMyLocation()">
                Use My Location
            </button>

            <button onclick="calculateRoute()">
                Find Route
            </button>
        </div>

        <div id="status">Loading pharmacy locations...</div>
    </div>

    <div class="panel">
        <h2>Pharmacy Map</h2>
        <div id="map"></div>
    </div>

    <div class="panel">
        <h2>Route Information</h2>

        <div class="stats">
            <div class="stat">
                <div>Estimated Distance</div>
                <h2 id="distance">-- km</h2>
            </div>

            <div class="stat">
                <div>Estimated Travel Time</div>
                <h2 id="duration">-- min</h2>
            </div>
        </div>

        <div id="pharmacyInfo" style="margin-top:18px">
            Select a pharmacy to view its details.
        </div>

        <p id="mapLinks"></p>
    </div>

</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    const map = L.map('map').setView([23.7373, 90.3962], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let pharmacies = [];
    let markers = [];
    let routeLayer = null;
    let originMarker = null;

    let origin = {
        lat: 23.7373359,
        lng: 90.3961724
    };

    async function loadPharmacies() {
        try {
            const response = await fetch('/api/pharmacies/map');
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
                    '</b><br>' + escapeHtml(branch.address)
                );

                markers.push(marker);
            });

            if (pharmacies.length > 0) {
                const bounds = L.featureGroup(markers).getBounds();
                map.fitBounds(bounds, {padding: [40, 40]});

                select.value = pharmacies[0].branch_id;
                showPharmacy(pharmacies[0]);
            }

            setStatus(pharmacies.length + ' pharmacies loaded successfully.');

        } catch (error) {
            setStatus('Unable to load pharmacies: ' + error.message);
        }
    }

    function escapeHtml(value) {
        const element = document.createElement('div');
        element.textContent = value || '';
        return element.innerHTML;
    }

    function setStatus(message) {
        document.getElementById('status').textContent = message;
    }

    function getSelectedPharmacy() {
        const id = document.getElementById('pharmacySelect').value;

        return pharmacies.find(
            branch => branch.branch_id == id
        );
    }

    function showPharmacy(branch) {
        if (!branch) return;

        map.setView([branch.latitude, branch.longitude], 15);

        document.getElementById('pharmacyInfo').textContent =
            branch.pharmacy_name + ' | ' +
            branch.branch_name + ' | ' + branch.address;

        document.getElementById('mapLinks').innerHTML =
            '<a target="_blank" rel="noopener" href="' +
            'https://www.openstreetmap.org/?mlat=' +
            branch.latitude + '&mlon=' + branch.longitude +
            '">Open Pharmacy Location in OpenStreetMap</a>';
    }

    document.getElementById('pharmacySelect')
        .addEventListener('change', function() {
            clearRoute();

            const branch = getSelectedPharmacy();
            showPharmacy(branch);

            document.getElementById('distance').textContent = '-- km';
            document.getElementById('duration').textContent = '-- min';
        });

    function useMyLocation() {
        if (!navigator.geolocation) {
            setStatus('Geolocation is not supported by this browser.');
            return;
        }

        setStatus('Requesting your location...');

        navigator.geolocation.getCurrentPosition(
            position => {
                origin = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };

                if (originMarker) map.removeLayer(originMarker);

                originMarker = L.marker([
                    origin.lat,
                    origin.lng
                ]).addTo(map).bindPopup('Your Location');

                originMarker.openPopup();

                map.setView([origin.lat, origin.lng], 14);

                setStatus('Your location detected successfully.');
            },
            () => {
                setStatus(
                    'Location permission unavailable. Please select your starting location.'
                );
            }
        );
    }

    function clearRoute() {
        if (routeLayer) {
            map.removeLayer(routeLayer);
            routeLayer = null;
        }
    }

    async function calculateRoute() {
        const branch = getSelectedPharmacy();

        if (!branch) {
            setStatus('Please select a pharmacy first.');
            return;
        }

        clearRoute();
        showPharmacy(branch);

        setStatus('Calculating route. Please wait...');

        document.getElementById('distance').textContent = '-- km';
        document.getElementById('duration').textContent = '-- min';

        const url = '/api/pharmacies/' + branch.branch_id +
            '/route?origin_lat=' + encodeURIComponent(origin.lat) +
            '&origin_lng=' + encodeURIComponent(origin.lng);

        try {
            const response = await fetch(url, {
                headers: {'Accept': 'application/json'}
            });

            const data = await response.json();

            if (data.success) {
                document.getElementById('distance').textContent =
                    data.distance_km + ' km';

                document.getElementById('duration').textContent =
                    data.duration_minutes + ' min';

                routeLayer = L.geoJSON(data.geometry, {
                    style: {
                        color: '#1769d2',
                        weight: 5
                    }
                }).addTo(map);

                map.fitBounds(routeLayer.getBounds(), {
                    padding: [40, 40]
                });

                setStatus('Route calculated successfully.');

            } else {
                showFallback(data);
            }

        } catch (error) {
            setStatus(
                'Unable to connect to the route service. Pharmacy location is still available.'
            );
        }
    }

    function showFallback(data) {
        const branch = getSelectedPharmacy();

        setStatus(
            'Driving route unavailable. Pharmacy location is still displayed. Use the external map for directions.'
        );

        if (branch) {
            showPharmacy(branch);
        }

        if (data.map_url || data.fallback_directions_url) {
            let links = '';

            if (data.map_url) {
                links += '<a target="_blank" rel="noopener" href="' +
                    data.map_url + '">Open Pharmacy Map</a><br>';
            }

            if (data.fallback_directions_url) {
                links += '<a target="_blank" rel="noopener" href="' +
                    data.fallback_directions_url +
                    '">Open External Directions</a>';
            }

            document.getElementById('mapLinks').innerHTML = links;
        }
    }

    loadPharmacies();
</script>

</body>
</html>
