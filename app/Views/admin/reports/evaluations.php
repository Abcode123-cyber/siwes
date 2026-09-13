<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<div class="row g-3 mb-4">
  <?php
  $total    = count($evaluations);
  $submitted= count(array_filter($evaluations,fn($e)=>$e['status']==='Submitted'));
  $completed= count(array_filter($evaluations,fn($e)=>$e['status']==='Completed'));
  $draft    = count(array_filter($evaluations,fn($e)=>$e['status']==='Draft'));
  foreach([['Total','layer-group',$total,'#dbeafe','#1e40af'],['Submitted','paper-plane',$submitted,'#ede9fe','#5b21b6'],['Completed','award',$completed,'#d1fae5','#065f46'],['Draft','edit',$draft,'#fef3c7','#92400e']] as $c): ?>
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
      <div class="col-md-3"><select class="form-select form-select-sm select2" name="faculty_id"><option value="">All Faculties</option><?php foreach($faculties as $f): ?><option value="<?= $f['id'] ?>" <?= ($filters['faculty_id']==$f['id'])?'selected':'' ?>><?= esc($f['name']) ?></option><?php endforeach ?></select></div>
      <div class="col-md-3"><select class="form-select form-select-sm select2" name="department_id"><option value="">All Departments</option><?php foreach($departments as $d): ?><option value="<?= $d['id'] ?>" <?= ($filters['department_id']==$d['id'])?'selected':'' ?>><?= esc($d['name']) ?></option><?php endforeach ?></select></div>
      <div class="col-md-2"><select class="form-select form-select-sm" name="status"><option value="">All Statuses</option><?php foreach(['Draft','Submitted','Completed'] as $s): ?><option value="<?= $s ?>" <?= ($filters['status']===$s)?'selected':'' ?>><?= $s ?></option><?php endforeach ?></select></div>
      <div class="col-md-4 d-flex gap-1 align-items-end"><button class="btn btn-primary btn-sm"><i class="fas fa-filter me-1"></i>Filter</button><a href="/admin/evaluations" class="btn btn-outline-secondary btn-sm">Reset</a><a href="/admin/reports/print/evaluations" class="btn btn-outline-dark btn-sm ms-auto" target="_blank"><i class="fas fa-print me-1"></i>Print</a></div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header"><i class="fas fa-star me-2"></i>Evaluations (<?= count($evaluations) ?>)</div>
  <div class="table-responsive p-4">
    <table class="table table-hover mb-0" data-table>
      <thead><tr><th>Student</th><th>Matric No</th><th>Dept</th><th>Supervisor</th><th>Organization</th><th>Att.</th><th>Act.</th><th>Total</th><th>Recommendation</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach($evaluations as $e):
        $bc=match($e['status']){'Draft'=>'badge-inactive','Submitted'=>'badge-pending','Completed'=>'badge-approved',default=>'bg-secondary'};
      ?>
      <tr>
        <td class="fw-semibold" style="font-size:.85rem"><?= esc($e['surname'].' '.$e['first_name']) ?></td>
        <td class="text-primary"><?= esc($e['matric_no']) ?></td>
        <td style="font-size:.82rem"><?= esc($e['department_name']??'—') ?></td>
        <td style="font-size:.82rem"><?= esc($e['supervisor_name']??'—') ?></td>
        <td style="font-size:.82rem"><?= esc($e['organization_name']??'—') ?></td>
        <td><?= number_format($e['attendance_score'],1) ?></td>
        <td><?= number_format($e['activity_score'],1) ?></td>
        <td class="fw-bold"><?= number_format($e['total_score'],1) ?></td>
        <td style="font-size:.84rem"><?= esc($e['recommendation']??'—') ?></td>
        <td><span class="badge <?= $bc ?>"><?= $e['status'] ?></span></td>
        <td>
          <?php if($e['status']==='Submitted'): ?>
          <button class="btn btn-sm btn-success" onclick="completeEval(<?= $e['id'] ?>)" title="Mark Complete"><i class="fas fa-check-circle"></i></button>
          <?php else: ?><span class="text-muted">—</span><?php endif ?>
        </td>
      </tr>
      <?php endforeach ?>
      <?php if(!empty($evaluations)): ?>
        <?php foreach($evaluations as $r): ?>
            ...
        <?php endforeach; ?>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function completeEval(id){ confirmAction('Mark this evaluation as Completed? This action is final.','/admin/evaluations/complete/'+id,{},()=>location.reload()); }
</script>
<?= $this->endSection() ?>