<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/student_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<!-- Page Header -->
<div class="mb-4">
  <h5 class="fw-bold mb-1"><i class="fas fa-building me-2 text-primary"></i>Organization Request</h5>
  <p class="text-muted" style="font-size:.87rem">Request to be placed at an organization for your SIWES industrial training. Your coordinator will review and approve your request.</p>
</div>

<!-- How it works -->
<div class="card mb-4" style="border-left:4px solid #1a3c6b">
  <div class="card-body py-3">
    <h6 class="fw-bold mb-2" style="color:#1a3c6b"><i class="fas fa-info-circle me-2"></i>How It Works</h6>
    <div class="row g-2">
      <?php foreach([
        ['1','Select Organization','Choose from available organizations in your department or enter a new one','building'],
        ['2','Submit Request','Fill in the details and submit your request','paper-plane'],
        ['3','Coordinator Review','Your coordinator reviews and approves or rejects your request','user-check'],
        ['4','Placement Created','Once approved, your placement is created automatically','map-marker-alt'],
      ] as $step): ?>
      <div class="col-6 col-md-3">
        <div class="d-flex align-items-start gap-2">
          <div style="width:28px;height:28px;border-radius:50%;background:#1a3c6b;color:#fff;display:flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:700;flex-shrink:0"><?= $step[0] ?></div>
          <div>
            <div class="fw-semibold" style="font-size:.82rem"><?= $step[1] ?></div>
            <div class="text-muted" style="font-size:.74rem"><?= $step[2] ?></div>
          </div>
        </div>
      </div>
      <?php endforeach ?>
    </div>
  </div>
</div>

<?php if($has_pending): ?>
<!-- Already has pending request -->
<div class="alert alert-warning d-flex align-items-center gap-3 mb-4">
  <i class="fas fa-clock fa-2x text-warning"></i>
  <div>
    <div class="fw-bold">You have a pending request</div>
    <div style="font-size:.85rem">Your organization request is currently under review by your coordinator. You will be notified once a decision is made.</div>
  </div>
</div>
<?php else: ?>

<!-- Request Form -->
<div class="card mb-4">
  <div class="card-header"><i class="fas fa-plus me-2"></i>Submit Organization Request</div>
  <div class="card-body p-4">

    <!-- Tab: Pick existing or enter new -->
    <ul class="nav nav-pills mb-4" id="orgTypeTabs">
      <li class="nav-item">
        <a class="nav-link active" id="tabExistingLink" data-bs-toggle="pill" href="#tabExisting" onclick="setOrgType('existing')">
          <i class="fas fa-list me-1"></i>Pick from Available Organizations
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" id="tabNewLink" data-bs-toggle="pill" href="#tabNew" onclick="setOrgType('new')">
          <i class="fas fa-plus me-1"></i>Enter New Organization
        </a>
      </li>
    </ul>

    <form id="orgRequestForm"><?= csrf_field() ?>
      <input type="hidden" name="existing_org_id" id="existingOrgId" value="">
      <input type="hidden" name="org_type" id="orgType" value="existing">

      <div class="tab-content">

        <!-- EXISTING ORG TAB -->
        <div class="tab-pane fade show active" id="tabExisting">
          <?php if(empty($organizations)): ?>
          <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>No organizations are available in your department yet. Please use the <strong>Enter New Organization</strong> tab to submit a request.
          </div>
          <?php else: ?>
          <p class="text-muted mb-3" style="font-size:.85rem"><i class="fas fa-hand-pointer me-1"></i>Select an organization from the list below. Click on one to select it.</p>
          <div class="row g-3 mb-3" id="orgCardList">
            <?php foreach($organizations as $o): ?>
            <div class="col-md-6 col-lg-4">
              <div class="org-card p-3 border rounded" style="cursor:pointer;transition:.2s" onclick="selectOrg(<?= $o['id'] ?>, '<?= esc($o['organization_name']) ?>')" id="orgCard<?= $o['id'] ?>">
                <div class="d-flex align-items-start gap-2">
                  <div style="width:40px;height:40px;border-radius:8px;background:#dbeafe;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="fas fa-building" style="color:#1e40af"></i>
                  </div>
                  <div class="flex-grow-1">
                    <div class="fw-semibold" style="font-size:.87rem"><?= esc($o['organization_name']) ?></div>
                    <?php if($o['address']??false): ?>
                    <div class="text-muted" style="font-size:.76rem"><i class="fas fa-map-marker-alt me-1"></i><?= esc(mb_strimwidth($o['address'],0,60,'...')) ?></div>
                    <?php endif ?>
                    <?php if($o['phone']??false): ?>
                    <div class="text-muted" style="font-size:.76rem"><i class="fas fa-phone me-1"></i><?= esc($o['phone']) ?></div>
                    <?php endif ?>
                    <?php if(!empty($o['latitude']) && !empty($o['longitude'])): ?>
                    <span class="badge badge-approved mt-1" style="font-size:.68rem"><i class="fas fa-map-marker-alt me-1"></i>Location Set</span>
                    <?php endif ?>
                  </div>
                </div>
              </div>
            </div>
            <?php endforeach ?>
          </div>

          <!-- Selected org display -->
          <div class="d-none p-3 rounded mb-3" id="selectedOrgDisplay" style="background:#d1fae5;border:2px solid #22c55e">
            <div class="d-flex align-items-center gap-2">
              <i class="fas fa-check-circle text-success fa-lg"></i>
              <div>
                <div class="fw-bold text-success" style="font-size:.87rem">Selected: <span id="selectedOrgName"></span></div>
                <div class="text-muted" style="font-size:.76rem">Click another organization to change selection</div>
              </div>
            </div>
          </div>
          <?php endif ?>
        </div>

        <!-- NEW ORG TAB -->
        <div class="tab-pane fade" id="tabNew">
          <div class="alert alert-warning py-2 mb-3" style="font-size:.82rem">
            <i class="fas fa-exclamation-triangle me-1"></i>
            Only submit a new organization if it is not in the available list above. Your coordinator will verify the organization.
          </div>
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label fw-semibold">Organization Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="organization_name" id="orgNameInput" placeholder="Full official name of the organization">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Contact Person</label>
              <input type="text" class="form-control" name="contact_person" placeholder="Name of your supervisor or HR contact">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Phone Number</label>
              <input type="text" class="form-control" name="phone" placeholder="Organization phone number">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Email Address</label>
              <input type="email" class="form-control" name="email" placeholder="Organization email">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Address</label>
              <input type="text" class="form-control" name="address" placeholder="Physical address of organization">
            </div>

            <!-- Map Picker for new org -->
            <div class="col-12">
              <label class="form-label fw-semibold">Pin Location on Map <span class="text-muted" style="font-size:.78rem">(optional but recommended)</span></label>
              <?= view('partials/map_picker', ['mapPickerId' => 'reqMap', 'mapHeight' => '260px']) ?>
              <input type="hidden" name="latitude"  id="reqMapHiddenLat">
              <input type="hidden" name="longitude" id="reqMapHiddenLng">
            </div>
          </div>
        </div>
      </div>

      <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary px-4" id="submitOrgBtn">
          <i class="fas fa-paper-plane me-2"></i>Submit Request
        </button>
        <div class="text-muted align-self-center" style="font-size:.8rem">Your coordinator will be notified of your request.</div>
      </div>
    </form>
  </div>
