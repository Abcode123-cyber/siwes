<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/supervisor_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<!-- Filter bar -->
<div class="card mb-3">
  <div class="card-body py-3">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-3">
        <label class="form-label fw-semibold" style="font-size:.82rem">Student</label>
        <select class="form-select form-select-sm select2" name="student_id">
          <option value="">All Students</option>
          <?php foreach($placements as $p): ?>
          <option value="<?= $p['student_id'] ?>" <?= ($student_id==$p['student_id'])?'selected':'' ?>><?= esc($p['surname'].' '.$p['first_name'].' ('.$p['matric_no'].')') ?></option>
          <?php endforeach ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-semibold" style="font-size:.82rem">From</label>
        <input type="date" class="form-control form-control-sm" name="date_from" value="<?= $date_from ?>">
      </div>
      <div class="col-md-2">
        <label class="form-label fw-semibold" style="font-size:.82rem">To</label>
        <input type="date" class="form-control form-control-sm" name="date_to" value="<?= $date_to ?>">
      </div>
      <div class="col-md-2">
        <button class="btn btn-primary btn-sm"><i class="fas fa-filter me-1"></i>Filter</button>
        <a href="/supervisor/attendance" class="btn btn-outline-secondary btn-sm ms-1">Reset</a>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span><i class="fas fa-calendar-check me-2"></i>Attendance Records (<?= count($records) ?>)</span>
    <span class="text-muted" style="font-size:.82rem"><?= formatDate($date_from) ?> &mdash; <?= formatDate($date_to) ?></span>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0" data-table>
      <thead>
        <tr>
          <th>#</th><th>Student</th><th>Matric No</th><th>Date</th><th>Check-in</th>
          <th>Distance</th><th>Accuracy</th><th>Status</th><th>Photo</th><th>Coordinates</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach($records as $i=>$r): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td class="fw-semibold"><?= esc($r['surname'].' '.$r['first_name']) ?></td>
        <td class="text-primary"><?= esc($r['matric_no']) ?></td>
        <td><?= formatDate($r['attendance_date'],'d M Y') ?></td>
        <td><?= date('h:i A', strtotime($r['check_in_time'])) ?></td>
        <td>
          <?php $dist=$r['distance']; $color=$dist<=200?'#16a34a':'#dc2626'; ?>
          <span style="color:<?= $color ?>;font-weight:600"><?= number_format($dist,1) ?>m</span>
        </td>
        <td><?= number_format($r['accuracy']??0,1) ?>m</td>
        <td><span class="badge <?= $r['status']==='Present'?'badge-approved':'badge-rejected' ?>"><?= $r['status'] ?></span></td>
        <td>
          <?php if($r['attendance_photo']): ?>
          <button class="btn btn-sm btn-outline-primary" onclick="viewPhoto('<?= esc($r['attendance_photo']) ?>')">
            <i class="fas fa-image"></i>
          </button>
          <?php else: ?><span class="text-muted">—</span><?php endif ?>
        </td>
        <td style="font-size:.75rem">
          <span class="text-muted"><?= number_format($r['latitude'],6) ?>,<br><?= number_format($r['longitude'],6) ?></span>
        </td>
      </tr>
      <?php endforeach ?>
      <?php if(empty($records)): ?>
      <tr><td colspan="10" class="text-center text-muted py-4"><i class="fas fa-inbox fa-2x mb-2 d-block"></i>No attendance records found.</td></tr>
      <?php endif ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Photo Modal -->
<div class="modal fade" id="photoModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title"><i class="fas fa-image me-2"></i>Attendance Photo</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body text-center p-3">
    <img id="attendancePhotoImg" src="" style="max-width:100%;border-radius:12px" alt="Attendance Photo">
  </div>
</div></div></div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function viewPhoto(filename) {
  $('#attendancePhotoImg').attr('src', '/supervisor/attendance/photo/' + filename);
  new bootstrap.Modal('#photoModal').show();
}
</script>
<?= $this->endSection() ?>