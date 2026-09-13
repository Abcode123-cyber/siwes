<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/student_sidebar') ?><?php
$evalRecord = model('EvaluationModel')->getForStudent(currentUser()['reference_id'] ?? 0);
if($evalRecord):
  $evalColor = match($evalRecord['status']){'Completed'=>'#d1fae5','Submitted'=>'#dbeafe',default=>'#fef3c7'};
  $evalBorder= match($evalRecord['status']){'Completed'=>'#22c55e','Submitted'=>'#3b82f6',default=>'#f59e0b'};
  $evalText  = match($evalRecord['status']){'Completed'=>'#065f46','Submitted'=>'#1e40af',default=>'#92400e'};
?>
<div class="card mb-3 border-0 mt-3" style="background:<?= $evalColor ?>;border-left:4px solid <?= $evalBorder ?> !important;border-radius:12px">
  <div class="card-body d-flex align-items-center gap-3 py-3">
    <div style="width:48px;height:48px;border-radius:50%;background:<?= $evalBorder ?>;display:flex;align-items:center;justify-content:center;flex-shrink:0">
      <i class="fas fa-<?= $evalRecord['status']==='Completed'?'award':'star' ?> text-white fa-lg"></i>
    </div>
    <div class="flex-grow-1">
      <div class="fw-bold" style="color:<?= $evalText ?>">Supervisor Evaluation — <?= $evalRecord['status'] ?></div>
      <?php if($evalRecord['status']==='Completed'): ?>
      <div style="font-size:.83rem;color:<?= $evalText ?>">Total Score: <strong><?= number_format($evalRecord['total_score'],1) ?>/100</strong> &bull; <?= esc($evalRecord['recommendation']??'—') ?></div>
      <?php else: ?>
      <div class="text-muted" style="font-size:.83rem">Your evaluation has been <?= strtolower($evalRecord['status']) ?>. Check your performance summary.</div>
      <?php endif ?>
    </div>
    <a href="/student/performance" class="btn btn-sm flex-shrink-0" style="background:<?= $evalBorder ?>;color:#fff;border:none">View Details</a>
  </div>
</div>
<?php endif ?>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php
$statusColors=['not_eligible'=>'secondary','no_exercise'=>'secondary','awaiting_placement'=>'warning','placement_pending'=>'info','placement_rejected'=>'danger','starts_soon'=>'primary','active'=>'success','completed'=>'success'];
$statusIcons=['not_eligible'=>'ban','no_exercise'=>'pause-circle','awaiting_placement'=>'hourglass-half','placement_pending'=>'clock','placement_rejected'=>'times-circle','starts_soon'=>'calendar-check','active'=>'check-circle','completed'=>'award'];
$st=$siwes_status['status']??'unknown';
$clr=$statusColors[$st]??'secondary';
$ico=$statusIcons[$st]??'question-circle';
?>
<!-- SIWES STATUS CARD -->
<div class="alert alert-<?= $clr ?> d-flex align-items-center gap-3 mb-4" style="border-radius:12px;padding:18px 24px">
  <i class="fas fa-<?= $ico ?> fa-2x"></i>
  <div>
    <div class="fw-bold" style="font-size:1.05rem"><?= esc($siwes_status['label']??'Unknown Status') ?></div>
    <?php if(isset($siwes_status['exercise'])): ?>
    <small class="opacity-75">Exercise: <?= esc($siwes_status['exercise']['exercise_name']) ?> &bull; <?= formatDate($siwes_status['exercise']['start_date']) ?> &mdash; <?= formatDate($siwes_status['exercise']['end_date']) ?></small>
    <?php endif ?>
  </div>
  <?php if($st==='awaiting_placement'): ?>
  <a href="/student/org-request" class="btn btn-warning btn-sm ms-auto">Submit Org Request</a>
  <?php endif ?>
</div>

