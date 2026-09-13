<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/student_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<!-- Stats -->
<div class="row g-3 mb-4">
  <?php
  $attPct  = $analytics['percentage'] ?? 0;
  $actTotal= $act_stats['Submitted'] + $act_stats['Reviewed'] + $act_stats['Requires Attention'];
  $fbCount = count($feedback);
  $evalStatus = $evaluation['status'] ?? 'Not Started';
  $evalColor  = match($evalStatus){ 'Completed'=>'#065f46','Submitted'=>'#1e40af','Draft'=>'#92400e',default=>'#64748b' };
  $evalBg     = match($evalStatus){ 'Completed'=>'#d1fae5','Submitted'=>'#dbeafe','Draft'=>'#fef3c7',default=>'#f1f5f9' };
  $cards=[
    ['Attendance Rate','percent',$attPct.'%','#dbeafe','#1e40af'],
    ['Activities','book-open',$actTotal,'#d1fae5','#065f46'],
    ['Feedback','comments',$fbCount,'#ede9fe','#5b21b6'],
    ['Evaluation',$evalStatus==='Completed'?'award':'clock',$evalStatus,$evalBg,$evalColor],
  ];
  foreach($cards as $c): ?>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:<?= $c[3] ?>;color:<?= $c[4] ?>"><i class="fas fa-<?= $c[1] ?>"></i></div>
      <div><div class="stat-number" style="font-size:<?= strlen((string)$c[2])>6?'1rem':'1.6rem' ?>"><?= $c[2] ?></div><p class="stat-label"><?= $c[0] ?></p></div>
    </div>
  </div>
  <?php endforeach ?>
</div>

