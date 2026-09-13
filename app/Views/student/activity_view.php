<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/student_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php
$badgeClass = match($activity['status']) {
  'Draft'             => 'badge-inactive',
  'Submitted'         => 'badge-pending',
  'Reviewed'          => 'badge-approved',
  'Requires Attention'=> 'badge-rejected',
  default             => 'bg-secondary',
};
?>
<div class="d-flex align-items-center gap-2 mb-3">
  <a href="/student/activities" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back</a>
  <h5 class="mb-0 flex-grow-1"><?= esc($activity['title']) ?></h5>
  <span class="badge <?= $badgeClass ?> fs-6"><?= $activity['status'] ?></span>
</div>

<div class="row g-3">
  <!-- Left: Activity details + evidence -->
  <div class="col-lg-8">
    <div class="card mb-3">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-book-open me-2"></i>Activity Details</span>
        <small class="text-muted"><?= formatDate($activity['activity_date'],'d M Y') ?></small>
      </div>
      <div class="card-body">
        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <small class="text-muted d-block fw-bold" style="font-size:.72rem;text-transform:uppercase">Category</small>
            <span><?= esc($activity['category_name'] ?? '—') ?></span>
          </div>
          <div class="col-md-6">
            <small class="text-muted d-block fw-bold" style="font-size:.72rem;text-transform:uppercase">Submitted</small>
            <span><?= $activity['submitted_at'] ? formatDate($activity['submitted_at'],'d M Y H:i') : '—' ?></span>
          </div>
        </div>
        <div class="mb-3">
          <small class="text-muted d-block fw-bold mb-1" style="font-size:.72rem;text-transform:uppercase">Description</small>
          <div style="background:#f8fafc;border-radius:8px;padding:14px;font-size:.9rem;line-height:1.7;white-space:pre-wrap"><?= esc($activity['description']) ?></div>
        </div>
        <?php if($activity['learning_outcome']): ?>
        <div class="mb-2">
          <small class="text-muted d-block fw-bold mb-1" style="font-size:.72rem;text-transform:uppercase">Learning Outcome</small>
          <div style="background:#f0fdf4;border-radius:8px;padding:14px;font-size:.9rem;line-height:1.7;white-space:pre-wrap;border-left:3px solid #22c55e"><?= esc($activity['learning_outcome']) ?></div>
        </div>
        <?php endif ?>
      </div>
    </div>

    <!-- Evidence Upload -->
    <div class="card mb-3">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-paperclip me-2"></i>Evidence Files (<?= count($files) ?>)</span>
        <?php if($activity['status'] !== 'Reviewed'): ?>
        <button class="btn btn-outline-primary btn-sm" onclick="$('#uploadArea').toggleClass('d-none')"><i class="fas fa-upload me-1"></i>Upload</button>
        <?php endif ?>
      </div>

      <!-- Upload area -->
      <div id="uploadArea" class="<?= count($files)?'d-none':'' ?> card-body border-bottom">
        <div id="dropZone" style="border:2px dashed #cbd5e1;border-radius:10px;padding:30px;text-align:center;cursor:pointer;transition:.2s" onclick="$('#fileInput').click()" ondragover="event.preventDefault();this.style.background='#f0f9ff'" ondrop="handleDrop(event)" ondragleave="this.style.background=''">
          <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2 d-block"></i>
          <div class="fw-semibold mb-1">Drag & drop files here or click to browse</div>
          <small class="text-muted">Images: jpg, jpeg, png, webp (max 10MB) · Videos: mp4, webm (max 100MB)</small>
        </div>
        <input type="file" id="fileInput" multiple accept=".jpg,.jpeg,.png,.webp,.mp4,.webm" class="d-none" onchange="previewFiles(this.files)">
        <div id="filePreviewList" class="mt-2"></div>
        <button class="btn btn-primary btn-sm mt-2 d-none" id="uploadBtn" onclick="uploadFiles()"><i class="fas fa-upload me-1"></i>Upload Files</button>
      </div>

      <!-- Existing files -->
      <div class="card-body p-0">
        <?php if(empty($files)): ?>
        <div class="text-center text-muted py-4" style="font-size:.9rem"><i class="fas fa-folder-open fa-2x mb-2 d-block"></i>No evidence files uploaded yet.</div>
        <?php else: ?>
        <div class="row g-2 p-3">
          <?php foreach($files as $file): ?>
          <div class="col-6 col-md-4 col-lg-3">
            <?php if($file['file_type']==='image'): ?>
            <a href="/student/activities/file/<?= esc($file['file_path']) ?>" target="_blank">
              <img src="/student/activities/file/<?= esc($file['file_path']) ?>" style="width:100%;height:120px;object-fit:cover;border-radius:8px;border:2px solid #e2e8f0" alt="Evidence" loading="lazy">
            </a>
            <?php else: ?>
            <video src="/student/activities/file/<?= esc($file['file_path']) ?>" controls style="width:100%;height:120px;border-radius:8px;border:2px solid #e2e8f0"></video>
            <?php endif ?>
            <div class="mt-1 text-muted" style="font-size:.7rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= esc($file['file_name']) ?></div>
          </div>
          <?php endforeach ?>
        </div>
        <?php endif ?>
      </div>
    </div>
  </div>

  <!-- Right: Feedback -->
  <div class="col-lg-4">
    <div class="card">
      <div class="card-header"><i class="fas fa-comments me-2"></i>Supervisor Feedback (<?= count($feedback) ?>)</div>
      <div style="max-height:520px;overflow-y:auto">
        <?php if(empty($feedback)): ?>
        <div class="text-center text-muted py-4"><i class="fas fa-comment-slash fa-2x mb-2 d-block"></i>No feedback yet.</div>
        <?php else: ?>
        <?php foreach($feedback as $fb):
          $ic = match($fb['feedback_type']) { 'Comment'=>'comment', 'Recommendation'=>'lightbulb', 'Clarification'=>'question-circle', default=>'comment' };
          $cl = match($fb['feedback_type']) { 'Comment'=>'primary', 'Recommendation'=>'success', 'Clarification'=>'warning', default=>'secondary' };
        ?>
        <div class="p-3 border-bottom">
          <div class="d-flex align-items-center gap-2 mb-2">
            <span class="badge bg-<?= $cl ?>"><i class="fas fa-<?= $ic ?> me-1"></i><?= $fb['feedback_type'] ?></span>
            <small class="text-muted ms-auto"><?= formatDate($fb['created_at'],'d M H:i') ?></small>
          </div>
          <p style="font-size:.875rem;margin:0;line-height:1.6"><?= nl2br(esc($fb['feedback_text'])) ?></p>
          <small class="text-muted"><i class="fas fa-user-check me-1"></i><?= esc($fb['supervisor_name']) ?></small>
        </div>
        <?php endforeach ?>
        <?php endif ?>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
