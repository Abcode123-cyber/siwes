<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/supervisor_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php
$bc = match($activity['status']){'Draft'=>'badge-inactive','Submitted'=>'badge-pending','Reviewed'=>'badge-approved','Requires Attention'=>'badge-rejected',default=>'bg-secondary'};
?>
<div class="d-flex align-items-center gap-2 mb-3">
  <a href="/supervisor/activities" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back</a>
  <h5 class="mb-0 flex-grow-1"><?= esc($activity['title']) ?></h5>
  <span class="badge <?= $bc ?> fs-6"><?= $activity['status'] ?></span>
</div>

<div class="row g-3">
  <!-- Left: Activity + Evidence -->
  <div class="col-lg-7">
    <!-- Student info -->
    <div class="card mb-3">
      <div class="card-body d-flex align-items-center gap-3 py-3">
        <div style="width:46px;height:46px;border-radius:50%;background:#1a3c6b;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1.1rem;flex-shrink:0"><?= strtoupper(substr($activity['surname']??'S',0,1)) ?></div>
        <div>
          <div class="fw-bold"><?= esc($activity['surname'].' '.$activity['first_name']) ?></div>
          <small class="text-muted"><?= esc($activity['matric_no']) ?> &bull; <?= esc($activity['department_name']??'') ?></small>
        </div>
        <div class="ms-auto text-muted" style="font-size:.83rem"><?= formatDate($activity['activity_date'],'d M Y') ?></div>
      </div>
    </div>

    <!-- Activity details -->
    <div class="card mb-3">
      <div class="card-header"><i class="fas fa-book-open me-2"></i>Activity Details</div>
      <div class="card-body">
        <div class="mb-3">
          <small class="text-muted fw-bold d-block mb-1" style="font-size:.72rem;text-transform:uppercase">Description</small>
          <div style="background:#f8fafc;border-radius:8px;padding:14px;font-size:.9rem;line-height:1.7;white-space:pre-wrap"><?= esc($activity['description']) ?></div>
        </div>
        <?php if($activity['learning_outcome']): ?>
        <div>
          <small class="text-muted fw-bold d-block mb-1" style="font-size:.72rem;text-transform:uppercase">Learning Outcome</small>
          <div style="background:#f0fdf4;border-radius:8px;padding:14px;font-size:.9rem;line-height:1.7;white-space:pre-wrap;border-left:3px solid #22c55e"><?= esc($activity['learning_outcome']) ?></div>
        </div>
        <?php endif ?>
      </div>
    </div>

    <!-- Evidence -->
    <div class="card mb-3">
      <div class="card-header"><i class="fas fa-paperclip me-2"></i>Evidence (<?= count($files) ?>)</div>
      <div class="card-body">
        <?php if(empty($files)): ?>
        <div class="text-center text-muted py-3"><i class="fas fa-folder-open fa-2x mb-2 d-block"></i>No evidence uploaded.</div>
        <?php else: ?>
        <div class="row g-2">
          <?php foreach($files as $f): ?>
          <div class="col-6 col-md-4">
            <?php if($f['file_type']==='image'): ?>
            <a href="/supervisor/activities/file/<?= esc($f['file_path']) ?>" target="_blank">
              <img src="/supervisor/activities/file/<?= esc($f['file_path']) ?>" style="width:100%;height:110px;object-fit:cover;border-radius:8px;border:2px solid #e2e8f0" loading="lazy">
            </a>
            <?php else: ?>
            <video src="/supervisor/activities/file/<?= esc($f['file_path']) ?>" controls style="width:100%;height:110px;border-radius:8px;border:2px solid #e2e8f0"></video>
            <?php endif ?>
            <div class="text-muted mt-1" style="font-size:.7rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= esc($f['file_name']) ?></div>
          </div>
          <?php endforeach ?>
        </div>
        <?php endif ?>
      </div>
    </div>

    <!-- Review actions (only for submitted activities) -->
    <?php if(in_array($activity['status'],['Submitted','Requires Attention'])): ?>
    <div class="card border-primary">
      <div class="card-header bg-primary text-white"><i class="fas fa-clipboard-check me-2"></i>Review Decision</div>
      <div class="card-body d-flex gap-2">
        <button class="btn btn-success" onclick="reviewActivity('Reviewed')"><i class="fas fa-check-circle me-2"></i>Mark as Reviewed</button>
        <button class="btn btn-warning" onclick="reviewActivity('Requires Attention')"><i class="fas fa-exclamation-triangle me-2"></i>Requires Attention</button>
      </div>
    </div>
    <?php endif ?>
  </div>

  <!-- Right: Feedback -->
  <div class="col-lg-5">
    <div class="card" style="position:sticky;top:80px">
      <div class="card-header"><i class="fas fa-comments me-2"></i>Feedback (<?= count($feedback) ?>)</div>
      <div style="max-height:340px;overflow-y:auto">
        <?php foreach($feedback as $fb):
          $ic = match($fb['feedback_type']){'Comment'=>'comment','Recommendation'=>'lightbulb','Clarification'=>'question-circle',default=>'comment'};
          $cl = match($fb['feedback_type']){'Comment'=>'primary','Recommendation'=>'success','Clarification'=>'warning',default=>'secondary'};
        ?>
        <div class="p-3 border-bottom">
          <div class="d-flex align-items-center gap-2 mb-1">
            <span class="badge bg-<?= $cl ?>"><i class="fas fa-<?= $ic ?> me-1"></i><?= $fb['feedback_type'] ?></span>
            <small class="text-muted ms-auto"><?= formatDate($fb['created_at'],'d M H:i') ?></small>
          </div>
          <p style="font-size:.875rem;margin:0;line-height:1.6"><?= nl2br(esc($fb['feedback_text'])) ?></p>
        </div>
        <?php endforeach ?>
        <?php if(empty($feedback)): ?><div class="text-center text-muted py-3 small">No feedback yet.</div><?php endif ?>
      </div>

      <!-- Add feedback -->
      <div class="card-body border-top">
        <div class="mb-2">
          <select class="form-select form-select-sm mb-2" id="fbType">
            <option value="Comment">Comment</option>
            <option value="Recommendation">Recommendation</option>
            <option value="Clarification">Clarification</option>
          </select>
          <textarea class="form-control" id="fbText" rows="3" placeholder="Write your feedback..."></textarea>
        </div>
        <button class="btn btn-primary btn-sm w-100" onclick="submitFeedback()"><i class="fas fa-paper-plane me-1"></i>Submit Feedback</button>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
const actId = <?= $activity['id'] ?>;
function reviewActivity(status) {
  confirmAction('Mark this activity as "'+status+'"?', '/supervisor/activities/review/'+actId, {status:status}, ()=>location.reload());
}
function submitFeedback() {
  var t=$('#fbText').val().trim();
  if(!t){Swal.fire({icon:'warning',title:'Required',text:'Please enter feedback text.'});return;}
  ajaxPost('/supervisor/activities/feedback/'+actId,{feedback_type:$('#fbType').val(),feedback_text:t},function(){
    $('#fbText').val('');location.reload();
  });
}
</script>
<?= $this->endSection() ?>