<!-- COUNTDOWN (if starts soon) -->
<?php if($countdown): ?>
<div class="card mb-4" style="background:linear-gradient(135deg,#1a3c6b,#1e5096);color:#fff;border:none">
  <div class="card-body text-center py-4">
    <div class="mb-2"><i class="fas fa-hourglass-start fa-2x mb-2"></i></div>
    <h5 class="mb-3">SIWES Starts In</h5>
    <div class="d-flex justify-content-center gap-3">
      <?php foreach([[$countdown['days'],'Days'],[$countdown['hours'],'Hours'],[$countdown['minutes'],'Minutes']] as $cu): ?>
      <div style="background:rgba(255,255,255,.15);border-radius:10px;padding:16px 24px;min-width:80px">
        <div style="font-size:2rem;font-weight:700;line-height:1"><?= str_pad($cu[0],2,'0',STR_PAD_LEFT) ?></div>
        <div style="font-size:.72rem;opacity:.8;text-transform:uppercase;letter-spacing:1px"><?= $cu[1] ?></div>
      </div>
      <?php endforeach ?>
    </div>
  </div>
</div>
<?php endif ?>

<?php
// Quick attendance status block on dashboard
$todayAtt = model('AttendanceModel')->getTodayAttendance(currentUser()['reference_id'] ?? 0);
?>
<?php if(isset($siwes_status['exercise']) && date('Y-m-d') >= $siwes_status['exercise']['start_date'] && date('Y-m-d') <= $siwes_status['exercise']['end_date']): ?>
<div class="card mb-3 border-0" style="background:<?= $todayAtt&&$todayAtt['status']==='Present'?'#f0fdf4':'#fff7ed' ?>;border-left:4px solid <?= $todayAtt&&$todayAtt['status']==='Present'?'#22c55e':'#f59e0b' ?> !important;border-radius:12px">
  <div class="card-body d-flex align-items-center gap-3 py-3">
    <div style="width:48px;height:48px;border-radius:50%;background:<?= $todayAtt&&$todayAtt['status']==='Present'?'#dcfce7':'#fef3c7' ?>;display:flex;align-items:center;justify-content:center;flex-shrink:0">
      <i class="fas fa-<?= $todayAtt&&$todayAtt['status']==='Present'?'check-circle text-success':'clock text-warning' ?> fa-lg"></i>
    </div>
    <div class="flex-grow-1">
      <?php if($todayAtt&&$todayAtt['status']==='Present'): ?>
        <div class="fw-bold text-success">Attendance Recorded Today ✓</div>
        <div class="text-muted" style="font-size:.83rem">Checked in at <?= date('h:i A', strtotime($todayAtt['check_in_time'])) ?> &bull; Distance: <?= number_format($todayAtt['distance'],1) ?>m</div>
      <?php else: ?>
        <div class="fw-bold text-warning">Attendance Not Marked Yet</div>
        <div class="text-muted" style="font-size:.83rem">Remember to mark your attendance before the window closes.</div>
      <?php endif ?>
    </div>
    <?php if(!($todayAtt&&$todayAtt['status']==='Present')): ?>
    <a href="/student/attendance" class="btn btn-warning btn-sm flex-shrink-0"><i class="fas fa-camera me-1"></i>Mark Now</a>
    <?php else: ?>
    <a href="/student/attendance/history" class="btn btn-outline-success btn-sm flex-shrink-0"><i class="fas fa-history me-1"></i>History</a>
    <?php endif ?>
  </div>
</div>
<?php endif ?>

<?php
// Activity progress widget
if(isset($siwes_status['exercise'])):
  $actStats = model('ActivityModel')->countByStatus(currentUser()['reference_id'] ?? 0);
