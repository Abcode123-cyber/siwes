<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/supervisor_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<!-- Summary cards -->
<div class="row g-3 mb-4">
  <?php
  $total    = count($activities);
  $submitted= count(array_filter($activities,fn($a)=>$a['status']==='Submitted'));
  $reviewed = count(array_filter($activities,fn($a)=>$a['status']==='Reviewed'));
  $needsAtt = count(array_filter($activities,fn($a)=>$a['status']==='Requires Attention'));
  $cards=[['Total','layer-group',$total,'#dbeafe','#1e40af'],['Pending Review','clock',$submitted,'#fef3c7','#92400e'],['Reviewed','check-double',$reviewed,'#d1fae5','#065f46'],['Needs Attention','exclamation-triangle',$needsAtt,'#fee2e2','#991b1b']];
  foreach($cards as $c): ?>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:<?= $c[3] ?>;color:<?= $c[4] ?>"><i class="fas fa-<?= $c[1] ?>"></i></div>
      <div><div class="stat-number"><?= $c[2] ?></div><p class="stat-label"><?= $c[0] ?></p></div>
    </div>
  </div>
  <?php endforeach ?>
</div>

<!-- Compliance overview -->
<?php if(!empty($compliance)): ?>
<div class="card mb-3">
  <div class="card-header"><i class="fas fa-chart-bar me-2"></i>Student Compliance</div>
  <div class="card-body">
    <div class="row g-2">
      <?php foreach($students as $s):
        $level = $compliance[$s['student_id']] ?? 'N/A';
        $cls = match($level){ 'Good'=>'success','Moderate'=>'warning','Poor'=>'danger',default=>'secondary' };
      ?>
      <div class="col-md-4">
        <div class="d-flex align-items-center justify-content-between p-2 bg-light rounded">
          <div style="font-size:.83rem"><i class="fas fa-user-graduate me-1 text-muted"></i><?= esc($s['surname'].' '.$s['first_name']) ?> <span class="text-muted">(<?= esc($s['matric_no']) ?>)</span></div>
          <span class="badge bg-<?= $cls ?>"><?= $level ?></span>
        </div>
      </div>
      <?php endforeach ?>
    </div>
  </div>
</div>
<?php endif ?>

<!-- Filters -->
<div class="card mb-3">
  <div class="card-body py-2">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-3"><label class="form-label fw-semibold" style="font-size:.8rem">Student</label>
        <select class="form-select form-select-sm select2" name="student_id">
          <option value="">All Students</option>
          <?php foreach($students as $s): ?><option value="<?= $s['student_id'] ?>" <?= ($filters['student_id']==$s['student_id'])?'selected':'' ?>><?= esc($s['surname'].' '.$s['first_name'].' ('.$s['matric_no'].')') ?></option><?php endforeach ?>
        </select></div>
      <div class="col-md-2"><label class="form-label fw-semibold" style="font-size:.8rem">Status</label>
        <select class="form-select form-select-sm" name="status">
          <option value="">All</option>
          <?php foreach(['Draft','Submitted','Reviewed','Requires Attention'] as $st): ?><option value="<?= $st ?>" <?= ($filters['status']===$st)?'selected':'' ?>><?= $st ?></option><?php endforeach ?>
        </select></div>
      <div class="col-md-2"><label class="form-label fw-semibold" style="font-size:.8rem">From</label>
        <input type="date" class="form-control form-control-sm" name="date_from" value="<?= $filters['date_from'] ?? '' ?>"></div>
      <div class="col-md-2"><label class="form-label fw-semibold" style="font-size:.8rem">To</label>
        <input type="date" class="form-control form-control-sm" name="date_to" value="<?= $filters['date_to'] ?? '' ?>"></div>
      <div class="col-md-3 d-flex gap-1 align-items-end"><button class="btn btn-primary btn-sm"><i class="fas fa-filter me-1"></i>Filter</button><a href="/supervisor/activities" class="btn btn-outline-secondary btn-sm">Reset</a></div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header"><i class="fas fa-book-open me-2"></i>Activities (<?= count($activities) ?>)</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0" data-table>
      <thead><tr><th>Date</th><th>Student</th><th>Title</th><th>Category</th><th>Status</th><th>Evidence</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach($activities as $a):
        $bc = match($a['status']){'Draft'=>'badge-inactive','Submitted'=>'badge-pending','Reviewed'=>'badge-approved','Requires Attention'=>'badge-rejected',default=>'bg-secondary'};
      ?>
      <tr>
        <td style="font-size:.82rem"><?= formatDate($a['activity_date'],'d M Y') ?></td>
        <td>
          <div class="fw-semibold" style="font-size:.85rem"><?= esc($a['surname'].' '.$a['first_name']) ?></div>
          <small class="text-muted"><?= esc($a['matric_no']) ?></small>
        </td>
        <td style="max-width:200px;font-size:.85rem"><?= esc($a['title']) ?></td>
        <td><span class="badge bg-light text-dark" style="font-size:.73rem"><?= esc($a['category_name']??'—') ?></span></td>
        <td><span class="badge <?= $bc ?>"><?= $a['status'] ?></span></td>
        <td>
          <?php $fc = model('ActivityFileModel')->where('activity_id',$a['id'])->countAllResults(); ?>
          <?= $fc ? "<span class='badge bg-light text-primary'><i class='fas fa-paperclip me-1'></i>{$fc}</span>" : '<span class="text-muted">—</span>' ?>
        </td>
        <td><a href="/supervisor/activities/view/<?= $a['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a></td>
      </tr>
      <?php endforeach ?>
      <?php if(empty($activities)): ?><tr><td colspan="7" class="text-center text-muted py-4"><i class="fas fa-inbox fa-2x mb-2 d-block"></i>No activities found.</td></tr><?php endif ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>