<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<div class="row g-3 mb-4">
  <?php $cards=[
    ['Total','layer-group',$total,'#dbeafe','#1e40af'],
    ['Submitted','paper-plane',$submitted,'#fef3c7','#92400e'],
    ['Reviewed','check-double',$reviewed,'#d1fae5','#065f46'],
    ['Pending','clock',$pending,'#ede9fe','#5b21b6'],
  ]; foreach($cards as $c): ?>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:<?= $c[3] ?>;color:<?= $c[4] ?>"><i class="fas fa-<?= $c[1] ?>"></i></div>
      <div><div class="stat-number"><?= $c[2] ?></div><p class="stat-label"><?= $c[0] ?></p></div>
    </div>
  </div>
  <?php endforeach ?>
</div>

<!-- Filters -->
<div class="card mb-3">
  <div class="card-body py-2">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-3"><label class="form-label fw-semibold" style="font-size:.8rem">Faculty</label>
        <select class="form-select form-select-sm select2" name="faculty_id"><option value="">All Faculties</option><?php foreach($faculties as $f): ?><option value="<?= $f['id'] ?>" <?= ($filters['faculty_id']==$f['id'])?'selected':'' ?>><?= esc($f['name']) ?></option><?php endforeach ?></select></div>
      <div class="col-md-3"><label class="form-label fw-semibold" style="font-size:.8rem">Department</label>
        <select class="form-select form-select-sm select2" name="department_id"><option value="">All Departments</option><?php foreach($departments as $d): ?><option value="<?= $d['id'] ?>" <?= ($filters['department_id']==$d['id'])?'selected':'' ?>><?= esc($d['name']) ?></option><?php endforeach ?></select></div>
      <div class="col-md-2"><label class="form-label fw-semibold" style="font-size:.8rem">Status</label>
        <select class="form-select form-select-sm" name="status"><option value="">All</option><?php foreach(['Draft','Submitted','Reviewed','Requires Attention'] as $st): ?><option value="<?= $st ?>" <?= ($filters['status']===$st)?'selected':'' ?>><?= $st ?></option><?php endforeach ?></select></div>
      <div class="col-md-3 d-flex gap-1 align-items-end"><button class="btn btn-primary btn-sm"><i class="fas fa-filter me-1"></i>Filter</button><a href="/admin/activities" class="btn btn-outline-secondary btn-sm">Reset</a><a href="/admin/activities/categories" class="btn btn-outline-primary btn-sm ms-auto"><i class="fas fa-tags me-1"></i>Categories</a></div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header"><i class="fas fa-book-open me-2"></i>Institution Activities (<?= count($activities) ?>)</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0" data-table>
      <thead><tr><th>Date</th><th>Student</th><th>Faculty</th><th>Department</th><th>Title</th><th>Category</th><th>Status</th></tr></thead>
      <tbody>
      <?php foreach($activities as $a):
        $bc=match($a['status']){'Draft'=>'badge-inactive','Submitted'=>'badge-pending','Reviewed'=>'badge-approved','Requires Attention'=>'badge-rejected',default=>'bg-secondary'};
      ?>
      <tr>
        <td style="font-size:.82rem"><?= formatDate($a['activity_date'],'d M Y') ?></td>
        <td><div class="fw-semibold" style="font-size:.84rem"><?= esc($a['surname'].' '.$a['first_name']) ?></div><small class="text-muted"><?= esc($a['matric_no']) ?></small></td>
        <td style="font-size:.82rem"><?= esc($a['faculty_name']??'—') ?></td>
        <td style="font-size:.82rem"><?= esc($a['department_name']??'—') ?></td>
        <td style="font-size:.84rem;max-width:180px"><?= esc($a['title']) ?></td>
        <td><span class="badge bg-light text-dark" style="font-size:.72rem"><?= esc($a['category_name']??'—') ?></span></td>
        <td><span class="badge <?= $bc ?>"><?= $a['status'] ?></span></td>
      </tr>
      <?php endforeach ?>
      <?php if(empty($activities)): ?><tr><td colspan="7" class="text-center text-muted py-4"><i class="fas fa-inbox fa-2x mb-2 d-block"></i>No activities found.</td></tr><?php endif ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>