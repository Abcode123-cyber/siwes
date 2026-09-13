<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<!-- Daily summary strip -->
<div class="row g-3 mb-4">
  <?php $ds=$daily_summary; $total=$ds['total']??0; $present=$ds['present']??0; $rejected=$ds['rejected']??0; ?>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:#dbeafe;color:#1e40af"><i class="fas fa-calendar"></i></div>
      <div><div class="stat-number"><?= $total ?></div><p class="stat-label">Today's Submissions</p></div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:#d1fae5;color:#065f46"><i class="fas fa-check-circle"></i></div>
      <div><div class="stat-number"><?= $present ?></div><p class="stat-label">Present Today</p></div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:#fee2e2;color:#991b1b"><i class="fas fa-times-circle"></i></div>
      <div><div class="stat-number"><?= $rejected ?></div><p class="stat-label">Rejected Today</p></div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:#fef3c7;color:#92400e"><i class="fas fa-list-check"></i></div>
      <div><div class="stat-number"><?= count($records) ?></div><p class="stat-label">Records (Filter)</p></div>
    </div>
  </div>
</div>

<!-- Filters -->
<div class="card mb-3">
  <div class="card-body py-3">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-2">
        <label class="form-label fw-semibold" style="font-size:.8rem">Faculty</label>
        <select class="form-select form-select-sm select2" name="faculty_id">
          <option value="">All Faculties</option>
          <?php foreach($faculties as $f): ?><option value="<?= $f['id'] ?>" <?= ($filters['faculty_id']==$f['id'])?'selected':'' ?>><?= esc($f['name']) ?></option><?php endforeach ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-semibold" style="font-size:.8rem">Department</label>
        <select class="form-select form-select-sm select2" name="department_id">
          <option value="">All Departments</option>
          <?php foreach($departments as $d): ?><option value="<?= $d['id'] ?>" <?= ($filters['department_id']==$d['id'])?'selected':'' ?>><?= esc($d['name']) ?></option><?php endforeach ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-semibold" style="font-size:.8rem">Session</label>
        <select class="form-select form-select-sm" name="session_id">
          <option value="">All Sessions</option>
          <?php foreach($sessions as $s): ?><option value="<?= $s['id'] ?>" <?= ($filters['session_id']==$s['id'])?'selected':'' ?>><?= esc($s['session_name']) ?></option><?php endforeach ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-semibold" style="font-size:.8rem">Organization</label>
        <select class="form-select form-select-sm" name="organization_id">
          <option value="">All Orgs</option>
          <?php foreach($organizations as $o): ?><option value="<?= $o['id'] ?>" <?= ($filters['organization_id']==$o['id'])?'selected':'' ?>><?= esc($o['organization_name']) ?></option><?php endforeach ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-semibold" style="font-size:.8rem">Date From</label>
        <input type="date" class="form-control form-control-sm" name="date_from" value="<?= $filters['date_from'] ?>">
      </div>
      <div class="col-md-1">
        <label class="form-label fw-semibold" style="font-size:.8rem">To</label>
        <input type="date" class="form-control form-control-sm" name="date_to" value="<?= $filters['date_to'] ?>">
      </div>
      <div class="col-md-1">
        <button class="btn btn-primary btn-sm w-100 mt-1"><i class="fas fa-filter"></i></button>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span><i class="fas fa-calendar-check me-2"></i>Institution Attendance</span>
    <span class="text-muted" style="font-size:.82rem"><?= formatDate($filters['date_from']) ?> &mdash; <?= formatDate($filters['date_to']) ?></span>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0" data-table>
      <thead>
        <tr><th>#</th><th>Student</th><th>Matric No</th><th>Faculty</th><th>Department</th><th>Organization</th><th>Date</th><th>Check-in</th><th>Distance</th><th>Status</th></tr>
      </thead>
      <tbody>
      <?php foreach($records as $i=>$r): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td class="fw-semibold"><?= esc($r['surname'].' '.$r['first_name']) ?></td>
        <td class="text-primary"><?= esc($r['matric_no']) ?></td>
        <td><?= esc($r['faculty_name']??'--') ?></td>
        <td><?= esc($r['department_name']??'--') ?></td>
        <td><?= esc($r['organization_name']??'--') ?></td>
        <td><?= formatDate($r['attendance_date'],'d M Y') ?></td>
        <td><?= date('h:i A', strtotime($r['check_in_time'])) ?></td>
        <td><?= number_format($r['distance'],1) ?>m</td>
        <td><span class="badge <?= $r['status']==='Present'?'badge-approved':'badge-rejected' ?>"><?= $r['status'] ?></span></td>
      </tr>
      <?php endforeach ?>
      <?php if(empty($records)): ?>
      <tr><td colspan="10" class="text-center text-muted py-4"><i class="fas fa-inbox fa-2x mb-2 d-block"></i>No records match the selected filters.</td></tr>
      <?php endif ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>