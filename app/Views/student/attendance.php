<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/student_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php
$eligible  = $eligibility['status'] ?? false;
$alreadyIn = !empty($today_record);
$siwesActive = $eligible && !$alreadyIn;
?>

<!-- ── ANALYTICS STRIP ─────────────────────────────────────────────── -->
<?php if($analytics): ?>
<div class="row g-3 mb-4">
  <?php $ac=[['Total Days','calendar-check',$analytics['total_present'],'#dbeafe','#1e40af'],['Missed','calendar-times',$analytics['missed'],'#fee2e2','#991b1b'],['This Month','calendar-day',$analytics['this_month_present'],'#d1fae5','#065f46'],['Attendance','percent',$analytics['percentage'].'%','#fef3c7','#92400e']]; foreach($ac as $s): ?>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:<?= $s[3] ?>;color:<?= $s[4] ?>"><i class="fas fa-<?= $s[1] ?>"></i></div>
      <div><div class="stat-number"><?= $s[2] ?></div><p class="stat-label"><?= $s[0] ?></p></div>
    </div>
  </div>
  <?php endforeach ?>
</div>
<?php endif ?>

<!-- ── COUNTDOWN (before start) ───────────────────────────────────── -->
<?php if($countdown): ?>
<div class="card mb-4" style="background:linear-gradient(135deg,#1a3c6b,#1e5096);color:#fff;border:none">
  <div class="card-body text-center py-4">
    <i class="fas fa-hourglass-start fa-2x mb-2"></i>
    <h5 class="mb-3">SIWES Starts In</h5>
    <div class="d-flex justify-content-center gap-3" id="countdown" data-target="<?= $exercise['start_date'] ?? '' ?>T08:00:00">
      <?php foreach([[$countdown['days'],'Days'],[$countdown['hours'],'Hours'],[$countdown['minutes'],'Mins'],[$countdown['seconds'],'Secs']] as $cu): ?>
      <div style="background:rgba(255,255,255,.15);border-radius:10px;padding:14px 20px;min-width:72px">
        <div style="font-size:1.8rem;font-weight:700;line-height:1" class="cd-<?= strtolower($cu[1]) ?>"><?= str_pad($cu[0],2,'0',STR_PAD_LEFT) ?></div>
        <div style="font-size:.68rem;opacity:.8;text-transform:uppercase"><?= $cu[1] ?></div>
      </div>
      <?php endforeach ?>
    </div>
  </div>
</div>
<?php endif ?>

<!-- ── ALREADY CHECKED IN ─────────────────────────────────────────── -->
<?php if($alreadyIn): ?>
<div class="alert d-flex align-items-center gap-3 mb-4 <?= $today_record['status']==='Present'?'alert-success':'alert-danger' ?>" style="border-radius:12px;font-size:.95rem">
  <i class="fas fa-<?= $today_record['status']==='Present'?'check-circle fa-2x':'times-circle fa-2x' ?>"></i>
  <div>
    <?php if($today_record['status']==='Present'): ?>
    <div class="fw-bold">Attendance Recorded ✓</div>
    <div>Checked in at <strong><?= date('h:i A', strtotime($today_record['check_in_time'])) ?></strong> &mdash; Distance: <?= number_format($today_record['distance'],1) ?>m</div>
    <?php else: ?>
    <div class="fw-bold">Attendance Rejected</div>
    <div><?= esc($today_record['rejection_reason']) ?></div>
    <?php endif ?>
  </div>
  <a href="/student/attendance/history" class="btn btn-outline-<?= $today_record['status']==='Present'?'success':'danger' ?> btn-sm ms-auto">View History</a>
</div>
<?php endif ?>

<!-- ── NOT ELIGIBLE MESSAGE ───────────────────────────────────────── -->
<?php if(!$eligible && !$alreadyIn): ?>
<div class="alert alert-warning d-flex align-items-center gap-3 mb-4" style="border-radius:12px">
  <i class="fas fa-exclamation-triangle fa-2x"></i>
  <div><div class="fw-bold">Cannot Mark Attendance</div><div><?= esc($eligibility['message'] ?? 'You are not eligible to mark attendance at this time.') ?></div></div>
</div>
<?php endif ?>

