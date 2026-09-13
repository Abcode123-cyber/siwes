<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="row justify-content-center">
<div class="col-lg-9">
<div class="card">
  <div class="card-header"><i class="fas fa-wrench me-2"></i>System Settings</div>
  <div class="card-body p-4">
    <form id="settingsForm"><?= csrf_field() ?>

      <!-- Institution -->
      <h6 class="text-primary fw-bold mb-3 border-bottom pb-2"><i class="fas fa-university me-2"></i>Institution</h6>
      <div class="row mb-3">
        <div class="col-md-8"><label class="form-label fw-semibold">Institution Name</label><input type="text" class="form-control" name="institution_name" value="<?= esc($settings['institution_name']??'') ?>"></div>
        <div class="col-md-4"><label class="form-label fw-semibold">System Email</label><input type="email" class="form-control" name="system_email" value="<?= esc($settings['system_email']??'') ?>"></div>
      </div>

      <!-- Attendance -->
      <h6 class="text-primary fw-bold mb-3 border-bottom pb-2 mt-4"><i class="fas fa-map-marker-alt me-2"></i>Attendance Settings</h6>
      <div class="row mb-3">
        <div class="col-md-4"><label class="form-label fw-semibold">Start Time</label><input type="time" class="form-control" name="attendance_start_time" value="<?= esc($settings['attendance_start_time']??'07:00:00') ?>"></div>
        <div class="col-md-4"><label class="form-label fw-semibold">End Time</label><input type="time" class="form-control" name="attendance_end_time" value="<?= esc($settings['attendance_end_time']??'10:00:00') ?>"></div>
        <div class="col-md-4"><label class="form-label fw-semibold">Default Radius (m)</label><input type="number" class="form-control" name="attendance_radius" value="<?= esc($settings['attendance_radius']??'100') ?>" min="50" max="5000"></div>
      </div>

      <!-- Session -->
      <h6 class="text-primary fw-bold mb-3 border-bottom pb-2 mt-4"><i class="fas fa-clock me-2"></i>Session Settings</h6>
      <div class="row mb-3">
        <div class="col-md-4"><label class="form-label fw-semibold">Session Timeout (min)</label><input type="number" class="form-control" name="session_timeout_minutes" value="<?= esc($settings['session_timeout_minutes']??'30') ?>" min="5"></div>
        <div class="col-md-4"><label class="form-label fw-semibold">Warning Before Expiry (min)</label><input type="number" class="form-control" name="session_expiry_warning_minutes" value="<?= esc($settings['session_expiry_warning_minutes']??'5') ?>" min="1"></div>
      </div>

      <!-- Map Provider -->
      <h6 class="text-primary fw-bold mb-3 border-bottom pb-2 mt-4"><i class="fas fa-map me-2"></i>Map Provider</h6>
      <div class="alert alert-info py-2 mb-3" style="font-size:.83rem">
        <i class="fas fa-info-circle me-1"></i>
        The map provider controls how organization locations are picked. <strong>OpenStreetMap</strong> is free with no API key but has limited Nigerian coverage. <strong>Google Maps</strong> has full Nigerian coverage, Street View and recognizes local landmarks but requires an API key from <a href="https://console.cloud.google.com" target="_blank">Google Cloud Console</a>. <strong>Mapbox</strong> is a middle ground with good coverage and a free tier.
      </div>
      <div class="row mb-3">
        <div class="col-md-4">
          <label class="form-label fw-semibold">Map Provider</label>
          <select class="form-select" name="map_provider" id="mapProviderSelect" onchange="toggleApiKey()">
            <option value="osm"     <?= ($map_provider??'osm')==='osm'    ?'selected':'' ?>>OpenStreetMap (Free, No Key)</option>
            <option value="google"  <?= ($map_provider??'')==='google'     ?'selected':'' ?>>Google Maps (API Key Required)</option>
            <option value="mapbox"  <?= ($map_provider??'')==='mapbox'     ?'selected':'' ?>>Mapbox (API Key Required)</option>
          </select>
        </div>
        <div class="col-md-8" id="apiKeyField" style="display:<?= in_array($map_provider??'osm',['google','mapbox'])?'block':'none' ?>">
          <label class="form-label fw-semibold">API Key <span class="text-danger">*</span></label>
          <div class="input-group">
            <input type="text" class="form-control" name="map_api_key" id="mapApiKey" value="<?= esc($map_api_key??'') ?>" placeholder="Paste your API key here">
            <button class="btn btn-outline-secondary" type="button" onclick="toggleKeyVisibility()"><i class="fas fa-eye" id="keyEyeIcon"></i></button>
          </div>
          <div class="form-text" id="apiKeyHint"></div>
        </div>
      </div>

      <div class="row mb-3" id="mapOptionsRow">
        <div class="col-md-3">
          <div class="form-check form-switch mt-2">
            <input class="form-check-input" type="checkbox" name="map_street_view" value="1" id="streetViewToggle" <?= ($map_street_view??'1')==='1'?'checked':'' ?>>
            <label class="form-check-label fw-semibold" for="streetViewToggle">Enable Street View</label>
          </div>
          <div class="form-text">Google Maps only</div>
        </div>
        <div class="col-md-3">
          <div class="form-check form-switch mt-2">
            <input class="form-check-input" type="checkbox" name="map_fullscreen" value="1" id="fullscreenToggle" <?= ($map_fullscreen??'1')==='1'?'checked':'' ?>>
            <label class="form-check-label fw-semibold" for="fullscreenToggle">Full Screen Button</label>
          </div>
          <div class="form-text">Show fullscreen control on map</div>
        </div>
      </div>

      <!-- Provider-specific help -->
      <div id="providerHelp" class="mb-3"></div>

      <div class="mt-4">
        <button type="submit" class="btn btn-primary px-5"><i class="fas fa-save me-2"></i>Save Settings</button>
      </div>
    </form>
  </div>