<div class="row g-3">
  <!-- Left column -->
  <div class="col-lg-5">
    <!-- Student info -->
    <div class="card mb-3">
      <div class="card-header"><i class="fas fa-user-graduate me-2"></i>My Profile</div>
      <div class="card-body">
        <div class="text-center mb-3">
          <div style="width:64px;height:64px;border-radius:50%;background:#1a3c6b;color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:1.4rem;font-weight:700"><?= strtoupper(substr($student['surname']??'S',0,1)) ?></div>
          <div class="fw-bold mt-2"><?= esc($student['surname'].' '.$student['first_name']) ?></div>
          <div class="text-primary"><?= esc($student['matric_no']) ?></div>
        </div>
        <div class="row g-2">
          <?php foreach([['Dept',$student['department_name']??'—'],['Level',$student['level_name']??'—'],['Programme',$student['programme_name']??'—'],['Session',$student['session_name']??'—']] as $f): ?>
          <div class="col-6"><div class="p-2 bg-light rounded"><small class="text-muted d-block" style="font-size:.7rem"><?= $f[0] ?></small><span style="font-size:.85rem;font-weight:600"><?= esc($f[1]) ?></span></div></div>
          <?php endforeach ?>
        </div>
      </div>
    </div>

    <!-- Attendance summary -->
    <?php if($analytics): ?>
    <div class="card mb-3">
      <div class="card-header"><i class="fas fa-calendar-check me-2"></i>Attendance Summary</div>
      <div class="card-body">
        <!-- Progress ring proxy with bar -->
        <div class="mb-3">
          <div class="d-flex justify-content-between mb-1" style="font-size:.83rem"><span>Attendance Rate</span><strong><?= $analytics['percentage'] ?>%</strong></div>
          <div class="progress" style="height:10px;border-radius:8px">
            <div class="progress-bar <?= $analytics['percentage']>=80?'bg-success':($analytics['percentage']>=60?'bg-warning':'bg-danger') ?>" style="width:<?= $analytics['percentage'] ?>%"></div>
          </div>
        </div>
        <div class="row g-2">
          <?php foreach([['Present Days',$analytics['total_present'],'#d1fae5','#065f46'],['Missed Days',$analytics['missed'],'#fee2e2','#991b1b'],['Total Workdays',$analytics['total_workdays'],'#dbeafe','#1e40af'],['This Month',$analytics['this_month_present'],'#fef3c7','#92400e']] as $s): ?>
          <div class="col-6"><div class="p-2 rounded text-center" style="background:<?= $s[2] ?>"><div class="fw-bold" style="color:<?= $s[3] ?>;font-size:1.2rem"><?= $s[1] ?></div><div style="color:<?= $s[3] ?>;font-size:.72rem"><?= $s[0] ?></div></div></div>
          <?php endforeach ?>
        </div>
      </div>
    </div>
    <?php endif ?>

    <!-- Activity summary -->
    <div class="card">
      <div class="card-header"><i class="fas fa-book-open me-2"></i>Activity Summary</div>
      <div class="card-body">
        <div class="row g-2">
          <?php foreach([['Total',$act_stats['total'],'#dbeafe','#1e40af'],['Submitted',$act_stats['Submitted']+$act_stats['Reviewed'],'#d1fae5','#065f46'],['Reviewed',$act_stats['Reviewed'],'#ede9fe','#5b21b6'],['Drafts',$act_stats['Draft'],'#f1f5f9','#64748b']] as $s): ?>
          <div class="col-6"><div class="p-2 rounded text-center" style="background:<?= $s[2] ?>"><div class="fw-bold" style="color:<?= $s[3] ?>;font-size:1.2rem"><?= $s[1] ?></div><div style="color:<?= $s[3] ?>;font-size:.72rem"><?= $s[0] ?></div></div></div>
          <?php endforeach ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Right column -->
  <div class="col-lg-7">
    <!-- Evaluation result -->
    <?php if($evaluation): ?>
    <div class="card mb-3" style="border:2px solid <?= $evaluation['status']==='Completed'?'#22c55e':'#3b82f6' ?>">
      <div class="card-header" style="background:<?= $evaluation['status']==='Completed'?'#22c55e':'#3b82f6' ?>;color:#fff">
        <i class="fas fa-<?= $evaluation['status']==='Completed'?'award':'paper-plane' ?> me-2"></i>
        Supervisor Evaluation — <?= $evaluation['status'] ?>
      </div>
      <div class="card-body">
        <div class="row g-3 mb-3">
          <?php foreach([['Attendance Score',number_format($evaluation['attendance_score'],1).'/100'],['Activity Score',number_format($evaluation['activity_score'],1).'/100'],['Total Score',number_format($evaluation['total_score'],1).'/100'],['Recommendation',$evaluation['recommendation']??'—']] as $f): ?>
          <div class="col-6"><div class="p-3 bg-light rounded text-center"><small class="text-muted d-block" style="font-size:.7rem;text-transform:uppercase"><?= $f[0] ?></small><span class="fw-bold fs-5"><?= esc($f[1]) ?></span></div></div>
          <?php endforeach ?>
        </div>
        <?php if($evaluation['remarks']): ?>
        <div><small class="text-muted fw-bold d-block mb-1" style="font-size:.72rem;text-transform:uppercase">Remarks</small><div style="background:#f8fafc;border-radius:8px;padding:12px;font-size:.875rem;line-height:1.6"><?= nl2br(esc($evaluation['remarks'])) ?></div></div>
        <?php endif ?>
      </div>
    </div>
    <?php else: ?>
    <div class="card mb-3" style="border:2px dashed #e2e8f0">
      <div class="card-body text-center py-5 text-muted"><i class="fas fa-star fa-3x mb-3 d-block"></i><h6>Evaluation Not Yet Submitted</h6><p>Your supervisor has not submitted your evaluation yet.</p></div>
    </div>
    <?php endif ?>

    <!-- Recent feedback -->
    <div class="card">
      <div class="card-header d-flex justify-content-between">
        <span><i class="fas fa-comments me-2"></i>Recent Feedback (<?= count($feedback) ?>)</span>
        <a href="/student/activities/feedback" class="btn btn-outline-primary btn-sm">View All</a>
      </div>
      <div style="max-height:280px;overflow-y:auto">
        <?php foreach(array_slice($feedback,0,5) as $fb):
          $ic=match($fb['feedback_type']){'Comment'=>'comment','Recommendation'=>'lightbulb','Clarification'=>'question-circle',default=>'comment'};
          $cl=match($fb['feedback_type']){'Comment'=>'primary','Recommendation'=>'success','Clarification'=>'warning',default=>'secondary'};
        ?>
        <div class="p-3 border-bottom">
          <div class="d-flex align-items-center gap-2 mb-1">
            <span class="badge bg-<?= $cl ?>"><i class="fas fa-<?= $ic ?> me-1"></i><?= $fb['feedback_type'] ?></span>
            <small class="text-muted ms-auto"><?= formatDate($fb['created_at'],'d M') ?></small>
          </div>
          <p style="font-size:.875rem;margin:0"><?= esc(mb_strimwidth($fb['feedback_text'],0,120,'...')) ?></p>
          <small class="text-muted">On: <em><?= esc($fb['activity_title']) ?></em></small>
        </div>
        <?php endforeach ?>
        <?php if(empty($feedback)): ?><div class="text-center text-muted py-4 small">No feedback yet.</div><?php endif ?>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>