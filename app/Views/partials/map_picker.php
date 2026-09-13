<?php
$mapId      = $mapPickerId ?? 'org';
$mapH       = $mapHeight   ?? '300px';
$provider   = model('SettingModel')->get('map_provider')    ?? 'osm';
$apiKey     = model('SettingModel')->get('map_api_key')     ?? '';
$streetView = model('SettingModel')->get('map_street_view') ?? '1';
$fullscreen = model('SettingModel')->get('map_fullscreen')  ?? '1';
?>

<!-- Map Search Bar -->
<div class="d-flex gap-2 mb-2 flex-wrap align-items-center">
  <div class="position-relative flex-grow-1">
    <div class="input-group input-group-sm">
      <input type="text" id="<?= $mapId ?>MapSearch" class="form-control" placeholder="Search address, area or landmark in Nigeria..." autocomplete="off">
      <button class="btn btn-primary" type="button" id="<?= $mapId ?>SearchBtn"><i class="fas fa-search"></i></button>
    </div>
    <div id="<?= $mapId ?>SearchResults" style="position:absolute;z-index:9999;background:#fff;border:1px solid #e2e8f0;width:100%;max-height:220px;overflow-y:auto;border-radius:0 0 8px 8px;box-shadow:0 6px 16px rgba(0,0,0,.12);display:none;top:100%;left:0"></div>
  </div>
  <button type="button" class="btn btn-sm btn-success" id="<?= $mapId ?>GpsBtn" onclick="mapGPS_<?= $mapId ?>()"><i class="fas fa-crosshairs me-1"></i>My Location</button>
  <button type="button" class="btn btn-sm btn-outline-info" id="<?= $mapId ?>GenLinkBtn" onclick="generateLink_<?= $mapId ?>()" disabled title="Save the organization first to generate a link">
    <i class="fas fa-link me-1"></i>Generate Link
  </button>
  <small class="text-muted" id="<?= $mapId ?>GenLinkHint" style="font-size:.74rem">Save first to enable</small>
</div>

<!-- Map Container -->
<div id="<?= $mapId ?>Map" style="height:<?= $mapH ?>;border-radius:8px;border:1px solid #e2e8f0"></div>

<!-- Coordinates -->
<div class="d-flex gap-2 mt-2">
  <input type="text" class="form-control form-control-sm" name="latitude"  id="<?= $mapId ?>Lat" placeholder="Latitude"  readonly style="background:#f8fafc;font-family:monospace;font-size:.82rem">
  <input type="text" class="form-control form-control-sm" name="longitude" id="<?= $mapId ?>Lng" placeholder="Longitude" readonly style="background:#f8fafc;font-family:monospace;font-size:.82rem">
  <button type="button" class="btn btn-sm btn-outline-secondary" onclick="mapClearLocation_<?= $mapId ?>()" title="Clear location"><i class="fas fa-times"></i></button>
</div>

<!-- Live Address Display -->
<div id="<?= $mapId ?>MapAddress" class="mt-1 p-2 rounded" style="font-size:.78rem;background:#f8fafc;border:1px solid #e2e8f0;min-height:28px;color:#475569">
  Click map or search to set location
</div>

<!-- Link Panel -->
<div class="mt-2 d-none" id="<?= $mapId ?>LinkPanel">
  <div class="p-3 border rounded" style="background:#f0fdf4;border-color:#86efac !important">
    <div class="fw-semibold mb-2" style="font-size:.85rem;color:#065f46"><i class="fas fa-link me-1"></i>Shareable Location Link</div>
    <div class="d-flex gap-2 mb-2">
      <input type="text" id="<?= $mapId ?>GeneratedLink" class="form-control form-control-sm" readonly style="font-size:.78rem">
      <button type="button" class="btn btn-sm btn-success" onclick="mapCopyLink_<?= $mapId ?>()"><i class="fas fa-copy me-1"></i>Copy</button>
    </div>
    <div style="font-size:.76rem;color:#16a34a"><i class="fas fa-info-circle me-1"></i>Send via WhatsApp or SMS. Company clicks on their phone and GPS is captured automatically. Expires in 48 hours.</div>
    <div id="<?= $mapId ?>LinkStatus" class="mt-2" style="font-size:.76rem"></div>
  </div>
</div>

