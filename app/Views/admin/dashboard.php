<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="row g-3 mb-4">
  <?php $stats=[['Total Students','user-graduate',$total_students,'#dbeafe','#1e40af'],['Coordinators','user-tie',$total_coordinators,'#d1fae5','#065f46'],['Supervisors','user-check',$total_supervisors,'#fef3c7','#92400e'],['Organizations','building',$total_organizations,'#ede9fe','#5b21b6'],['Active Placements','map-marker-alt',$active_placements,'#fce7f3','#9d174d']];
  foreach($stats as $s): ?>
  <div class="col-6 col-md-4 col-xl">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:<?= $s[3] ?>;color:<?= $s[4] ?>"><i class="fas fa-<?= $s[1] ?>"></i></div>
      <div><div class="stat-number"><?= number_format($s[2]) ?></div><p class="stat-label"><?= $s[0] ?></p></div>
    </div>
  </div>
  <?php endforeach ?>

  <div class="col-6 col-md">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:#fef3c7;color:#92400e"><i class="fas fa-clock"></i></div>
      <div><div class="stat-number"><?= number_format($pending_evaluations) ?></div><p class="stat-label">Pending Evaluations</p></div>
    </div>
  </div>
  <div class="col-6 col-md">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:#ede9fe;color:#5b21b6"><i class="fas fa-award"></i></div>
      <div><div class="stat-number"><?= $completion_rate ?>%</div><p class="stat-label">Completion Rate</p></div>
    </div>
  </div>
</div>
<div class="row g-3 mb-4">
  <div class="col-md-6">
    <div class="card h-100">
      <div class="card-header"><i class="fas fa-calendar me-2"></i>Current Academic Session</div>
      <div class="card-body">
        <?php if($current_session): ?>
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon" style="background:#dbeafe;color:#1e40af"><i class="fas fa-calendar-check"></i></div>
          <div><div class="fw-bold fs-5"><?= esc($current_session['session_name']) ?></div><small class="text-muted">Active Academic Session</small></div>
        </div>
        <?php else: ?><div class="text-muted text-center py-3">No current session set.</div><?php endif ?>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card h-100">
      <div class="card-header"><i class="fas fa-cogs me-2"></i>Current SIWES Exercise</div>
      <div class="card-body">
        <?php if($current_exercise): ?>
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon" style="background:#d1fae5;color:#065f46"><i class="fas fa-industry"></i></div>
          <div>
            <div class="fw-bold"><?= esc($current_exercise['exercise_name']) ?></div>
            <small class="text-muted"><?= formatDate($current_exercise['start_date']) ?> &mdash; <?= formatDate($current_exercise['end_date']) ?></small><br>
            <small class="text-muted">Radius: <?= $current_exercise['attendance_radius'] ?>m</small>
          </div>
        </div>
        <?php else: ?><div class="text-muted text-center py-3">No active SIWES exercise.</div><?php endif ?>
      </div>
    </div>
  </div>
</div>

<!-- Quick links to Phase 4 -->
<div class="row g-3 mb-3">
  <?php $links=[['Analytics','chart-line','/admin/analytics','#dbeafe','View Charts'],['Reports','file-alt','/admin/reports/attendance','#d1fae5','Attendance & Activity'],['Evaluations','star','/admin/evaluations','#fef3c7','Supervisor Evaluations'],['Completion','award','/admin/reports/completion','#ede9fe','SIWES Lifecycle']];
  foreach($links as $l): ?>
  <div class="col-6 col-md-3">
    <a href="<?= $l[2] ?>" class="text-decoration-none">
      <div class="stat-card text-center py-3" style="background:<?= $l[3] ?>">
        <i class="fas fa-<?= $l[1] ?> fa-lg mb-2 d-block text-dark"></i>
        <div class="fw-bold text-dark" style="font-size:.85rem"><?= $l[0] ?></div>
        <div class="text-muted" style="font-size:.75rem"><?= $l[4] ?></div>
      </div>
    </a>
  </div>
  <?php endforeach ?>
</div>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span><i class="fas fa-map-marker-alt me-2"></i>Recent Placements</span>
    <a href="/admin/siwes/placements" class="btn btn-sm btn-primary">View All</a>
  </div>
  <div class="table-responsive p-4">
    <table class="table table-hover mb-0" data-table>
      <thead><tr><th>Student</th><th>Organization</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
      <?php foreach($recent_placements as $p): ?>
      <tr>
        <td><div class="fw-semibold"><?= esc($p['surname'].' '.$p['first_name']) ?></div></td>
        <td><?= esc($p['organization_name']??'--') ?></td>
        <td><span class="badge badge-<?= strtolower($p['status']) ?>"><?= $p['status'] ?></span></td>
        <td><?= formatDate($p['created_at']) ?></td>
      </tr>
      <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>