</div>
</div></div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function toggleApiKey() {
    var provider = $('#mapProviderSelect').val();
    var needsKey = provider === 'google' || provider === 'mapbox';
    $('#apiKeyField').toggle(needsKey);

    var hints = {
        'google': 'Enable <strong>Maps JavaScript API</strong> and <strong>Places API</strong> in Google Cloud Console. Free up to 28,000 map loads/month.',
        'mapbox': 'Get your public token from <a href="https://account.mapbox.com" target="_blank">account.mapbox.com</a>. Free up to 50,000 map loads/month.',
        'osm':    ''
    };
    $('#apiKeyHint').html(hints[provider] || '');

    var helpTexts = {
        'google':  '<div class="alert alert-warning py-2" style="font-size:.82rem"><i class="fas fa-key me-1"></i><strong>Google Maps setup:</strong> Go to <a href="https://console.cloud.google.com" target="_blank">console.cloud.google.com</a> → Create Project → Enable <strong>Maps JavaScript API</strong> + <strong>Places API</strong> → Credentials → Create API Key. Add billing account (free tier covers normal usage).</div>',
        'mapbox':  '<div class="alert alert-info py-2" style="font-size:.82rem"><i class="fas fa-key me-1"></i><strong>Mapbox setup:</strong> Sign up at <a href="https://mapbox.com" target="_blank">mapbox.com</a> → Account → Access Tokens → Copy your default public token.</div>',
        'osm':     '<div class="alert alert-success py-2" style="font-size:.82rem"><i class="fas fa-check-circle me-1"></i><strong>OpenStreetMap</strong> requires no API key and is completely free. Note: local Nigerian landmark names may not be found by search.</div>'
    };
    $('#providerHelp').html(helpTexts[provider] || '');

    // Street View only relevant for Google
    $('#streetViewToggle').closest('.col-md-3').toggle(provider === 'google');
}

function toggleKeyVisibility() {
    var input = $('#mapApiKey');
    if (input.attr('type') === 'password') {
        input.attr('type', 'text');
        $('#keyEyeIcon').removeClass('fa-eye').addClass('fa-eye-slash');
    } else {
        input.attr('type', 'password');
        $('#keyEyeIcon').removeClass('fa-eye-slash').addClass('fa-eye');
    }
}

// Run on load
$(document).ready(function() {
    toggleApiKey();
    // Make API key hidden by default for security
    $('#mapApiKey').attr('type', 'password');
});

$('#settingsForm').on('submit', function(e) {
    e.preventDefault();
    var d = {};
    $(this).serializeArray().forEach(f => d[f.name] = f.value);
    // Handle checkboxes manually
    d['map_street_view'] = $('#streetViewToggle').is(':checked') ? '1' : '0';
    d['map_fullscreen']  = $('#fullscreenToggle').is(':checked')  ? '1' : '0';
    ajaxPost('/admin/settings/save', d);
});
</script>
<?= $this->endSection() ?>