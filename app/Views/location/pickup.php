<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
<title>Submit Organization Location</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
body{background:#f0f4f8;font-family:'Segoe UI',system-ui,sans-serif;margin:0;padding:0}
.header{background:#1a3c6b;color:#fff;padding:16px 20px;text-align:center}
.header h5{margin:0;font-size:1rem}
.header p{margin:0;font-size:.8rem;opacity:.8}
#map{height:60vh;width:100%}
.search-bar{padding:10px 12px;background:#fff;border-bottom:1px solid #e2e8f0;position:relative}
.info-bar{padding:8px 16px;background:#fff;border-top:1px solid #e2e8f0;font-size:.82rem;display:flex;justify-content:space-between;align-items:center}
.coord-display{font-family:monospace;color:#1a3c6b;font-weight:600;font-size:.8rem}
.btn-submit{width:100%;padding:14px;font-size:1rem;background:#1a3c6b;border:none;color:#fff;cursor:pointer}
.btn-submit:disabled{background:#94a3b8;cursor:not-allowed}
.btn-gps{background:#16a34a;color:#fff;border:none;padding:8px 12px;border-radius:8px;font-size:.82rem;white-space:nowrap;cursor:pointer}
#searchResults{position:absolute;z-index:9999;background:#fff;border:1px solid #e2e8f0;width:calc(100% - 24px);max-height:200px;overflow-y:auto;border-radius:0 0 8px 8px;box-shadow:0 4px 12px rgba(0,0,0,.1);top:100%;left:12px}
#searchResults .result-item{padding:10px 14px;cursor:pointer;font-size:.82rem;border-bottom:1px solid #f1f5f9}
#searchResults .result-item:hover{background:#f0f4f8}
.pin-hint{background:#fef3c7;border-left:4px solid #f59e0b;padding:8px 14px;font-size:.78rem;color:#92400e}
</style>
</head>
<body>

<div class="header">
  <h5><i class="fas fa-map-marker-alt me-2"></i><?= esc($org_name) ?></h5>
  <p>Pin the exact location on the map below</p>
</div>

<div class="search-bar">
  <div class="d-flex gap-2 position-relative">
    <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Search address in Nigeria..." autocomplete="off">
    <button class="btn-gps" id="gpsBtn" onclick="useMyLocation()"><i class="fas fa-crosshairs me-1"></i>My Location</button>
    <div id="searchResults"></div>
  </div>
</div>

<div id="map"></div>

<div class="pin-hint">
  <i class="fas fa-hand-pointer me-1"></i>
  <strong>Tap the map</strong> or <strong>drag the red pin</strong> to the exact location. Use search or "My Location" to navigate.
</div>

<div class="info-bar">
  <span class="coord-display" id="coordDisplay"><i class="fas fa-map-pin text-danger me-1"></i>Move pin to set location</span>
  <span id="addressDisplay" class="text-muted" style="font-size:.72rem;max-width:55%;text-align:right"></span>
</div>

<button class="btn-submit" id="submitBtn" onclick="submitLocation()" disabled>
  <i class="fas fa-check-circle me-2"></i>Confirm This Location
</button>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const TOKEN = '<?= esc($token) ?>';
var map, marker, currentLat = null, currentLng = null;

map = L.map('map').setView([9.0820, 8.6753], 6);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors', maxZoom: 19
}).addTo(map);

var redIcon = L.icon({
    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
    shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
    iconSize: [25,41], iconAnchor: [12,41], popupAnchor: [1,-34]
});

marker = L.marker([9.0820, 8.6753], {draggable: true, icon: redIcon}).addTo(map);

marker.on('dragend', function() {
    var p = marker.getLatLng();
    updateCoords(p.lat, p.lng);
    reverseGeocode(p.lat, p.lng);
});

map.on('click', function(e) {
    marker.setLatLng(e.latlng);
    updateCoords(e.latlng.lat, e.latlng.lng);
    reverseGeocode(e.latlng.lat, e.latlng.lng);
});

function updateCoords(la, ln) {
    currentLat = la; currentLng = ln;
    document.getElementById('coordDisplay').innerHTML = '<i class="fas fa-map-pin" style="color:#dc2626;margin-right:4px"></i>' + la.toFixed(6) + ', ' + ln.toFixed(6);
    document.getElementById('submitBtn').disabled = false;
}

function reverseGeocode(la, ln) {
    fetch('https://nominatim.openstreetmap.org/reverse?format=json&lat='+la+'&lon='+ln+'&accept-language=en')
        .then(r => r.json())
        .then(d => { if (d.display_name) document.getElementById('addressDisplay').textContent = d.display_name.split(',').slice(0,3).join(','); })
        .catch(() => {});
}

function useMyLocation() {
    if (!navigator.geolocation) { alert('Geolocation not supported.'); return; }
    var btn = document.getElementById('gpsBtn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Locating...';
    btn.disabled = true;
    navigator.geolocation.getCurrentPosition(function(pos) {
        var la = pos.coords.latitude, ln = pos.coords.longitude;
        map.setView([la, ln], 17);
        marker.setLatLng([la, ln]);
        updateCoords(la, ln);
        reverseGeocode(la, ln);
        btn.innerHTML = '<i class="fas fa-crosshairs me-1"></i>My Location';
        btn.disabled = false;
    }, function() {
        alert('Could not get location. Please search manually.');
        btn.innerHTML = '<i class="fas fa-crosshairs me-1"></i>My Location';
        btn.disabled = false;
    }, {enableHighAccuracy: true, timeout: 10000});
}

var searchTimer;
document.getElementById('searchInput').addEventListener('input', function() {
    clearTimeout(searchTimer);
    var q = this.value.trim();
    if (q.length < 3) { document.getElementById('searchResults').innerHTML = ''; return; }
    searchTimer = setTimeout(function() {
        fetch('https://nominatim.openstreetmap.org/search?format=json&q='+encodeURIComponent(q+', Nigeria')+'&limit=5&accept-language=en')
            .then(r => r.json())
            .then(function(results) {
                var html = '';
                results.forEach(function(r) {
                    var name = r.display_name.split(',').slice(0,3).join(',');
                    html += '<div class="result-item" onclick="selectResult('+r.lat+','+r.lon+',this.textContent)"><i class="fas fa-map-marker-alt" style="color:#dc2626;margin-right:6px"></i>'+name+'</div>';
                });
                if (!html) html = '<div class="result-item text-muted">No results found</div>';
                document.getElementById('searchResults').innerHTML = html;
            }).catch(() => {});
    }, 400);
});

function selectResult(la, ln, name) {
    la = parseFloat(la); ln = parseFloat(ln);
    map.setView([la, ln], 16);
    marker.setLatLng([la, ln]);
    updateCoords(la, ln);
    document.getElementById('searchInput').value = name.trim();
    document.getElementById('searchResults').innerHTML = '';
    document.getElementById('addressDisplay').textContent = name.trim();
}

document.addEventListener('click', function(e) {
    if (!document.getElementById('searchInput').contains(e.target))
        document.getElementById('searchResults').innerHTML = '';
});

function submitLocation() {
    if (!currentLat || !currentLng) { alert('Please pin a location first.'); return; }
    var btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Submitting...';
    fetch('/locate/submit', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'token='+encodeURIComponent(TOKEN)+'&lat='+currentLat+'&lng='+currentLng
    }).then(r => r.json()).then(function(r) {
        if (r.status) {
            document.body.innerHTML = '<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;background:#f0f4f8;font-family:Segoe UI,system-ui,sans-serif"><div style="text-align:center;padding:40px"><div style="width:80px;height:80px;border-radius:50%;background:#d1fae5;display:flex;align-items:center;justify-content:center;margin:0 auto 20px"><svg xmlns=\'http://www.w3.org/2000/svg\' width=\'40\' height=\'40\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'#065f46\' stroke-width=\'3\'><polyline points=\'20 6 9 17 4 12\'></polyline></svg></div><h4 style=\'color:#065f46\'>Location Submitted!</h4><p style=\'color:#64748b\'>The location for <strong><?= esc($org_name) ?></strong> has been saved.<br>You can close this page.</p></div></div>';
        } else {
            alert(r.message || 'Submission failed.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-check-circle me-2"></i>Confirm This Location';
        }
    }).catch(function() {
        alert('Network error. Please try again.');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-check-circle me-2"></i>Confirm This Location';
    });
}
</script>
</body>
</html>