<div class="row g-3">
  <!-- ── LEFT: PLACEMENT + GPS ──────────────────────────────────────── -->
  <div class="col-lg-5">
    <!-- Placement Card -->
    <?php if($placement): ?>
    <div class="card mb-3">
      <div class="card-header"><i class="fas fa-building me-2"></i>My Placement</div>
      <div class="card-body">
        <div class="fw-bold text-primary mb-1"><?= esc($placement['organization_name']) ?></div>
        <?php if($placement['address']??false): ?><div class="text-muted mb-2" style="font-size:.83rem"><i class="fas fa-location-dot me-1"></i><?= esc($placement['address']) ?></div><?php endif ?>
        <div style="font-size:.82rem"><i class="fas fa-user-check me-1 text-muted"></i>Supervisor: <?= esc($placement['supervisor_name']??'Not assigned') ?></div>
        <?php if($placement['latitude']&&$placement['longitude']): ?>
        <div class="mt-2 p-2 bg-light rounded" style="font-size:.78rem"><i class="fas fa-map-pin me-1 text-success"></i>GPS: <?= $placement['latitude'] ?>, <?= $placement['longitude'] ?></div>
        <?php else: ?><div class="mt-2 text-warning" style="font-size:.79rem"><i class="fas fa-exclamation-triangle me-1"></i>No GPS coordinates for this organization</div><?php endif ?>
      </div>
    </div>
    <?php endif ?>

    <!-- GPS Verification Card -->
    <div class="card mb-3" id="gpsCard">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-location-crosshairs me-2"></i>GPS Verification</span>
        <span class="badge" id="gpsStatusBadge" style="background:#e2e8f0;color:#64748b">Not Verified</span>
      </div>
      <div class="card-body text-center py-4" id="gpsBody">
        <i class="fas fa-location-crosshairs fa-3x text-muted mb-3 d-block"></i>
        <p class="text-muted mb-3">Your location will be verified when you start the attendance process.</p>
        <?php if($siwesActive): ?>
        <button class="btn btn-primary" id="btnGetGPS" onclick="startAttendanceFlow()">
          <i class="fas fa-location-dot me-2"></i>Start Attendance Check-in
        </button>
        <?php else: ?>
        <button class="btn btn-secondary" disabled><i class="fas fa-lock me-2"></i>Not Available</button>
        <?php endif ?>
      </div>
      <div class="card-body d-none" id="gpsResult">
        <div class="row g-2">
          <div class="col-6"><div class="p-2 bg-light rounded text-center"><small class="text-muted d-block" style="font-size:.7rem">LATITUDE</small><span class="fw-bold" id="dispLat">--</span></div></div>
          <div class="col-6"><div class="p-2 bg-light rounded text-center"><small class="text-muted d-block" style="font-size:.7rem">LONGITUDE</small><span class="fw-bold" id="dispLng">--</span></div></div>
          <div class="col-6"><div class="p-2 bg-light rounded text-center"><small class="text-muted d-block" style="font-size:.7rem">ACCURACY</small><span class="fw-bold" id="dispAcc">--</span></div></div>
          <div class="col-6"><div class="p-2 bg-light rounded text-center"><small class="text-muted d-block" style="font-size:.7rem">DISTANCE</small><span class="fw-bold" id="dispDist">--</span></div></div>
        </div>
      </div>
    </div>

    <!-- Exercise Info -->
    <?php if($exercise): ?>
    <div class="card">
      <div class="card-header"><i class="fas fa-cogs me-2"></i>Exercise Info</div>
      <div class="card-body py-2">
        <div class="row g-2">
          <?php foreach([['Exercise',$exercise['exercise_name']],['Start',formatDate($exercise['start_date'])],['End',formatDate($exercise['end_date'])],['Radius',$exercise['attendance_radius'].'m']] as $f): ?>
          <div class="col-6"><div class="p-2 bg-light rounded"><small class="text-muted d-block" style="font-size:.7rem"><?= $f[0] ?></small><span style="font-size:.83rem;font-weight:600"><?= esc($f[1]) ?></span></div></div>
          <?php endforeach ?>
        </div>
      </div>
    </div>
    <?php endif ?>
  </div>

  <!-- ── RIGHT: SELFIE + SUBMIT ─────────────────────────────────────── -->
  <div class="col-lg-7">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-camera me-2"></i>Selfie Capture</span>
        <span class="badge" id="selfieStatusBadge" style="background:#e2e8f0;color:#64748b">Not Captured</span>
      </div>
      <div class="card-body d-flex flex-column align-items-center justify-content-center" style="min-height:360px">
        <!-- Idle state -->
        <div id="selfieIdle" class="text-center">
          <i class="fas fa-camera fa-4x text-muted mb-3 d-block"></i>
          <p class="text-muted">Camera will open after GPS verification.</p>
        </div>
        <!-- Camera active -->
        <div id="selfieCamera" class="d-none w-100 text-center">
          <video id="videoStream" autoplay playsinline muted style="width:100%;max-width:420px;border-radius:12px;border:3px solid #1a3c6b"></video>
          <div class="mt-3 d-flex gap-2 justify-content-center">
            <button class="btn btn-danger" onclick="stopCamera()"><i class="fas fa-stop me-1"></i>Cancel</button>
            <button class="btn btn-primary px-4" onclick="capturePhoto()"><i class="fas fa-camera me-2"></i>Capture Photo</button>
          </div>
        </div>
        <!-- Preview -->
        <div id="selfiePreview" class="d-none w-100 text-center">
          <canvas id="photoCanvas" style="width:100%;max-width:420px;border-radius:12px;border:3px solid #1a3c6b"></canvas>
          <div class="mt-3 d-flex gap-2 justify-content-center">
            <button class="btn btn-outline-secondary" onclick="retakePhoto()"><i class="fas fa-redo me-1"></i>Retake</button>
            <button class="btn btn-success px-4" onclick="confirmPhoto()"><i class="fas fa-check me-2"></i>Use This Photo</button>
          </div>
        </div>
        <!-- Confirmed -->
        <div id="selfieConfirmed" class="d-none w-100 text-center">
          <div class="position-relative d-inline-block">
            <img id="confirmedImg" src="" style="width:240px;height:240px;border-radius:50%;object-fit:cover;border:4px solid #22c55e">
            <div style="position:absolute;bottom:8px;right:8px;width:36px;height:36px;background:#22c55e;border-radius:50%;display:flex;align-items:center;justify-content:center"><i class="fas fa-check text-white"></i></div>
          </div>
          <div class="mt-3 text-success fw-bold">Selfie captured!</div>
          <button class="btn btn-outline-secondary btn-sm mt-2" onclick="retakePhoto()"><i class="fas fa-redo me-1"></i>Retake</button>
        </div>
      </div>

      <!-- Submit button -->
      <div class="card-footer bg-white border-top pt-3 pb-4 text-center">
        <button id="btnSubmitAttendance" class="btn btn-success btn-lg px-5" disabled onclick="submitAttendance()">
          <i class="fas fa-check-circle me-2"></i>Submit Attendance
        </button>
        <div class="mt-2" style="font-size:.78rem;color:#64748b" id="submitHint">Complete GPS verification and selfie to enable</div>
        <!-- Hidden data -->
        <input type="hidden" id="hidLat">
        <input type="hidden" id="hidLng">
        <input type="hidden" id="hidAcc">
        <input type="hidden" id="hidSelfie">
      </div>
    </div>
  </div>