<?php if ($provider === 'google' && $apiKey): ?>
<!-- ── GOOGLE MAPS ─────────────────────────────────────────────────── -->
<script>
(function() {
    var MID = '<?= $mapId ?>';
    var gMap = null, gMarker = null;

    window['mapInit_'+MID] = function(lat, lng) {
        lat = parseFloat(lat) || 9.0820;
        lng = parseFloat(lng) || 8.6753;
        var hasCoords = !!document.getElementById(MID+'Lat').value;
        var zoom = hasCoords ? 15 : 6;

        if (gMap) {
            gMap.setCenter({lat:lat, lng:lng});
            gMap.setZoom(zoom);
            if (gMarker) gMarker.setPosition({lat:lat, lng:lng});
            return;
        }

        gMap = new google.maps.Map(document.getElementById(MID+'Map'), {
            center: {lat:lat, lng:lng},
            zoom: zoom,
            streetViewControl: <?= $streetView === '1' ? 'true' : 'false' ?>,
            fullscreenControl: <?= $fullscreen  === '1' ? 'true' : 'false' ?>,
            mapTypeControl: true,
        });

        gMarker = new google.maps.Marker({
            map: gMap,
            position: {lat:lat, lng:lng},
            draggable: true
        });

        if (hasCoords) setMapCoords_<?= $mapId ?>(lat, lng);

        gMarker.addListener('dragend', function() {
            var p = gMarker.getPosition();
            setMapCoords_<?= $mapId ?>(p.lat(), p.lng());
            mapReverseGeocode_<?= $mapId ?>(p.lat(), p.lng());
        });

        gMap.addListener('click', function(e) {
            gMarker.setPosition(e.latLng);
            setMapCoords_<?= $mapId ?>(e.latLng.lat(), e.latLng.lng());
            mapReverseGeocode_<?= $mapId ?>(e.latLng.lat(), e.latLng.lng());
        });

        // Google Places Autocomplete
        var input = document.getElementById(MID+'MapSearch');
        var ac = new google.maps.places.Autocomplete(input, {
            componentRestrictions: {country: 'ng'},
            fields: ['geometry','formatted_address','name']
        });
        ac.addListener('place_changed', function() {
            var place = ac.getPlace();
            if (!place.geometry) return;
            var la = place.geometry.location.lat(), ln = place.geometry.location.lng();
            gMap.setCenter({lat:la, lng:ln}); gMap.setZoom(17);
            gMarker.setPosition({lat:la, lng:ln});
            setMapCoords_<?= $mapId ?>(la, ln);
            var addrDisplay = (place.name ? place.name+', ' : '') + place.formatted_address;
            document.getElementById(MID+'MapAddress').innerHTML = '<i class="fas fa-map-marker-alt text-danger me-1"></i>'+addrDisplay;
            var addrEl = document.getElementById('orgAddress');
            if (addrEl && !addrEl.value) addrEl.value = place.formatted_address;
        });

        // Hide OSM search button since Places Autocomplete handles it
        document.getElementById(MID+'SearchBtn').style.display = 'none';
    };

    window['mapGPS_'+MID] = function() {
        if (!navigator.geolocation) { Swal.fire({icon:'warning',title:'Not Supported',text:'Geolocation not supported.'}); return; }
        var btn = document.getElementById(MID+'GpsBtn');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Locating...'; btn.disabled = true;
        navigator.geolocation.getCurrentPosition(function(pos) {
            var la = pos.coords.latitude, ln = pos.coords.longitude;
            if (gMap) { gMap.setCenter({lat:la,lng:ln}); gMap.setZoom(17); }
            if (gMarker) gMarker.setPosition({lat:la,lng:ln});
            setMapCoords_<?= $mapId ?>(la, ln);
            mapReverseGeocode_<?= $mapId ?>(la, ln);
            btn.innerHTML = '<i class="fas fa-crosshairs me-1"></i>My Location'; btn.disabled = false;
        }, function() {
            Swal.fire({icon:'error',title:'Error',text:'Could not get location. Please search manually.'});
            btn.innerHTML = '<i class="fas fa-crosshairs me-1"></i>My Location'; btn.disabled = false;
        }, {enableHighAccuracy:true, timeout:10000});
    };
})();

