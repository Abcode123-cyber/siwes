<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/supervisor_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:#dbeafe;color:#1e40af"><i class="fas fa-users"></i></div>
      <div><div class="stat-number"><?= $total_assigned ?></div><p class="stat-label">Assigned Students</p></div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:#d1fae5;color:#065f46"><i class="fas fa-map-marker-alt"></i></div>
      <div><div class="stat-number"><?= $active_placements ?></div><p class="stat-label">Active Placements</p></div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:#fef3c7;color:#92400e"><i class="fas fa-clock"></i></div>
      <div><div class="stat-number"><?= $pending_evals ?? 0 ?></div><p class="stat-label">Pending Evals</p></div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:#d1fae5;color:#065f46"><i class="fas fa-award"></i></div>
      <div><div class="stat-number"><?= $completed_evals ?? 0 ?></div><p class="stat-label">Completed Evals</p></div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span><i class="fas fa-users me-2"></i>My Assigned Students</span>
    <a href="/supervisor/students" class="btn btn-sm btn-outline-primary me-1">View All</a>
    <a href="/supervisor/attendance" class="btn btn-sm btn-outline-success me-1"><i class="fas fa-calendar-check me-1"></i>Attendance</a>
    <a href="/supervisor/evaluations" class="btn btn-sm btn-warning"><i class="fas fa-star me-1"></i>Evaluations</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0" data-table>
      <thead><tr><th>#</th><th>Student</th><th>Matric No</th><th>Organization</th><th>Placement Status</th></tr></thead>
      <tbody>
      <?php foreach($placements as $i=>$p): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td class="fw-semibold"><?= esc($p['surname'].' '.$p['first_name']) ?></td>
        <td class="text-primary"><?= esc($p['matric_no']) ?></td>
        <td><?= esc($p['organization_name']??'--') ?></td>
        <td><span class="badge badge-<?= strtolower($p['status']) ?>"><?= $p['status'] ?></span></td>
      </tr>
      <?php endforeach ?>
      <?php if(empty($placements)): ?>
      <tr><td colspan="5" class="text-center text-muted py-4"><i class="fas fa-inbox fa-2x mb-2 d-block"></i>No students assigned yet.</td></tr>
      <?php endif ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>