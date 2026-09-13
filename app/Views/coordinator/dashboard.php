<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/coordinator_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php if($department): ?>
<div class="alert alert-primary py-2 mb-3" style="font-size:.85rem">
  <i class="fas fa-building me-2"></i>Managing: <strong><?= esc($department['name']) ?></strong> Department
</div>
<?php endif ?>
<div class="row g-3 mb-4">
  <?php $stats=[['Department Students','user-graduate',$total_students,'#dbeafe','#1e40af'],['Pending Requests','inbox',$pending_requests,'#fef3c7','#92400e'],['Approved Placements','map-marker-alt',$approved_placements,'#d1fae5','#065f46'],['Organizations','building',$total_organizations,'#ede9fe','#5b21b6']];
  foreach($stats as $s): ?>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:<?= $s[3] ?>;color:<?= $s[4] ?>"><i class="fas fa-<?= $s[1] ?>"></i></div>
      <div><div class="stat-number"><?= $s[2] ?></div><p class="stat-label"><?= $s[0] ?></p></div>
    </div>
  </div>
  <?php endforeach ?>
</div>
<div class="row g-3">
  <div class="col-md-6">
    <div class="card h-100">
      <div class="card-header"><i class="fas fa-cogs me-2"></i>Current SIWES Exercise</div>
      <div class="card-body">
        <?php if($current_exercise): ?>
        <div class="d-flex align-items-start gap-3">
          <div class="stat-icon" style="background:#d1fae5;color:#065f46;flex-shrink:0"><i class="fas fa-industry"></i></div>
          <div>
            <div class="fw-bold"><?= esc($current_exercise['exercise_name']) ?></div>
            <small class="text-muted d-block"><?= formatDate($current_exercise['start_date']) ?> &mdash; <?= formatDate($current_exercise['end_date']) ?></small>
            <small class="text-muted">GPS Radius: <?= $current_exercise['attendance_radius'] ?>m</small>
          </div>
        </div>
        <?php else: ?><div class="text-muted text-center py-3">No active SIWES exercise.</div><?php endif ?>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-inbox me-2"></i>Pending Organization Requests</span>
        <a href="/coordinator/organizations/requests" class="btn btn-sm btn-outline-primary">View All</a>
      </div>
      <div class="card-body">
        <?php if($pending_requests > 0): ?>
        <div class="d-flex align-items-center gap-3 p-3 bg-warning bg-opacity-10 rounded">
          <i class="fas fa-exclamation-triangle text-warning fa-2x"></i>
          <div><div class="fw-bold"><?= $pending_requests ?> request(s) awaiting review</div>
          <small class="text-muted">Students are waiting for approval</small></div>
        </div>
        <?php else: ?><div class="text-center text-muted py-3"><i class="fas fa-check-circle fa-2x text-success mb-2 d-block"></i>No pending requests</div><?php endif ?>
      </div>
    </div>
  
<div class="d-flex gap-2 mt-3">
  <a href="/coordinator/reports" class="btn btn-outline-primary btn-sm"><i class="fas fa-chart-bar me-1"></i>Department Reports</a>
  <a href="/coordinator/attendance" class="btn btn-outline-success btn-sm"><i class="fas fa-calendar-check me-1"></i>Attendance</a>
  <a href="/coordinator/activities" class="btn btn-outline-info btn-sm"><i class="fas fa-book-open me-1"></i>Activities</a>
</div>
</div>
</div>
<?= $this->endSection() ?>