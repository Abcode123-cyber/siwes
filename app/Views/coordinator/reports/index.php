<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/coordinator_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<?php $c=$compliance; $dept=$department; ?>
<div class="alert alert-primary py-2 mb-3" style="font-size:.85rem"><i class="fas fa-building me-2"></i>Department: <strong><?= esc($dept['name']??'') ?></strong></div>

<!-- Summary cards -->
<div class="row g-3 mb-4">
  <?php $cards=[
    ['Total Students','users',$c['total_students'],'#dbeafe','#1e40af'],
    ['No Attendance','calendar-times',count($c['no_attendance']),'#fee2e2','#991b1b'],
    ['No Activities','book',count($c['no_activities']),'#fef3c7','#92400e'],
    ['No Evaluation','star',count($c['no_evaluation']),'#ede9fe','#5b21b6'],
  ]; foreach($cards as $card): ?>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:<?= $card[3] ?>;color:<?= $card[4] ?>"><i class="fas fa-<?= $card[1] ?>"></i></div>
      <div><div class="stat-number"><?= $card[2] ?></div><p class="stat-label"><?= $card[0] ?></p></div>
    </div>
  </div>
  <?php endforeach ?>
</div>

<!-- Students requiring attention -->
<?php if(!empty($c['poor_compliance']) || !empty($c['no_attendance']) || !empty($c['no_activities'])): ?>
<div class="row g-3 mb-4">
  <?php foreach([['Poor Activity Compliance',$c['poor_compliance'],'warning'],['No Attendance',$c['no_attendance'],'danger'],['No Activities',$c['no_activities'],'warning']] as $group):
    if(empty($group[0])) continue; ?>
  <div class="col-md-4">
    <div class="card border-<?= $group[2] ?>">
      <div class="card-header text-<?= $group[2] ?> fw-bold" style="font-size:.85rem"><i class="fas fa-exclamation-triangle me-2"></i><?= $group[0] ?> (<?= count($group[1]) ?>)</div>
      <div class="card-body p-2" style="max-height:160px;overflow-y:auto">
        <?php foreach($group[1] as $s): ?>
        <div class="d-flex align-items-center gap-2 py-1 border-bottom" style="font-size:.82rem">
          <i class="fas fa-user text-muted"></i>
          <div><div class="fw-semibold"><?= esc($s['surname'].' '.$s['first_name']) ?></div><small class="text-muted"><?= esc($s['matric_no']) ?></small></div>
        </div>
        <?php endforeach ?>
      </div>
    </div>
  </div>
  <?php endforeach ?>
</div>
<?php endif ?>

<!-- Student performance table -->
<div class="card">
  <div class="card-header"><i class="fas fa-chart-bar me-2"></i>Student Performance Summary</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0" data-table>
      <thead><tr><th>Student</th><th>Matric No</th><th>Organization</th><th>Attendance Days</th><th>Att. Rate</th><th>Activities</th><th>Evaluation</th></tr></thead>
      <tbody>
      <?php foreach($student_stats as $ss):
        $s=$ss['student']; $attPct=$ss['att_pct'];
        $attClass=$attPct>=80?'text-success':($attPct>=60?'text-warning':'text-danger');
        $evalStatus=$ss['eval']['status']??'None';
        $evalBc=match($evalStatus){'Completed'=>'badge-approved','Submitted'=>'badge-pending','Draft'=>'badge-inactive',default=>'badge-inactive'};
      ?>
      <tr>
        <td class="fw-semibold" style="font-size:.85rem"><?= esc($s['surname'].' '.$s['first_name']) ?></td>
        <td class="text-primary"><?= esc($s['matric_no']) ?></td>
        <td style="font-size:.82rem"><?= esc($ss['placement']['organization_name']??'Not placed') ?></td>
        <td><?= $ss['att_count'] ?></td>
        <td>
          <div class="d-flex align-items-center gap-2">
            <div class="progress flex-grow-1" style="height:5px;border-radius:4px"><div class="progress-bar <?= $attPct>=80?'bg-success':($attPct>=60?'bg-warning':'bg-danger') ?>" style="width:<?= $attPct ?>%"></div></div>
            <span class="<?= $attClass ?>" style="font-size:.78rem;min-width:34px;font-weight:600"><?= $attPct ?>%</span>
          </div>
        </td>
        <td><?= $ss['act_count'] ?></td>
        <td><span class="badge <?= $evalBc ?>"><?= $evalStatus ?></span></td>
      </tr>
      <?php endforeach ?>
      <?php if(empty($student_stats)): ?><tr><td colspan="7" class="text-center text-muted py-4">No student data available.</td></tr><?php endif ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Evaluation summary -->
<?php if(!empty($evaluations)): ?>
<div class="card mt-3">
  <div class="card-header"><i class="fas fa-star me-2"></i>Evaluation Summary (<?= count($evaluations) ?>)</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0" data-table>
      <thead><tr><th>Student</th><th>Supervisor</th><th>Att. Score</th><th>Act. Score</th><th>Total</th><th>Recommendation</th><th>Status</th></tr></thead>
      <tbody>
      <?php foreach($evaluations as $e):
        $bc=match($e['status']){'Draft'=>'badge-inactive','Submitted'=>'badge-pending','Completed'=>'badge-approved',default=>'bg-secondary'};
      ?>
      <tr>
        <td class="fw-semibold" style="font-size:.85rem"><?= esc($e['surname'].' '.$e['first_name']) ?></td>
        <td style="font-size:.82rem"><?= esc($e['supervisor_name']??'—') ?></td>
        <td><?= number_format($e['attendance_score'],1) ?></td>
        <td><?= number_format($e['activity_score'],1) ?></td>
        <td class="fw-bold"><?= number_format($e['total_score'],1) ?></td>
        <td style="font-size:.82rem"><?= esc($e['recommendation']??'—') ?></td>
        <td><span class="badge <?= $bc ?>"><?= $e['status'] ?></span></td>
      </tr>
      <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif ?>
<?= $this->endSection() ?>