// Load Google Maps API once
if (!window._googleMapsLoaded) {
    window._googleMapsLoaded = true;
    var s = document.createElement('script');
    s.src = 'https://maps.googleapis.com/maps/api/js?key=<?= esc($apiKey) ?>&libraries=places';
    s.async = true; s.defer = true;
    document.head.appendChild(s);
}
</script>

<?php else: ?>
<!-- ── OPENSTREETMAP / LEAFLET ────────────────────────────────────── -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function() {
    var MID = '<?= $mapId ?>';
    var leafMap = null, leafMarker = null, lastResults = [], searchTimer = null;

    var redIcon = L.icon({
        iconUrl:'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
        shadowUrl:'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
        iconSize:[25,41], iconAnchor:[12,41]
    });

    window['mapInit_'+MID] = function(lat, lng) {
        lat = parseFloat(lat) || 9.0820;
        lng = parseFloat(lng) || 8.6753;
        var hasCoords = !!document.getElementById(MID+'Lat').value;
        var zoom = hasCoords ? 15 : 6;

        if (leafMap) { leafMap.remove(); leafMap = null; leafMarker = null; }

        setTimeout(function() {
            leafMap = L.map(MID+'Map').setView([lat,lng], zoom);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom:19, attribution:'© OpenStreetMap'
            }).addTo(leafMap);
            leafMarker = L.marker([lat,lng], {draggable:true, icon:redIcon}).addTo(leafMap);
            if (hasCoords) setMapCoords_<?= $mapId ?>(lat, lng);

            leafMarker.on('dragend', function() {
                var p = leafMarker.getLatLng();
                setMapCoords_<?= $mapId ?>(p.lat, p.lng);
                mapReverseGeocode_<?= $mapId ?>(p.lat, p.lng);
            });
            leafMap.on('click', function(e) {
                leafMarker.setLatLng(e.latlng);
                setMapCoords_<?= $mapId ?>(e.latlng.lat, e.latlng.lng);
                mapReverseGeocode_<?= $mapId ?>(e.latlng.lat, e.latlng.lng);
            });
        }, 150);
    };

    window['mapGPS_'+MID] = function() {
        if (!navigator.geolocation) { Swal.fire({icon:'warning',title:'Not Supported',text:'Geolocation not supported.'}); return; }
        var btn = document.getElementById(MID+'GpsBtn');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Locating...'; btn.disabled = true;
        navigator.geolocation.getCurrentPosition(function(pos) {
            var la = pos.coords.latitude, ln = pos.coords.longitude;
            if (leafMap) { leafMap.setView([la,ln],17); leafMarker.setLatLng([la,ln]); }
            setMapCoords_<?= $mapId ?>(la, ln);
            mapReverseGeocode_<?= $mapId ?>(la, ln);
            btn.innerHTML = '<i class="fas fa-crosshairs me-1"></i>My Location'; btn.disabled = false;
        }, function() {
            Swal.fire({icon:'error',title:'Error',text:'Could not get location. Please search manually.'});
            btn.innerHTML = '<i class="fas fa-crosshairs me-1"></i>My Location'; btn.disabled = false;
        }, {enableHighAccuracy:true, timeout:10000});
    };

    // Search
    document.getElementById(MID+'MapSearch').addEventListener('input', function() {
        clearTimeout(searchTimer);
        var q = this.value.trim();
        if (q.length < 2) { document.getElementById(MID+'SearchResults').style.display='none'; return; }
        searchTimer = setTimeout(function() { doOsmSearch_<?= $mapId ?>(q); }, 350);
    });
    document.getElementById(MID+'MapSearch').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') { e.preventDefault(); doOsmSearch_<?= $mapId ?>(this.value.trim()); }
    });
    document.getElementById(MID+'SearchBtn').addEventListener('click', function() {
        var q = document.getElementById(MID+'MapSearch').value.trim();
        if (q) doOsmSearch_<?= $mapId ?>(q);
    });

    window['doOsmSearch_'+MID] = function(q) {
        var res = document.getElementById(MID+'SearchResults');
        res.innerHTML = '<div class="p-2 text-muted" style="font-size:.82rem"><i class="fas fa-spinner fa-spin me-1"></i>Searching...</div>';
        res.style.display = 'block';
        fetch('https://nominatim.openstreetmap.org/search?format=json&q='+encodeURIComponent(q+', Nigeria')+'&limit=6&accept-language=en&addressdetails=1')
            .then(r => r.json())
            .then(function(results) {
                lastResults = results;
                if (!results.length) {
                    res.innerHTML = '<div class="p-2 text-muted" style="font-size:.82rem"><i class="fas fa-search me-1"></i>No results found for "'+q+'"</div>';
                    return;
                }
                var html = '';
                results.forEach(function(r, idx) {
                    var short = r.display_name.split(',').slice(0,3).join(',');
                    var full  = r.display_name.split(',').slice(0,5).join(',');
                    html += '<div class="mp-result-item-'+MID+'" data-idx="'+idx+'" style="padding:10px 14px;cursor:pointer;border-bottom:1px solid #f1f5f9;font-size:.82rem" onmouseover="this.style.background=\'#f0f4f8\'" onmouseout="this.style.background=\'#fff\'">'
                        + '<div style="font-weight:600;color:#1e293b"><i class="fas fa-map-marker-alt" style="color:#dc2626;margin-right:6px"></i>'+short+'</div>'
                        + '<div style="font-size:.74rem;color:#64748b;margin-top:2px">'+full+'</div>'
                        + '</div>';
                });
                res.innerHTML = html;

                // Attach click handlers
                res.querySelectorAll('.mp-result-item-'+MID).forEach(function(el) {
                    el.addEventListener('mousedown', function() {
                        var r = lastResults[this.dataset.idx];
                        if (!r) return;
                        var la = parseFloat(r.lat), ln = parseFloat(r.lon);
                        if (leafMap) { leafMap.setView([la,ln],16); leafMarker.setLatLng([la,ln]); }
                        setMapCoords_<?= $mapId ?>(la, ln);
                        document.getElementById(MID+'MapSearch').value = r.display_name.split(',').slice(0,2).join(',').trim();
                        document.getElementById(MID+'SearchResults').style.display = 'none';
                        document.getElementById(MID+'MapAddress').innerHTML = '<i class="fas fa-map-marker-alt text-danger me-1"></i>'+r.display_name;
                        var addrEl = document.getElementById('orgAddress');
                        if (addrEl && !addrEl.value) addrEl.value = r.display_name.split(',').slice(0,4).join(',').trim();
                    });
                });
            }).catch(function() {
                res.innerHTML = '<div class="p-2 text-danger" style="font-size:.82rem"><i class="fas fa-exclamation-circle me-1"></i>Search failed. Check your connection.</div>';
            });
    };

    document.addEventListener('click', function(e) {
        if (!e.target.closest('#'+MID+'MapSearch') && !e.target.closest('#'+MID+'SearchBtn') && !e.target.closest('#'+MID+'SearchResults')) {
            var el = document.getElementById(MID+'SearchResults');
            if (el) el.style.display = 'none';
        }
    });
})();
</script>
<?php endif; ?>