const activityId = <?= $activity['id'] ?>;
let selectedFiles = [];
function handleDrop(e) { e.preventDefault(); document.getElementById('dropZone').style.background=''; previewFiles(e.dataTransfer.files); }
function previewFiles(fileList) {
  selectedFiles = Array.from(fileList);
  const ul = $('#filePreviewList').empty();
  selectedFiles.forEach(f => ul.append(`<div class="d-flex align-items-center gap-2 py-1"><i class="fas fa-${f.type.startsWith('video')?'film':'image'} text-muted"></i><small>${f.name} (${(f.size/1024/1024).toFixed(1)}MB)</small></div>`));
  selectedFiles.length ? $('#uploadBtn').removeClass('d-none') : $('#uploadBtn').addClass('d-none');
}
function uploadFiles() {
  if (!selectedFiles.length) return;
  const fd = new FormData();
  selectedFiles.forEach(f => fd.append('evidence_files[]', f));
  fd.append('<?= csrf_token() ?>', CSRF);
  showLoader();
  $.ajax({ url:'/student/activities/upload/'+activityId, type:'POST', data:fd, processData:false, contentType:false,
    success:function(r){ if(r.csrf_hash)CSRF=r.csrf_hash; hideLoader();
      Swal.fire({icon:r.status?'success':'error',title:r.status?'Uploaded!':'Error',text:r.message});
      if(r.status) setTimeout(()=>location.reload(),1800);
    }, error:function(){ hideLoader(); Swal.fire({icon:'error',title:'Error',text:'Upload failed.'}); }
  },'json');
}
</script>
<?= $this->endSection() ?>