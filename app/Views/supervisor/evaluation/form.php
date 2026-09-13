<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/supervisor_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex align-items-center gap-2 mb-3">
  <a href="/supervisor/evaluations" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back</a>
  <h5 class="mb-0">Evaluate: <?= esc($student['surname'].' '.$student['first_name']) ?></h5>
  <?php if(($evaluation['status']??'') === 'Completed'): ?>
  <span class="badge badge-approved ms-auto"><i class="fas fa-lock me-1"></i>Completed — Read Only</span>
  <?php endif ?>
</div>

<div class="row g-3">
  <!-- Student snapshot -->
  <div class="col-lg-4">
    <div class="card mb-3">
      <div class="card-header"><i class="fas fa-user-graduate me-2"></i>Student</div>
      <div class="card-body text-center py-3">
        <div style="width:64px;height:64px;border-radius:50%;background:#1a3c6b;color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:1.4rem;font-weight:700"><?= strtoupper(substr($student['surname']??'S',0,1)) ?></div>
        <div class="fw-bold mt-2"><?= esc($student['surname'].' '.$student['first_name']) ?></div>
        <div class="text-primary"><?= esc($student['matric_no']) ?></div>
        <small class="text-muted"><?= esc($student['department_name']??'') ?></small>
      </div>
    </div>
    <div class="card mb-3">
      <div class="card-header"><i class="fas fa-chart-bar me-2"></i>Activity Summary</div>
      <div class="card-body">
        <div class="row g-2">
          <?php foreach([['Days Present','calendar-check',$att_count,'#d1fae5','#065f46'],['Activities','book-open',$act_count,'#dbeafe','#1e40af']] as $s): ?>
          <div class="col-6"><div class="p-2 text-center rounded" style="background:<?= $s[3] ?>"><i class="fas fa-<?= $s[1] ?> mb-1 d-block" style="color:<?= $s[4] ?>"></i><div class="fw-bold" style="color:<?= $s[4] ?>"><?= $s[2] ?></div><div style="font-size:.72rem;color:<?= $s[4] ?>"><?= $s[0] ?></div></div></div>
          <?php endforeach ?>
        </div>
      </div>
    </div>
    <?php if($placement): ?>
    <div class="card">
      <div class="card-header"><i class="fas fa-building me-2"></i>Organization</div>
      <div class="card-body" style="font-size:.85rem">
        <div class="fw-semibold"><?= esc($placement['organization_name']) ?></div>
        <?php if($placement['address']??false): ?><small class="text-muted"><?= esc($placement['address']) ?></small><?php endif ?>
      </div>
    </div>
    <?php endif ?>
  </div>

  <!-- Evaluation form -->
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header"><i class="fas fa-star me-2"></i>Evaluation Form</div>
      <div class="card-body p-4">
        <?php $readonly = ($evaluation['status']??'') === 'Completed' ? 'readonly disabled' : ''; ?>
        <form id="evalForm"><?= csrf_field() ?>
          <input type="hidden" name="student_id" value="<?= $student['id'] ?>">

          <div class="row mb-4">
            <div class="col-md-6">
              <label class="form-label fw-semibold">Attendance Score <span class="text-muted">(0 – 100)</span></label>
              <input type="number" class="form-control" name="attendance_score" id="attScore" min="0" max="100" step="0.5" value="<?= $evaluation['attendance_score'] ?? '' ?>" <?= $readonly ?> required>
              <div class="form-text">Auto-attendance rate: <?= $att_count ?> days</div>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Activity Score <span class="text-muted">(0 – 100)</span></label>
              <input type="number" class="form-control" name="activity_score" id="actScore" min="0" max="100" step="0.5" value="<?= $evaluation['activity_score'] ?? '' ?>" <?= $readonly ?> required>
              <div class="form-text">Activities submitted: <?= $act_count ?></div>
            </div>
          </div>

          <!-- Live score preview -->
          <div class="p-3 mb-4 rounded text-center" style="background:linear-gradient(135deg,#1a3c6b,#1e5096);color:#fff">
            <div style="font-size:.8rem;opacity:.8">TOTAL SCORE (Average)</div>
            <div style="font-size:2.5rem;font-weight:700" id="totalPreview"><?= $evaluation ? number_format($evaluation['total_score'],1) : '—' ?></div>
            <div style="font-size:.75rem;opacity:.7">/ 100</div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Recommendation <span class="text-danger">*</span></label>
            <select class="form-select" name="recommendation" <?= $readonly ?> required>
              <option value="">Select Recommendation</option>
              <?php foreach(['Excellent','Very Good','Good','Fair','Poor'] as $r): ?>
              <option value="<?= $r ?>" <?= ($evaluation['recommendation']??'')===$r?'selected':'' ?>><?= $r ?></option>
              <?php endforeach ?>
            </select>
          </div>

          <div class="mb-4">
            <label class="form-label fw-semibold">Remarks</label>
            <textarea class="form-control" name="remarks" rows="4" placeholder="Provide your overall observations about this student's SIWES performance..." <?= $readonly ?>><?= esc($evaluation['remarks']??'') ?></textarea>
          </div>

          <?php if(($evaluation['status']??'') !== 'Completed'): ?>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-primary" onclick="saveEval('draft')"><i class="fas fa-save me-2"></i>Save Draft</button>
            <button type="button" class="btn btn-success px-4" onclick="saveEval('submit')"><i class="fas fa-paper-plane me-2"></i>Submit Evaluation</button>
          </div>
          <?php else: ?>
          <div class="alert alert-success"><i class="fas fa-lock me-2"></i>This evaluation was completed on <?= formatDate($evaluation['completed_at'],'d M Y H:i') ?>. It is now read-only.</div>
          <?php endif ?>
        </form>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function updateTotal() {
  var a=parseFloat($('#attScore').val())||0, b=parseFloat($('#actScore').val())||0;
  $('#totalPreview').text(((a+b)/2).toFixed(1));
}
$('#attScore,#actScore').on('input',updateTotal);
function saveEval(action) {
  var d={}; $('#evalForm').serializeArray().forEach(f=>d[f.name]=f.value); d.action=action;
  if(!d.recommendation){Swal.fire({icon:'warning',title:'Required',text:'Please select a recommendation.'});return;}
  if(action==='submit'){
    Swal.fire({title:'Submit Evaluation?',text:'Once submitted, this evaluation cannot be un-submitted.',icon:'question',showCancelButton:true,confirmButtonColor:'#16a34a',confirmButtonText:'Yes, submit'}).then(r=>{if(r.isConfirmed)doSave(d,action)});
  } else doSave(d,action);
}
function doSave(d,action){ ajaxPost('/supervisor/evaluations/save',d,function(r){if(action==='submit')setTimeout(()=>location.href='/supervisor/evaluations',2000);}); }
</script>
<?= $this->endSection() ?>