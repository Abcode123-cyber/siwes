<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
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

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span><i class="fas fa-map-marker-alt me-2"></i>All Placements</span>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0" data-table>
      <thead>
        <tr>
          <th>#</th>
          <th>Student</th>
          <th>Matric No</th>
          <th>Organization</th>
          <th>Supervisor</th>
          <th>Created By</th>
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
          <?php if($p['supervisor_name']??false): ?>
          <span class="badge badge-approved"><?= esc($p['supervisor_name']) ?></span>
          <?php else: ?>
          <span class="badge badge-inactive">Not Assigned</span>
          <?php endif ?>
        </td>
        <td style="font-size:.82rem">
          <?php if($p['created_from'] === 'org_request' && $p['source_matric']): ?>
          <span class="badge" style="background:#ede9fe;color:#5b21b6"><i class="fas fa-user-graduate me-1"></i><?= esc($p['source_matric']) ?></span>
          <?php elseif($p['created_by']): ?>
          <span class="badge badge-inactive"><i class="fas fa-user-shield me-1"></i>Staff</span>
          <?php else: ?>
          <span class="text-muted">--</span>
          <?php endif ?>
        </td>
        <td style="font-size:.82rem">
          <?php if($p['created_from'] === 'org_request'): ?>
          <span class="badge" style="background:#fef3c7;color:#92400e"><i class="fas fa-file-alt me-1"></i>Org Request</span>
          <?php else: ?>
          <span class="badge badge-inactive"><i class="fas fa-hand-pointer me-1"></i>Manual</span>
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
          <button class="btn btn-sm btn-success me-1" onclick="approvePlacement(<?= $p['id'] ?>)" title="Approve"><i class="fas fa-check me-1"></i>Approve</button>
          <button class="btn btn-sm btn-danger"       onclick="rejectPlacement(<?= $p['id'] ?>)"  title="Reject"><i class="fas fa-times me-1"></i>Reject</button>
          <?php else: ?>
          <span class="text-muted" style="font-size:.8rem"><?= $p['status'] ?></span>
          <?php endif ?>
        </td>
      </tr>
      <?php endforeach ?>
      <?php if(empty($placements)): ?>
      <tr><td colspan="10" class="text-center text-muted py-4"><i class="fas fa-inbox fa-2x mb-2 d-block"></i>No placements found.</td></tr>
      <?php endif ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function approvePlacement(id) {
    Swal.fire({title:'Approve Placement?',text:'Student will be notified.',icon:'question',showCancelButton:true,confirmButtonColor:'#16a34a',confirmButtonText:'Yes, Approve'})
    .then(function(r){ if(r.isConfirmed) ajaxPost('/admin/siwes/placements/approve/'+id,{},()=>location.reload()); });
}
function rejectPlacement(id) {
    Swal.fire({title:'Reject Placement?',icon:'warning',showCancelButton:true,confirmButtonColor:'#dc2626',confirmButtonText:'Yes, Reject'})
    .then(function(r){ if(r.isConfirmed) ajaxPost('/admin/siwes/placements/reject/'+id,{},()=>location.reload()); });
}
</script>
<?= $this->endSection() ?>