</div>

<div class="mt-3 text-end">
  <a href="/student/attendance/history" class="btn btn-outline-primary btn-sm"><i class="fas fa-history me-1"></i>View Attendance History</a>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let gpsVerified   = false;
let selfieCapured = false;
let mediaStream   = null;
let capturedData  = null;
const orgLat = <?= $placement['latitude']  ?? 'null' ?>;
const orgLng = <?= $placement['longitude'] ?? 'null' ?>;
const allowedRadius = <?= $exercise['attendance_radius'] ?? 100 ?>;
const isEligible = <?= ($siwesActive && !$alreadyIn) ? 'true' : 'false' ?>;

// ── Live countdown timer ───────────────────────────────────────────────
<?php if($countdown): ?>
(function() {
  const target = new Date('<?= $exercise['start_date'] ?>T08:00:00').getTime();
  function tick() {
    const diff = target - Date.now();
    if (diff <= 0) return;
    const d = Math.floor(diff/86400000), h = Math.floor((diff%86400000)/3600000),
          m = Math.floor((diff%3600000)/60000), s = Math.floor((diff%60000)/1000);
    document.querySelector('.cd-days').textContent  = String(d).padStart(2,'0');
    document.querySelector('.cd-hours').textContent = String(h).padStart(2,'0');
    document.querySelector('.cd-mins').textContent  = String(m).padStart(2,'0');
    document.querySelector('.cd-secs').textContent  = String(s).padStart(2,'0');
  }
  tick(); setInterval(tick, 1000);
})();
<?php endif ?>