?>
<div class="card mb-3 border-0" style="background:#f0f9ff;border-left:4px solid #3b82f6 !important;border-radius:12px">
  <div class="card-body d-flex align-items-center gap-3 py-3">
    <div style="width:48px;height:48px;border-radius:50%;background:#dbeafe;display:flex;align-items:center;justify-content:center;flex-shrink:0">
      <i class="fas fa-book-open text-primary fa-lg"></i>
    </div>
    <div class="flex-grow-1">
      <div class="fw-bold text-primary">SIWES Logbook</div>
      <div class="text-muted" style="font-size:.83rem">
        <?= $actStats['total'] ?> total &bull;
        <?= ($actStats['Submitted']+$actStats['Reviewed']+$actStats['Requires Attention']) ?> submitted &bull;
        <?= $actStats['Reviewed'] ?> reviewed &bull;
        <?= $actStats['Draft'] ?> drafts
      </div>
    </div>
    <a href="/student/activities" class="btn btn-outline-primary btn-sm flex-shrink-0"><i class="fas fa-book-open me-1"></i>My Logbook</a>
  </div>
</div>
<?php endif ?>

<div class="row g-3">
  <!-- Student Info -->
  <div class="col-md-5">
    <div class="card">
      <div class="card-header"><i class="fas fa-user-graduate me-2"></i>My Information</div>
      <div class="card-body">
        <div class="text-center mb-3">
          <div style="width:64px;height:64px;border-radius:50%;background:#1a3c6b;color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:1.5rem;font-weight:700">
            <?= strtoupper(substr($student['surname']??'S',0,1)) ?>
          </div>
          <div class="fw-bold mt-2"><?= esc($student['surname'].' '.$student['first_name']) ?></div>
          <div class="text-primary fw-bold"><?= esc($student['matric_no']) ?></div>
        </div>
        <div class="row g-2">
          <?php foreach([['Department',$student['department_name']??'--'],['Level',$student['level_name']??'--'],['Programme',$student['programme_name']??'--'],['Study Mode',$student['study_mode_name']??'--'],['Session',$student['session_name']??'--']] as $f): ?>
          <div class="col-6"><div class="p-2 bg-light rounded"><small class="text-muted d-block" style="font-size:.7rem"><?= $f[0] ?></small><span style="font-size:.83rem;font-weight:600"><?= esc($f[1]) ?></span></div></div>
          <?php endforeach ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Placement Info -->
  <div class="col-md-7">
    <div class="card">
      <div class="card-header"><i class="fas fa-map-marker-alt me-2"></i>Placement Information</div>
      <div class="card-body">
        <?php if($placement): ?>
        <div class="mb-3 p-3 bg-success bg-opacity-10 rounded border border-success border-opacity-25">
          <div class="fw-bold text-success mb-1"><i class="fas fa-building me-2"></i><?= esc($placement['organization_name']) ?></div>
          <?php if($placement['address']??false): ?><div class="text-muted mb-1" style="font-size:.83rem"><i class="fas fa-location-dot me-1"></i><?= esc($placement['address']) ?></div><?php endif ?>
        </div>
        <div class="row g-2 mb-3">
          <?php foreach([['Start Date',formatDate($placement['placement_start_date']??'')],['End Date',formatDate($placement['placement_end_date']??'')],['Supervisor',$placement['supervisor_name']??'Not Assigned'],['Supervisor Email',$placement['supervisor_email']??'--']] as $f): ?>
          <div class="col-md-6"><div class="p-2 bg-light rounded"><small class="text-muted d-block" style="font-size:.7rem"><?= $f[0] ?></small><span style="font-size:.83rem;font-weight:600"><?= esc($f[1]) ?></span></div></div>
          <?php endforeach ?>
        </div>
        <?php elseif($st==='awaiting_placement'): ?>
        <div class="text-center py-4">
          <i class="fas fa-paper-plane fa-3x text-warning mb-3 d-block"></i>
          <p class="text-muted">You haven't been placed yet. Submit an organization request to get started.</p>
          <a href="/student/org-request" class="btn btn-warning">Submit Organization Request</a>
        </div>
        <?php elseif($st==='placement_pending'): ?>
        <div class="text-center py-4">
          <i class="fas fa-clock fa-3x text-info mb-3 d-block"></i>
          <p class="text-muted">Your placement is pending approval by your coordinator.</p>
        </div>
        <?php else: ?>
        <div class="text-center py-4 text-muted"><i class="fas fa-info-circle fa-2x mb-2 d-block"></i>No placement information available at this time.</div>
        <?php endif ?>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>