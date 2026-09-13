<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/coordinator_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<!-- Summary -->
<div class="row g-3 mb-4">
  <?php
  $pending   = count(array_filter($placements, fn($p) => $p['status'] === 'Pending'));
  $approved  = count(array_filter($placements, fn($p) => $p['status'] === 'Approved'));
  $rejected  = count(array_filter($placements, fn($p) => $p['status'] === 'Rejected'));
  $completed = count(array_filter($placements, fn($p) => $p['status'] === 'Completed'));
  foreach([
    ['Total','layer-group',count($placements),'#dbeafe','#1e40af'],
    ['Pending','clock',$pending,'#fef3c7','#92400e'],
    ['Approved','check-circle',$approved,'#d1fae5','#065f46'],
    ['Rejected','times-circle',$rejected,'#fee2e2','#991b1b'],
  ] as $c): ?>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:<?= $c[3] ?>;color:<?= $c[4] ?>"><i class="fas fa-<?= $c[1] ?>"></i></div>
      <div><div class="stat-number"><?= $c[2] ?></div><p class="stat-label"><?= $c[0] ?></p></div>
    </div>
  </div>
  <?php endforeach ?>
</div>

<!-- Add Placement -->
<?php if(!empty($unplaced_students) && !empty($organizations)): ?>
<div class="card mb-3">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span><i class="fas fa-plus me-2"></i>Add New Placement</span>
    <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#addPlacementForm">
      <i class="fas fa-plus me-1"></i>New Placement
    </button>
  </div>
  <div class="collapse" id="addPlacementForm">
    <div class="card-body">
      <div class="alert alert-info py-2 mb-3" style="font-size:.82rem">
        <i class="fas fa-info-circle me-1"></i>
        Only students without an existing placement are listed. Supervisor assignment is handled separately by the administrator.
      </div>
      <form id="placementForm"><?= csrf_field() ?>
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label fw-semibold">Student <span class="text-danger">*</span></label>
            <select class="form-select select2" name="student_id" required>
              <option value="">Select Unplaced Student</option>
              <?php foreach($unplaced_students as $s): ?>
              <option value="<?= $s['id'] ?>"><?= esc($s['surname'].' '.$s['first_name'].' ('.$s['matric_no'].')') ?></option>
              <?php endforeach ?>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Organization <span class="text-danger">*</span></label>
            <select class="form-select select2" name="organization_id" required>
              <option value="">Select Organization</option>
              <?php foreach($organizations as $o): ?>
              <option value="<?= $o['id'] ?>"><?= esc($o['organization_name']) ?></option>
              <?php endforeach ?>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">SIWES Exercise <span class="text-danger">*</span></label>
            <select class="form-select" name="siwes_exercise_id" required>
              <option value="">Select Exercise</option>
              <?php foreach($exercises as $e): ?>
              <option value="<?= $e['id'] ?>"><?= esc($e['exercise_name']) ?></option>
              <?php endforeach ?>
            </select>
          </div>
          <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Create Placement</button>
            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#addPlacementForm">Cancel</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif ?>

<!-- Placements Table -->
<div class="card">
  <div class="card-header"><i class="fas fa-map-marker-alt me-2"></i>Placements (<?= count($placements) ?>)</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0" data-table>
      <thead>
        <tr>
          <th>#</th>
          <th>Student</th>
          <th>Matric No</th>
          <th>Organization</th>
          <th>Supervisor</th>
          <th>Source</th>
          <th>Status</th>
          <th>Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach($placements as $i => $p): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td class="fw-semibold" style="font-size:.85rem"><?= esc($p['surname'].' '.$p['first_name']) ?></td>
        <td class="text-primary"><?= esc($p['matric_no']) ?></td>
        <td style="font-size:.84rem"><?= esc($p['organization_name']??'--') ?></td>
        <td style="font-size:.83rem">
          <?php if($p['supervisor_name']): ?>
          <span class="badge badge-approved"><i class="fas fa-user-check me-1"></i><?= esc($p['supervisor_name']) ?></span>
          <?php else: ?>
          <span class="badge badge-inactive">Not Assigned</span>
          <?php endif ?>
        </td>
        <td style="font-size:.82rem">
          <?php if(($p['created_from']??'') === 'org_request'): ?>
          <span class="badge" style="background:#ede9fe;color:#5b21b6" title="Created from student org request">
            <i class="fas fa-user-graduate me-1"></i>Student Request
          </span>
          <?php else: ?>
          <span class="badge badge-inactive">
            <i class="fas fa-hand-pointer me-1"></i>Manual
          </span>
          <?php endif ?>
        </td>
        <td>
          <?php
          $bc = match($p['status']) {
              'Approved'  => 'badge-approved',
              'Pending'   => 'badge-pending',
              'Rejected'  => 'badge-rejected',
              'Completed' => 'badge-approved',
              default     => 'bg-secondary'
          };
          ?>
          <span class="badge <?= $bc ?>"><?= $p['status'] ?></span>
        </td>
        <td style="font-size:.82rem"><?= formatDate($p['created_at']) ?></td>
        <td>
          <?php if($p['status'] === 'Pending'): ?>
          <button class="btn btn-sm btn-success me-1" onclick="approvePlacement(<?= $p['id'] ?>)" title="Approve">
            <i class="fas fa-check me-1"></i>Approve
          </button>
          <button class="btn btn-sm btn-danger" onclick="rejectPlacement(<?= $p['id'] ?>)" title="Reject">
            <i class="fas fa-times me-1"></i>Reject
          </button>
          <?php elseif($p['status'] === 'Approved'): ?>
          <span class="text-success" style="font-size:.8rem"><i class="fas fa-check-circle me-1"></i>Approved</span>
          <?php elseif($p['status'] === 'Rejected'): ?>
          <span class="text-danger" style="font-size:.8rem"><i class="fas fa-times-circle me-1"></i>Rejected</span>
          <?php else: ?>
          <span class="text-muted" style="font-size:.8rem"><?= $p['status'] ?></span>
          <?php endif ?>
        </td>
      </tr>
      <?php endforeach ?>
      <?php if(empty($placements)): ?>
      <tr><td colspan="9" class="text-center text-muted py-4">
        <i class="fas fa-map-marker-alt fa-2x mb-2 d-block"></i>
        No placements yet. Students can submit organization requests which will appear here once approved.
      </td></tr>
      <?php endif ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$('#placementForm').on('submit', function(e) {
    e.preventDefault();
    var d = {}; $(this).serializeArray().forEach(f => d[f.name] = f.value);
    ajaxPost('/coordinator/placements/create', d, function() {
        $('#addPlacementForm').collapse('hide');
        location.reload();
    });
});

function approvePlacement(id) {
    Swal.fire({
        title: 'Approve Placement?',
        text: 'The student will be notified of the approval.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#16a34a',
        confirmButtonText: 'Yes, Approve'
    }).then(function(r) {
        if (!r.isConfirmed) return;
        ajaxPost('/coordinator/placements/approve/'+id, {}, function() { location.reload(); });
    });
}

function rejectPlacement(id) {
    Swal.fire({
        title: 'Reject Placement',
        input: 'textarea',
        inputLabel: 'Reason for rejection',
        inputPlaceholder: 'Enter reason so student knows what to correct...',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        confirmButtonText: 'Reject'
    }).then(function(result) {
        if (!result.isConfirmed) return;
        ajaxPost('/coordinator/placements/reject/'+id, {remarks: result.value}, function() { location.reload(); });
    });
}
</script>
<?= $this->endSection() ?>