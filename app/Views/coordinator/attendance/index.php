<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/coordinator_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<!-- Summary strip -->
<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:#dbeafe;color:#1e40af"><i class="fas fa-users"></i></div>
      <div><div class="stat-number"><?= $total_students ?></div><p class="stat-label">Total Students</p></div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:#d1fae5;color:#065f46"><i class="fas fa-calendar-check"></i></div>
      <div><div class="stat-number"><?= $present_today ?></div><p class="stat-label">Present Today</p></div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:#fee2e2;color:#991b1b"><i class="fas fa-user-times"></i></div>
      <div><div class="stat-number"><?= $missing_today ?></div><p class="stat-label">Missing Today</p></div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:#fef3c7;color:#92400e"><i class="fas fa-percent"></i></div>
      <div><div class="stat-number"><?= $total_students>0?round(($present_today/$total_students)*100).'%':'0%' ?></div><p class="stat-label">Today's Compliance</p></div>
    </div>
  </div>
</div>

<!-- Filters -->
<div class="card mb-3">
  <div class="card-body py-3">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-3">
        <label class="form-label fw-semibold" style="font-size:.82rem">Session</label>
        <select class="form-select form-select-sm select2" name="session_id">
          <option value="">All Sessions</option>
          <?php foreach($sessions as $s): ?><option value="<?= $s['id'] ?>" <?= ($filters['session_id']==$s['id'])?'selected':'' ?>><?= esc($s['session_name']) ?></option><?php endforeach ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-semibold" style="font-size:.82rem">Level</label>
        <select class="form-select form-select-sm" name="level_id">
          <option value="">All Levels</option>
          <?php foreach($levels as $l): ?><option value="<?= $l['id'] ?>" <?= ($filters['level_id']==$l['id'])?'selected':'' ?>><?= esc($l['name']) ?></option><?php endforeach ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label fw-semibold" style="font-size:.82rem">Programme</label>
        <select class="form-select form-select-sm" name="programme_id">
          <option value="">All Programmes</option>
          <?php foreach($programmes as $p): ?><option value="<?= $p['id'] ?>" <?= ($filters['programme_id']==$p['id'])?'selected':'' ?>><?= esc($p['name']) ?></option><?php endforeach ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label fw-semibold" style="font-size:.82rem">Organization</label>
        <select class="form-select form-select-sm" name="organization_id">
          <option value="">All Organizations</option>
          <?php foreach($organizations as $o): ?><option value="<?= $o['id'] ?>" <?= ($filters['organization_id']==$o['id'])?'selected':'' ?>><?= esc($o['organization_name']) ?></option><?php endforeach ?>
        </select>
      </div>
      <div class="col-md-1">
        <button class="btn btn-primary btn-sm w-100"><i class="fas fa-filter"></i></button>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header"><i class="fas fa-calendar-check me-2"></i>Department Attendance Records (<?= count($records) ?>)</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0" data-table>
      <thead>
        <tr><th>#</th><th>Student</th><th>Matric No</th><th>Level</th><th>Programme</th><th>Organization</th><th>Date</th><th>Check-in</th><th>Distance</th><th>Status</th></tr>
      </thead>
      <tbody>
      <?php foreach($records as $i=>$r): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td class="fw-semibold"><?= esc($r['surname'].' '.$r['first_name']) ?></td>
        <td class="text-primary"><?= esc($r['matric_no']) ?></td>
        <td><?= esc($r['level_name']??'--') ?></td>
        <td><?= esc($r['programme_name']??'--') ?></td>
        <td><?= esc($r['organization_name']??'--') ?></td>
        <td><?= formatDate($r['attendance_date'],'d M Y') ?></td>
        <td><?= date('h:i A', strtotime($r['check_in_time'])) ?></td>
        <td><?= number_format($r['distance'],1) ?>m</td>
        <td><span class="badge <?= $r['status']==='Present'?'badge-approved':'badge-rejected' ?>"><?= $r['status'] ?></span></td>
      </tr>
      <?php endforeach ?>
      <?php if(empty($records)): ?>
      <tr><td colspan="10" class="text-center text-muted py-4"><i class="fas fa-inbox fa-2x mb-2 d-block"></i>No attendance records found.</td></tr>
      <?php endif ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>