</div>

<?php endif ?>

<!-- Previous Requests -->
<?php if(!empty($requests)): ?>
<div class="card">
  <div class="card-header"><i class="fas fa-history me-2"></i>Your Previous Requests</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead><tr><th>Organization</th><th>Contact</th><th>Status</th><th>Submitted</th><th>Remarks</th></tr></thead>
      <tbody>
      <?php foreach($requests as $r):
        $bc = match($r['status']) {'Approved'=>'badge-approved','Rejected'=>'badge-rejected',default=>'badge-pending'};
      ?>
      <tr>
        <td class="fw-semibold"><?= esc($r['organization_name']) ?></td>
        <td style="font-size:.83rem"><?= esc($r['contact_person']??'--') ?></td>
        <td><span class="badge <?= $bc ?>"><?= $r['status'] ?></span></td>
        <td style="font-size:.82rem"><?= formatDate($r['created_at']) ?></td>
        <td style="font-size:.82rem"><?= $r['remarks'] ? esc($r['remarks']) : '<span class="text-muted">--</span>' ?></td>
      </tr>
      <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif ?>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<style>
.org-card:hover { border-color:#1a3c6b !important; background:#f0f4ff; }
.org-card.selected { border-color:#22c55e !important; background:#f0fdf4; }
</style>
<script>
var currentOrgType = 'existing';
var selectedOrgId  = null;

function setOrgType(type) {
    currentOrgType = type;
    document.getElementById('orgType').value = type;
    if (type === 'existing') {
        document.getElementById('existingOrgId').value = selectedOrgId || '';
    } else {
        document.getElementById('existingOrgId').value = '';
    }
}

function selectOrg(id, name) {
    // Deselect all
    document.querySelectorAll('.org-card').forEach(function(el) {
        el.classList.remove('selected');
    });
    // Select clicked
    document.getElementById('orgCard'+id).classList.add('selected');
    selectedOrgId = id;
    document.getElementById('existingOrgId').value = id;
    document.getElementById('selectedOrgName').textContent = name;
    document.getElementById('selectedOrgDisplay').classList.remove('d-none');
}

// Sync map coords to hidden fields for form submission
function syncMapCoords() {
    var lat = document.getElementById('reqMapLat');
    var lng = document.getElementById('reqMapLng');
    if (lat) document.getElementById('reqMapHiddenLat').value = lat.value;
    if (lng) document.getElementById('reqMapHiddenLng').value = lng.value;
}

$('#orgRequestForm').on('submit', function(e) {
    e.preventDefault();
    var orgType = document.getElementById('orgType').value;

    if (orgType === 'existing') {
        if (!selectedOrgId) {
            Swal.fire({icon:'warning', title:'Select Organization', text:'Please select an organization from the list or switch to "Enter New Organization" tab.'});
            return;
        }
    } else {
        var orgName = document.getElementById('orgNameInput').value.trim();
        if (!orgName) {
            Swal.fire({icon:'warning', title:'Required', text:'Please enter the organization name.'});
            return;
        }
        syncMapCoords();
    }

    var d = {}; $(this).serializeArray().forEach(f => d[f.name] = f.value);
    ajaxPost('/student/org-requests/submit', d, function() {
        setTimeout(() => location.reload(), 2000);
    });
});

// Init map when new org tab is opened
document.getElementById('tabNewLink').addEventListener('shown.bs.tab', function() {
    if (window['mapInit_reqMap']) {
        window['mapInit_reqMap'](null, null);
    }
});
</script>
<?= $this->endSection() ?>