// ── STEP 1: Eligibility pre-check + GPS ───────────────────────────────
function startAttendanceFlow() {
  if (!isEligible) return;
  $('#btnGetGPS').html('<span class="spinner-border spinner-border-sm me-2"></span>Checking eligibility...').prop('disabled', true);
  $.post('/student/attendance/check-eligibility', {'<?= csrf_token() ?>': CSRF}, function(r) {
    if (r.csrf_hash) CSRF = r.csrf_hash;
    if (!r.status) {
      $('#btnGetGPS').html('<i class="fas fa-location-dot me-2"></i>Start Attendance Check-in').prop('disabled', false);
      Swal.fire({icon:'error', title:'Not Eligible', text: r.message}); return;
    }
    getGPS();
  }, 'json').fail(function() { $('#btnGetGPS').prop('disabled', false); });
}

// ── STEP 2: GPS capture ───────────────────────────────────────────────
function getGPS() {
  $('#btnGetGPS').html('<span class="spinner-border spinner-border-sm me-2"></span>Getting location...').prop('disabled', true);
  if (!navigator.geolocation) {
    Swal.fire({icon:'warning', title:'Not Supported', text:'Geolocation is not supported by your browser.'});
    $('#btnGetGPS').html('<i class="fas fa-location-dot me-2"></i>Start Attendance Check-in').prop('disabled', false); return;
  }
  navigator.geolocation.getCurrentPosition(
    function(pos) { onGPSSuccess(pos); },
    function(err) {
      const msgs = {1:'Location access was denied. Please allow location access in your browser settings.',
                    2:'Unable to determine your location. Please try again.',
                    3:'Location request timed out. Please try again.'};
      Swal.fire({icon:'error', title:'Location Error', text: msgs[err.code] || 'Location error.'});
      $('#btnGetGPS').html('<i class="fas fa-location-dot me-2"></i>Retry Location').prop('disabled', false);
    },
    {enableHighAccuracy: true, timeout: 15000, maximumAge: 0}
  );
}

function onGPSSuccess(pos) {
  const lat = pos.coords.latitude, lng = pos.coords.longitude, acc = pos.coords.accuracy;
  $('#hidLat').val(lat); $('#hidLng').val(lng); $('#hidAcc').val(acc);
  $('#dispLat').text(lat.toFixed(6)); $('#dispLng').text(lng.toFixed(6));
  $('#dispAcc').text(acc.toFixed(1) + 'm');

  // Local distance preview
  let distText = 'N/A (no org GPS)';
  if (orgLat && orgLng) {
    const dist = haversine(lat, lng, orgLat, orgLng);
    distText = dist.toFixed(1) + 'm';
    if (dist > allowedRadius) {
      $('#gpsResult').removeClass('d-none');
      $('#dispDist').text(distText).css('color','#dc3545');
      $('#gpsStatusBadge').text('Outside Radius').css({background:'#fee2e2',color:'#991b1b'});
      Swal.fire({icon:'error', title:'Outside Area',
        text: `You are ${dist.toFixed(0)}m from the organization. Allowed radius: ${allowedRadius}m.\nMove closer and try again.`});
      $('#btnGetGPS').html('<i class="fas fa-redo me-2"></i>Retry Location').prop('disabled', false);
      return;
    }
    $('#dispDist').text(distText).css('color','#16a34a');
  }

  // GPS passed — show results, open camera
  $('#gpsBody').addClass('d-none');
  $('#gpsResult').removeClass('d-none');
  $('#gpsStatusBadge').text('Verified ✓').css({background:'#d1fae5',color:'#065f46'});
  gpsVerified = true;
  openCamera();
}