<!-- ── SHARED FUNCTIONS (work for both Google and OSM) ────────────── -->
<script>
function setMapCoords_<?= $mapId ?>(lat, lng) {
    document.getElementById('<?= $mapId ?>Lat').value = parseFloat(lat).toFixed(6);
    document.getElementById('<?= $mapId ?>Lng').value = parseFloat(lng).toFixed(6);
}

function mapReverseGeocode_<?= $mapId ?>(lat, lng) {
    document.getElementById('<?= $mapId ?>MapAddress').innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Getting address...';
    <?php if ($provider === 'google' && $apiKey): ?>
    var gc = new google.maps.Geocoder();
    gc.geocode({location:{lat:parseFloat(lat), lng:parseFloat(lng)}}, function(results, status) {
        if (status === 'OK' && results[0]) {
            document.getElementById('<?= $mapId ?>MapAddress').innerHTML = '<i class="fas fa-map-marker-alt text-danger me-1"></i>'+results[0].formatted_address;
            var addrEl = document.getElementById('orgAddress');
            if (addrEl && !addrEl.value) addrEl.value = results[0].formatted_address;
        } else {
            document.getElementById('<?= $mapId ?>MapAddress').textContent = 'Address not found';
        }
    });
    <?php else: ?>
    fetch('https://nominatim.openstreetmap.org/reverse?format=json&lat='+lat+'&lon='+lng+'&accept-language=en')
        .then(r => r.json())
        .then(function(d) {
            if (d.display_name) {
                document.getElementById('<?= $mapId ?>MapAddress').innerHTML = '<i class="fas fa-map-marker-alt text-danger me-1"></i>'+d.display_name;
                var addrEl = document.getElementById('orgAddress');
                if (addrEl && !addrEl.value) addrEl.value = d.display_name.split(',').slice(0,4).join(',').trim();
            } else {
                document.getElementById('<?= $mapId ?>MapAddress').textContent = 'Address not found for this location';
            }
        }).catch(function() {
            document.getElementById('<?= $mapId ?>MapAddress').textContent = 'Could not fetch address';
        });
    <?php endif; ?>
}

