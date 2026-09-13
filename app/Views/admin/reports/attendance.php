<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<!-- Filters -->
<div class="card mb-3">
  <div class="card-body py-3">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-2"><label class="form-label fw-semibold" style="font-size:.8rem">Faculty</label>
        <select class="form-select form-select-sm select2" name="faculty_id"><option value="">All Faculties</option><?php foreach($faculties as $f): ?><option value="<?= $f['id'] ?>" <?= ($filters['faculty_id']==$f['id'])?'selected':'' ?>><?= esc($f['name']) ?></option><?php endforeach ?></select></div>
      <div class="col-md-2"><label class="form-label fw-semibold" style="font-size:.8rem">Department</label>
        <select class="form-select form-select-sm select2" name="department_id"><option value="">All Departments</option><?php foreach($departments as $d): ?><option value="<?= $d['id'] ?>" <?= ($filters['department_id']==$d['id'])?'selected':'' ?>><?= esc($d['name']) ?></option><?php endforeach ?></select></div>
      <div class="col-md-2"><label class="form-label fw-semibold" style="font-size:.8rem">Session</label>
        <select class="form-select form-select-sm" name="session_id"><option value="">All Sessions</option><?php foreach($sessions as $s): ?><option value="<?= $s['id'] ?>" <?= ($filters['session_id']==$s['id'])?'selected':'' ?>><?= esc($s['session_name']) ?></option><?php endforeach ?></select></div>
      <div class="col-md-2"><label class="form-label fw-semibold" style="font-size:.8rem">From</label>
        <input type="date" class="form-control form-control-sm" name="date_from" value="<?= $filters['date_from'] ?>"></div>
      <div class="col-md-2"><label class="form-label fw-semibold" style="font-size:.8rem">To</label>
        <input type="date" class="form-control form-control-sm" name="date_to" value="<?= $filters['date_to'] ?>"></div>
      <div class="col-md-2 d-flex gap-1 align-items-end pt-1">
        <button class="btn btn-primary btn-sm"><i class="fas fa-filter me-1"></i>Filter</button>
        <a href="/admin/reports/attendance" class="btn btn-outline-secondary btn-sm">Reset</a>
        <a href="/admin/reports/print/attendance" class="btn btn-outline-dark btn-sm" target="_blank"><i class="fas fa-print"></i></a>
      </div>
    </form>
  </div>
</div>

<!-- Summary -->
<div class="row g-3 mb-3">
  <?php $totalStudents=count($records); $totalPresent=array_sum(array_column($records,'present')); $totalMissed=array_sum(array_column($records,'rejected'));
  foreach([['Students Reported','users',$totalStudents,'#dbeafe','#1e40af'],['Total Present Days','calendar-check',$totalPresent,'#d1fae5','#065f46'],['Rejected','times-circle',$totalMissed,'#fee2e2','#991b1b']] as $c): ?>
  <div class="col-md-4">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:<?= $c[3] ?>;color:<?= $c[4] ?>"><i class="fas fa-<?= $c[1] ?>"></i></div>
      <div><div class="stat-number"><?= number_format($c[2]) ?></div><p class="stat-label"><?= $c[0] ?></p></div>
    </div>
  </div>
  <?php endforeach ?>
</div>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span>
      <i class="fas fa-calendar-check me-2"></i>
      Attendance Report — <?= formatDate($filters['date_from']) ?> to 
      <?= formatDate($filters['date_to']) ?>
    </span>
  </div>
  <div class="table-responsive p-4">
    <table class="table table-hover mb-0" data-table>
      <thead>
        <tr>
          <th>#</th>
          <th>Student</th>
          <th>Matric No</th>
          <th>Faculty</th>
          <th>Department</th>
          <th>Days Present</th>
          <th>Rejected</th>
          <th>Attendance Rate</th>
        </tr>
      </thead>
      <tbody>
      <?php $i=1; foreach($records as $r):
        $total = $r['present'] + $r['rejected'];
        $rate  = $total > 0 ? round($r['present']/$total*100) : 0;
        $rateClass = $rate>=80?'text-success':($rate>=60?'text-warning':'text-danger');
      ?>
      <tr>
        <td><?= $i++ ?></td>
        <td class="fw-semibold"><?= esc($r['surname'].' '.$r['first_name']) ?></td>
        <td class="text-primary"><?= esc($r['matric_no']) ?></td>
        <td style="font-size:.82rem"><?= esc($r['faculty_name']??'—') ?></td>
        <td style="font-size:.82rem"><?= esc($r['department_name']??'—') ?></td>
        <td><span class="badge badge-approved"><?= $r['present'] ?></span></td>
        <td><?= $r['rejected'] > 0 ? '<span class="badge badge-rejected">'.$r['rejected'].'</span>' : '<span class="text-muted">0</span>' ?></td>
        <td>
          <div class="d-flex align-items-center gap-2">
            <div class="progress flex-grow-1" style="height:6px;border-radius:4px">
              <div class="progress-bar <?= $rate>=80?'bg-success':($rate>=60?'bg-warning':'bg-danger') ?>" style="width:<?= $rate ?>%"></div>
            </div>
            <span class="<?= $rateClass ?> fw-bold" style="font-size:.82rem;min-width:36px"><?= $rate ?>%</span>
          </div>
        </td>
      </tr>
      <?php endforeach ?>
      <?php if(!empty($records)): ?>
        <?php foreach($records as $r): ?>
            ...
        <?php endforeach; ?>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>