// ── STEP 3: Camera ────────────────────────────────────────────────────
function openCamera() {
  $('#selfieIdle').addClass('d-none');
  $('#selfieCamera').removeClass('d-none');
  navigator.mediaDevices.getUserMedia({video:{facingMode:'user', width:{ideal:640}, height:{ideal:480}}, audio:false})
    .then(function(stream) { mediaStream = stream; document.getElementById('videoStream').srcObject = stream; })
    .catch(function() {
      Swal.fire({icon:'error', title:'Camera Error', text:'Could not access camera. Please allow camera access.'});
      $('#selfieCamera').addClass('d-none'); $('#selfieIdle').removeClass('d-none');
    });
}

function capturePhoto() {
  const video   = document.getElementById('videoStream');
  const canvas  = document.getElementById('photoCanvas');
  canvas.width  = video.videoWidth  || 640;
  canvas.height = video.videoHeight || 480;
  canvas.getContext('2d').drawImage(video, 0, 0);
  stopMediaStream();
  $('#selfieCamera').addClass('d-none');
  $('#selfiePreview').removeClass('d-none');
}

function retakePhoto() {
  capturedData = null; selfieCapured = false;
  $('#selfiePreview, #selfieConfirmed').addClass('d-none');
  $('#selfieStatusBadge').text('Not Captured').css({background:'#e2e8f0',color:'#64748b'});
  updateSubmitBtn();
  openCamera();
}

function confirmPhoto() {
  const canvas = document.getElementById('photoCanvas');
  capturedData = canvas.toDataURL('image/jpeg', 0.85);
  $('#hidSelfie').val(capturedData);
  document.getElementById('confirmedImg').src = capturedData;
  selfieCapured = true;
  $('#selfiePreview').addClass('d-none');
  $('#selfieConfirmed').removeClass('d-none');
  $('#selfieStatusBadge').text('Captured ✓').css({background:'#d1fae5',color:'#065f46'});
  updateSubmitBtn();
}

function stopCamera() {
  stopMediaStream();
  $('#selfieCamera').addClass('d-none');
  $('#selfieIdle').removeClass('d-none');
}

function stopMediaStream() {
  if (mediaStream) { mediaStream.getTracks().forEach(t => t.stop()); mediaStream = null; }
}

// ── STEP 4: Enable submit ─────────────────────────────────────────────
function updateSubmitBtn() {
  const ok = gpsVerified && selfieCapured;
  $('#btnSubmitAttendance').prop('disabled', !ok);
  $('#submitHint').text(ok ? 'Ready to submit!' : 'Complete GPS verification and selfie to enable');
}

// ── STEP 5: Submit attendance ─────────────────────────────────────────
function submitAttendance() {
  if (!gpsVerified || !selfieCapured) { Swal.fire({icon:'warning', title:'Not Ready', text:'Please complete GPS and selfie.'}); return; }
  Swal.fire({title:'Submit Attendance?', icon:'question', showCancelButton:true, confirmButtonColor:'#16a34a', confirmButtonText:'Yes, submit!'})
    .then(result => {
      if (!result.isConfirmed) return;
      showLoader();
      $.post('/student/attendance/submit', {
        latitude:   $('#hidLat').val(),
        longitude:  $('#hidLng').val(),
        accuracy:   $('#hidAcc').val(),
        selfie_data:$('#hidSelfie').val(),
        '<?= csrf_token() ?>': CSRF
      }, function(r) {
        if (r.csrf_hash) CSRF = r.csrf_hash;
        hideLoader();
        if (r.status) {
          Swal.fire({icon:'success', title:'Attendance Recorded!',
            html:`<b>${r.data.time}</b> on ${r.data.date}<br><small>Distance from org: ${r.data.distance}m</small>`,
            confirmButtonColor:'#16a34a'}).then(() => location.reload());
        } else {
          Swal.fire({icon:'error', title:'Attendance Failed', text: r.message});
        }
      }, 'json').fail(function() { hideLoader(); Swal.fire({icon:'error', title:'Error', text:'Server error. Please try again.'}); });
    });
}

// ── Haversine (client-side preview only) ──────────────────────────────
function haversine(lat1, lon1, lat2, lon2) {
  const R=6371000, dLat=(lat2-lat1)*Math.PI/180, dLon=(lon2-lon1)*Math.PI/180;
  const a=Math.sin(dLat/2)**2+Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*Math.sin(dLon/2)**2;
  return R*2*Math.atan2(Math.sqrt(a),Math.sqrt(1-a));
}
</script>
<?= $this->endSection() ?>