function mapClearLocation_<?= $mapId ?>() {
    document.getElementById('<?= $mapId ?>Lat').value = '';
    document.getElementById('<?= $mapId ?>Lng').value = '';
    document.getElementById('<?= $mapId ?>MapAddress').textContent = 'Click map or search to set location';
    if (window['mapInit_<?= $mapId ?>']) window['mapInit_<?= $mapId ?>'](null, null);
}

function generateLink_<?= $mapId ?>() {
    var orgName = document.getElementById('orgName') ? document.getElementById('orgName').value.trim() : '';
    var orgId   = document.getElementById('orgId')   ? document.getElementById('orgId').value : '';
    if (!orgId) { Swal.fire({icon:'warning',title:'Save First',text:'Please save the organization before generating a location link.'}); return; }
    ajaxPost('/location/generate', {organization_name:orgName, organization_id:orgId}, function(r) {
        document.getElementById('<?= $mapId ?>GeneratedLink').value = r.data.link;
        document.getElementById('<?= $mapId ?>LinkPanel').classList.remove('d-none');
        document.getElementById('<?= $mapId ?>LinkStatus').innerHTML = '<i class="fas fa-clock me-1" style="color:#f59e0b"></i>Waiting for company to submit location...';
        mapStartPolling_<?= $mapId ?>(r.data.token);
    });
}

function mapCopyLink_<?= $mapId ?>() {
    var link = document.getElementById('<?= $mapId ?>GeneratedLink').value;
    navigator.clipboard.writeText(link).then(function() {
        Swal.fire({icon:'success',title:'Copied!',text:'Share via WhatsApp, SMS or Email.',timer:2000,showConfirmButton:false});
    }).catch(function() {
        var el = document.getElementById('<?= $mapId ?>GeneratedLink');
        el.select(); document.execCommand('copy');
    });
}

var _pollTimer_<?= $mapId ?> = null;

function mapStartPolling_<?= $mapId ?>(token) {
    clearInterval(_pollTimer_<?= $mapId ?>);
    _pollTimer_<?= $mapId ?> = setInterval(function() {
        $.get('/location/status/'+token, function(r) {
            if (r.status && r.data && r.data.is_used == 1) {
                clearInterval(_pollTimer_<?= $mapId ?>);
                var la = parseFloat(r.data.lat), ln = parseFloat(r.data.lng);
                setMapCoords_<?= $mapId ?>(la, ln);
                mapReverseGeocode_<?= $mapId ?>(la, ln);
                if (window['mapInit_<?= $mapId ?>']) window['mapInit_<?= $mapId ?>'](la, ln);
                document.getElementById('<?= $mapId ?>LinkStatus').innerHTML = '<i class="fas fa-check-circle text-success me-1"></i><strong style="color:#065f46">Location received and pinned!</strong>';
                Swal.fire({icon:'success',title:'Location Received!',text:'The organization submitted their location. It is now pinned on the map.',timer:3000,showConfirmButton:false});
            }
        }, 'json');
    }, 4000);
}

function mapEnableGenLink_<?= $mapId ?>() {
    document.getElementById('<?= $mapId ?>GenLinkBtn').disabled = false;
    document.getElementById('<?= $mapId ?>GenLinkHint').textContent = '';
}

function mapDisableGenLink_<?= $mapId ?>() {
    document.getElementById('<?= $mapId ?>GenLinkBtn').disabled = true;
    document.getElementById('<?= $mapId ?>GenLinkHint').textContent = 'Save first to enable';
}

function mapResetLinkPanel_<?= $mapId ?>() {
    document.getElementById('<?= $mapId ?>LinkPanel').classList.add('d-none');
    clearInterval(_pollTimer_<?= $mapId ?>);
}
</script>