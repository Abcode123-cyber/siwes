<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<div class="card mb-3">
  <div class="card-body py-2">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-3"><select class="form-select form-select-sm select2" name="faculty_id"><option value="">All Faculties</option><?php foreach($faculties as $f): ?><option value="<?= $f['id'] ?>" <?= ($filters['faculty_id']==$f['id'])?'selected':'' ?>><?= esc($f['name']) ?></option><?php endforeach ?></select></div>
      <div class="col-md-3"><select class="form-select form-select-sm select2" name="department_id"><option value="">All Departments</option><?php foreach($departments as $d): ?><option value="<?= $d['id'] ?>" <?= ($filters['department_id']==$d['id'])?'selected':'' ?>><?= esc($d['name']) ?></option><?php endforeach ?></select></div>
      <div class="col-md-2"><select class="form-select form-select-sm" name="status"><option value="">All Statuses</option><?php foreach(['Draft','Submitted','Reviewed','Requires Attention'] as $s): ?><option value="<?= $s ?>" <?= ($filters['status']===$s)?'selected':'' ?>><?= $s ?></option><?php endforeach ?></select></div>
      <div class="col-md-4 d-flex gap-1 align-items-end"><button class="btn btn-primary btn-sm"><i class="fas fa-filter me-1"></i>Filter</button><a href="/admin/reports/activities" class="btn btn-outline-secondary btn-sm">Reset</a><a href="/admin/reports/print/activities" class="btn btn-outline-dark btn-sm ms-auto" target="_blank"><i class="fas fa-print me-1"></i>Print</a></div>
    </form>
  </div>
</div>

<div class="row g-3 mb-3">
  <?php $total=count($records);$totalAct=array_sum(array_column($records,'total'));$totalSub=array_sum(array_column($records,'submitted'));$totalRev=array_sum(array_column($records,'reviewed'));
  foreach([['Students','users',$total,'#dbeafe','#1e40af'],['Total Activities','layer-group',$totalAct,'#fef3c7','#92400e'],['Submitted','paper-plane',$totalSub,'#d1fae5','#065f46'],['Reviewed','check-double',$totalRev,'#ede9fe','#5b21b6']] as $c): ?>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:<?= $c[3] ?>;color:<?= $c[4] ?>"><i class="fas fa-<?= $c[1] ?>"></i></div>
      <div><div class="stat-number"><?= number_format($c[2]) ?></div><p class="stat-label"><?= $c[0] ?></p></div>
    </div>
  </div>
  <?php endforeach ?>
</div>

<div class="card">
  <div class="card-header d-flex justify-content-between"><span><i class="fas fa-book-open me-2"></i>Activity Report by Student</span></div>
  <div class="table-responsive">
    <table class="table table-hover mb-0" data-table>
      <thead><tr><th>#</th><th>Student</th><th>Matric No</th><th>Faculty</th><th>Department</th><th>Total</th><th>Submitted</th><th>Reviewed</th><th>Drafts</th></tr></thead>
      <tbody>
      <?php $i=1; foreach($records as $r): ?>
      <tr>
        <td><?= $i++ ?></td>
        <td class="fw-semibold"><?= esc($r['surname'].' '.$r['first_name']) ?></td>
        <td class="text-primary"><?= esc($r['matric_no']) ?></td>
        <td style="font-size:.82rem"><?= esc($r['faculty_name']??'—') ?></td>
        <td style="font-size:.82rem"><?= esc($r['department_name']??'—') ?></td>
        <td class="fw-bold"><?= $r['total'] ?></td>
        <td><span class="badge badge-pending"><?= $r['submitted'] ?></span></td>
        <td><span class="badge badge-approved"><?= $r['reviewed'] ?></span></td>
        <td><span class="badge badge-inactive"><?= $r['draft'] ?></span></td>
      </tr>
      <?php endforeach ?>
      <?php if(empty($records)): ?><tr><td colspan="9" class="text-center text-muted py-4"><i class="fas fa-inbox fa-2x mb-2 d-block"></i>No records found.</td></tr><?php endif ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>