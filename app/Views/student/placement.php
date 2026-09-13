<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/student_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php if($placement): ?>
<div class="row g-3">
  <div class="col-md-7">
    <div class="card mb-3">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-building me-2"></i>Organization Details</span>
        <span class="badge badge-<?= strtolower($placement['status']) ?>"><?= $placement['status'] ?></span>
      </div>
      <div class="card-body">
        <h5 class="text-primary mb-3"><?= esc($placement['organization_name']) ?></h5>
        <div class="row g-2">
          <?php foreach([['Address',$placement['address']??'--'],['Start Date',formatDate($placement['placement_start_date']??'')],['End Date',formatDate($placement['placement_end_date']??'')]] as $f): ?>
          <div class="col-12 col-md-6"><div class="p-2 bg-light rounded"><small class="text-muted d-block" style="font-size:.7rem"><?= $f[0] ?></small><span style="font-size:.88rem;font-weight:600"><?= esc($f[1]) ?></span></div></div>
          <?php endforeach ?>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-5">
    <div class="card">
      <div class="card-header"><i class="fas fa-user-check me-2"></i>Assigned Supervisor</div>
      <div class="card-body">
        <?php if($placement['supervisor_name']??false): ?>
        <div class="text-center mb-3">
          <div style="width:56px;height:56px;border-radius:50%;background:#1a3c6b;color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:1.2rem;font-weight:700"><?= strtoupper(substr($placement['supervisor_name'],0,1)) ?></div>
          <div class="fw-bold mt-2"><?= esc($placement['supervisor_name']) ?></div>
        </div>
        <div class="row g-2">
          <?php foreach([['Email',$placement['supervisor_email']??'--'],['Phone',$placement['supervisor_phone']??'--']] as $f): ?>
          <div class="col-6"><div class="p-2 bg-light rounded"><small class="text-muted d-block" style="font-size:.7rem"><?= $f[0] ?></small><span style="font-size:.83rem"><?= esc($f[1]) ?></span></div></div>
          <?php endforeach ?>
        </div>
        <?php else: ?><div class="text-center py-3 text-muted"><i class="fas fa-user-clock fa-2x mb-2 d-block"></i>No supervisor assigned yet.</div><?php endif ?>
      </div>
    </div>
  </div>
</div>
<?php else: ?>
<div class="text-center py-5">
  <i class="fas fa-map-marker-alt fa-4x text-muted mb-3 d-block"></i>
  <h5 class="text-muted">No Placement Found</h5>
  <p class="text-muted mb-4">You don't have an approved placement yet.</p>
  <a href="/student/org-request" class="btn btn-primary"><i class="fas fa-paper-plane me-2"></i>Submit Organization Request</a>
</div>
<?php endif ?>
<?= $this->endSection() ?>