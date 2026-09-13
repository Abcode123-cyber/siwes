<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/supervisor_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<div class="row g-3 mb-4">
  <?php
  $draft    = count(array_filter($evaluations,fn($e)=>$e['status']==='Draft'));
  $submitted= count(array_filter($evaluations,fn($e)=>$e['status']==='Submitted'));
  $completed= count(array_filter($evaluations,fn($e)=>$e['status']==='Completed'));
  $pending  = count($students) - count($evaluations);
  $cards=[['Assigned','users',count($students),'#dbeafe','#1e40af'],['Draft','edit',$draft,'#fef3c7','#92400e'],['Submitted','paper-plane',$submitted,'#ede9fe','#5b21b6'],['Completed','award',$completed,'#d1fae5','#065f46']];
  foreach($cards as $c): ?>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:<?= $c[3] ?>;color:<?= $c[4] ?>"><i class="fas fa-<?= $c[1] ?>"></i></div>
      <div><div class="stat-number"><?= $c[2] ?></div><p class="stat-label"><?= $c[0] ?></p></div>
    </div>
  </div>
  <?php endforeach ?>
</div>

<!-- Awaiting evaluation -->
<?php
$evaluatedIds = array_column($evaluations,'student_id');
$pending = array_filter($students,fn($s)=>!in_array($s['student_id'],$evaluatedIds));
if(!empty($pending)):
?>
<div class="card mb-3 border-warning">
  <div class="card-header text-warning fw-bold"><i class="fas fa-clock me-2"></i>Students Awaiting Evaluation (<?= count($pending) ?>)</div>
  <div class="card-body">
    <div class="row g-2">
      <?php foreach($pending as $s): ?>
      <div class="col-md-4">
        <div class="d-flex align-items-center justify-content-between p-2 bg-light rounded">
          <div style="font-size:.84rem"><i class="fas fa-user-graduate me-2 text-muted"></i><?= esc($s['surname'].' '.$s['first_name']) ?> <span class="text-muted">(<?= esc($s['matric_no']) ?>)</span></div>
          <a href="/supervisor/evaluations/form/<?= $s['student_id'] ?>" class="btn btn-sm btn-warning"><i class="fas fa-star me-1"></i>Evaluate</a>
        </div>
      </div>
      <?php endforeach ?>
    </div>
  </div>
</div>
<?php endif ?>

<div class="card">
  <div class="card-header"><i class="fas fa-star me-2"></i>Evaluations (<?= count($evaluations) ?>)</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0" data-table>
      <thead><tr><th>Student</th><th>Matric No</th><th>Attendance Score</th><th>Activity Score</th><th>Total</th><th>Recommendation</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach($evaluations as $e):
        $bc=match($e['status']){'Draft'=>'badge-inactive','Submitted'=>'badge-pending','Completed'=>'badge-approved',default=>'bg-secondary'};
        $rc=match($e['recommendation']??''){'Excellent'=>'#065f46','Very Good'=>'#1e40af','Good'=>'#92400e','Fair'=>'#6b7280','Poor'=>'#991b1b',default=>'#6b7280'};
      ?>
      <tr>
        <td class="fw-semibold"><?= esc($e['surname'].' '.$e['first_name']) ?></td>
        <td class="text-primary"><?= esc($e['matric_no']) ?></td>
        <td><?= number_format($e['attendance_score'],1) ?>/100</td>
        <td><?= number_format($e['activity_score'],1) ?>/100</td>
        <td class="fw-bold"><?= number_format($e['total_score'],1) ?></td>
        <td><?php if($e['recommendation']): ?><span style="color:<?= $rc ?>;font-weight:600"><?= $e['recommendation'] ?></span><?php else: ?>—<?php endif ?></td>
        <td><span class="badge <?= $bc ?>"><?= $e['status'] ?></span></td>
        <td>
          <?php if($e['status']!=='Completed'): ?>
          <a href="/supervisor/evaluations/form/<?= $e['student_id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
          <?php else: ?>
          <span class="text-muted" style="font-size:.8rem"><i class="fas fa-lock me-1"></i>Locked</span>
          <?php endif ?>
        </td>
      </tr>
      <?php endforeach ?>
      <?php if(empty($evaluations)): ?><tr><td colspan="8" class="text-center text-muted py-4"><i class="fas fa-star fa-2x mb-2 d-block"></i>No evaluations yet.</td></tr><?php endif ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>