<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/coordinator_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<div class="row g-3 mb-4">
  <?php $cards=[
    ['Total Activities','layer-group',$total,'#dbeafe','#1e40af'],
    ['Submitted','paper-plane',$submitted,'#fef3c7','#92400e'],
    ['Reviewed','check-double',$reviewed,'#d1fae5','#065f46'],
    ['No Activities','user-times',count($no_activity),'#fee2e2','#991b1b'],
  ]; foreach($cards as $c): ?>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:<?= $c[3] ?>;color:<?= $c[4] ?>"><i class="fas fa-<?= $c[1] ?>"></i></div>
      <div><div class="stat-number"><?= $c[2] ?></div><p class="stat-label"><?= $c[0] ?></p></div>
    </div>
  </div>
  <?php endforeach ?>
</div>

<!-- Students with no activities -->
<?php if(!empty($no_activity)): ?>
<div class="card mb-3 border-warning">
  <div class="card-header text-warning"><i class="fas fa-exclamation-triangle me-2"></i>Students With No Submitted Activities (<?= count($no_activity) ?>)</div>
  <div class="card-body">
    <div class="row g-2">
      <?php foreach($no_activity as $s): ?>
      <div class="col-md-4">
        <div class="d-flex align-items-center gap-2 p-2 bg-light rounded">
          <i class="fas fa-user-graduate text-muted"></i>
          <div style="font-size:.83rem"><span class="fw-semibold"><?= esc($s['surname'].' '.$s['first_name']) ?></span><br><small class="text-muted"><?= esc($s['matric_no']) ?></small></div>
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
      <div class="col-md-2"><select class="form-select form-select-sm" name="session_id"><option value="">All Sessions</option><?php foreach($sessions as $s): ?><option value="<?= $s['id'] ?>" <?= ($filters['session_id']==$s['id'])?'selected':'' ?>><?= esc($s['session_name']) ?></option><?php endforeach ?></select></div>
      <div class="col-md-2"><select class="form-select form-select-sm" name="level_id"><option value="">All Levels</option><?php foreach($levels as $l): ?><option value="<?= $l['id'] ?>" <?= ($filters['level_id']==$l['id'])?'selected':'' ?>><?= esc($l['name']) ?></option><?php endforeach ?></select></div>
      <div class="col-md-2"><select class="form-select form-select-sm" name="programme_id"><option value="">All Programmes</option><?php foreach($programmes as $p): ?><option value="<?= $p['id'] ?>" <?= ($filters['programme_id']==$p['id'])?'selected':'' ?>><?= esc($p['name']) ?></option><?php endforeach ?></select></div>
      <div class="col-md-2"><select class="form-select form-select-sm" name="status"><option value="">All Statuses</option><?php foreach(['Draft','Submitted','Reviewed','Requires Attention'] as $st): ?><option value="<?= $st ?>" <?= ($filters['status']===$st)?'selected':'' ?>><?= $st ?></option><?php endforeach ?></select></div>
      <div class="col-md-2 d-flex gap-1"><button class="btn btn-primary btn-sm"><i class="fas fa-filter me-1"></i>Filter</button><a href="/coordinator/activities" class="btn btn-outline-secondary btn-sm">Reset</a></div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header"><i class="fas fa-book-open me-2"></i>Department Activities (<?= count($activities) ?>)</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0" data-table>
      <thead><tr><th>Date</th><th>Student</th><th>Title</th><th>Level</th><th>Programme</th><th>Status</th></tr></thead>
      <tbody>
      <?php foreach($activities as $a):
        $bc = match($a['status']){'Draft'=>'badge-inactive','Submitted'=>'badge-pending','Reviewed'=>'badge-approved','Requires Attention'=>'badge-rejected',default=>'bg-secondary'};
      ?>
      <tr>
        <td style="font-size:.82rem"><?= formatDate($a['activity_date'],'d M Y') ?></td>
        <td><div class="fw-semibold" style="font-size:.85rem"><?= esc($a['surname'].' '.$a['first_name']) ?></div><small class="text-muted"><?= esc($a['matric_no']) ?></small></td>
        <td style="font-size:.85rem;max-width:200px"><?= esc($a['title']) ?></td>
        <td><?= esc($a['level_name']??'—') ?></td>
        <td style="font-size:.82rem"><?= esc($a['programme_name']??'—') ?></td>
        <td><span class="badge <?= $bc ?>"><?= $a['status'] ?></span></td>
      </tr>
      <?php endforeach ?>
      <?php if(empty($activities)): ?><tr><td colspan="6" class="text-center text-muted py-4"><i class="fas fa-inbox fa-2x mb-2 d-block"></i>No activities found.</td></tr><?php endif ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>