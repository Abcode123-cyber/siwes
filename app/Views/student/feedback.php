<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/student_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="card">
  <div class="card-header"><i class="fas fa-comments me-2"></i>All Supervisor Feedback (<?= count($feedback) ?>)</div>
  <?php if(empty($feedback)): ?>
  <div class="text-center py-5 text-muted"><i class="fas fa-comment-slash fa-3x mb-3 d-block"></i>No feedback received yet.</div>
  <?php else: ?>
  <div class="card-body p-0">
    <?php foreach($feedback as $fb):
      $ic = match($fb['feedback_type']) { 'Comment'=>'comment', 'Recommendation'=>'lightbulb', 'Clarification'=>'question-circle', default=>'comment' };
      $cl = match($fb['feedback_type']) { 'Comment'=>'primary', 'Recommendation'=>'success', 'Clarification'=>'warning', default=>'secondary' };
    ?>
    <div class="p-4 border-bottom">
      <div class="d-flex align-items-start gap-3">
        <div style="width:40px;height:40px;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:.9rem"><i class="fas fa-<?= $ic ?>"></i></div>
        <div class="flex-grow-1">
          <div class="d-flex align-items-center gap-2 mb-1">
            <span class="badge bg-<?= $cl ?>"><?= $fb['feedback_type'] ?></span>
            <a href="/student/activities/view/<?= $fb['activity_id'] ?>" class="text-decoration-none fw-semibold" style="font-size:.9rem"><?= esc($fb['activity_title']) ?></a>
            <span class="ms-auto text-muted" style="font-size:.78rem"><?= formatDate($fb['created_at'],'d M Y H:i') ?></span>
          </div>
          <p style="font-size:.9rem;line-height:1.7;margin:0"><?= nl2br(esc($fb['feedback_text'])) ?></p>
          <small class="text-muted"><i class="fas fa-user-check me-1"></i><?= esc($fb['supervisor_name']) ?> &bull; Activity: <?= formatDate($fb['activity_date'],'d M Y') ?></small>
        </div>
      </div>
    </div>
    <?php endforeach ?>
  </div>
  <?php endif ?>
</div>
<?= $this->endSection() ?>