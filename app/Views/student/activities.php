<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/student_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<!-- Stats Strip -->
<div class="row g-3 mb-4">
  <?php $sc=[
    ['Total','layer-group',$stats['total'],'#dbeafe','#1e40af'],
    ['Submitted','paper-plane',$stats['Submitted']+$stats['Reviewed']+$stats['Requires Attention'],'#fef3c7','#92400e'],
    ['Reviewed','check-double',$stats['Reviewed'],'#d1fae5','#065f46'],
    ['Needs Attention','exclamation-triangle',$stats['Requires Attention'],'#fee2e2','#991b1b'],
  ]; foreach($sc as $s): ?>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:<?= $s[3] ?>;color:<?= $s[4] ?>"><i class="fas fa-<?= $s[1] ?>"></i></div>
      <div><div class="stat-number"><?= $s[2] ?></div><p class="stat-label"><?= $s[0] ?></p></div>
    </div>
  </div>
  <?php endforeach ?>
</div>

<?php if(!$eligible['status']): ?>
<div class="alert alert-warning d-flex align-items-center gap-3 mb-4" style="border-radius:12px">
  <i class="fas fa-exclamation-triangle fa-2x"></i>
  <div><div class="fw-bold">Cannot Submit Activities</div><div><?= esc($eligible['message']) ?></div></div>
</div>
<?php endif ?>

<div class="card mb-3">
  <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <span><i class="fas fa-book-open me-2"></i>My SIWES Logbook</span>
    <?php if($eligible['status']): ?>
    <button class="btn btn-primary btn-sm" onclick="openActivityModal()"><i class="fas fa-plus me-1"></i>New Activity</button>
    <?php endif ?>
  </div>

  <!-- Filters -->
  <div class="card-body border-bottom py-2">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-2"><select class="form-select form-select-sm" name="month">
        <option value="">All Months</option>
        <?php for($m=1;$m<=12;$m++): ?><option value="<?= $m ?>" <?= ($filters['month']==$m)?'selected':'' ?>><?= date('M',mktime(0,0,0,$m,1)) ?></option><?php endfor ?>
      </select></div>
      <div class="col-md-2"><select class="form-select form-select-sm" name="year">
        <?php for($y=date('Y');$y>=date('Y')-3;$y--): ?><option value="<?= $y ?>" <?= ($filters['year']==$y)?'selected':'' ?>><?= $y ?></option><?php endfor ?>
      </select></div>
      <div class="col-md-2"><select class="form-select form-select-sm" name="status">
        <option value="">All Statuses</option>
        <?php foreach(['Draft','Submitted','Reviewed','Requires Attention'] as $st): ?>
        <option value="<?= $st ?>" <?= ($filters['status']===$st)?'selected':'' ?>><?= $st ?></option>
        <?php endforeach ?>
      </select></div>
      <div class="col-md-3"><select class="form-select form-select-sm" name="category_id">
        <option value="">All Categories</option>
        <?php foreach($categories as $c): ?><option value="<?= $c['id'] ?>" <?= ($filters['category_id']==$c['id'])?'selected':'' ?>><?= esc($c['name']) ?></option><?php endforeach ?>
      </select></div>
      <div class="col-md-1"><button class="btn btn-primary btn-sm w-100"><i class="fas fa-filter"></i></button></div>
      <div class="col-md-2"><a href="/student/activities" class="btn btn-outline-secondary btn-sm w-100">Clear</a></div>
    </form>
  </div>

  <!-- Activity Timeline -->
  <div class="card-body p-0">
    <?php if(empty($activities)): ?>
    <div class="text-center py-5 text-muted">
      <i class="fas fa-book-open fa-3x mb-3 d-block"></i>
      <p class="mb-1">No activities recorded yet.</p>
      <?php if($eligible['status']): ?><button class="btn btn-primary btn-sm" onclick="openActivityModal()"><i class="fas fa-plus me-1"></i>Add Your First Activity</button><?php endif ?>
    </div>
    <?php else: ?>
    <div class="table-responsive">
      <table class="table table-hover mb-0" data-table>
        <thead><tr><th>Date</th><th>Title</th><th>Category</th><th>Status</th><th>Evidence</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach($activities as $a): ?>
        <?php
          $badgeClass = match($a['status']) {
            'Draft'             => 'badge-inactive',
            'Submitted'         => 'badge-pending',
            'Reviewed'          => 'badge-approved',
            'Requires Attention'=> 'badge-rejected',
            default             => 'bg-secondary',
          };
        ?>
        <tr>
          <td style="font-size:.83rem"><?= formatDate($a['activity_date'],'d M Y') ?></td>
          <td class="fw-semibold"><?= esc($a['title']) ?></td>
          <td><span class="badge bg-light text-dark" style="font-size:.75rem"><?= esc($a['category_name']??'—') ?></span></td>
          <td><span class="badge <?= $badgeClass ?>"><?= $a['status'] ?></span></td>
          <td>
            <?php $fc = model('ActivityFileModel')->where('activity_id',$a['id'])->countAllResults(); ?>
            <?php if($fc): ?><span class="badge bg-light text-primary"><i class="fas fa-paperclip me-1"></i><?= $fc ?></span><?php else: ?><span class="text-muted">—</span><?php endif ?>
          </td>
          <td>
            <a href="/student/activities/view/<?= $a['id'] ?>" class="btn btn-sm btn-outline-primary me-1"><i class="fas fa-eye"></i></a>
            <?php if($a['status']==='Draft'): ?>
            <button class="btn btn-sm btn-outline-secondary me-1" onclick="editActivity(<?= htmlspecialchars(json_encode($a)) ?>)"><i class="fas fa-edit"></i></button>
            <button class="btn btn-sm btn-success" onclick="submitDraft(<?= $a['id'] ?>)"><i class="fas fa-paper-plane"></i></button>
            <?php endif ?>
          </td>
        </tr>
        <?php endforeach ?>
        </tbody>
      </table>
    </div>
    <?php endif ?>
  </div>
</div>

<!-- Activity Modal -->
<div class="modal fade" id="activityModal" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title"><i class="fas fa-book-open me-2"></i>Activity Entry</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <form id="activityForm"><?= csrf_field() ?><input type="hidden" name="id" id="actId">
    <div class="modal-body">
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label fw-semibold">Activity Date <span class="text-danger">*</span></label>
          <input type="date" class="form-control" name="activity_date" id="actDate" required
            max="<?= date('Y-m-d') ?>"
            min="<?= $exercise['start_date'] ?? date('Y-m-d') ?>">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label fw-semibold">Work Category</label>
          <select class="form-select select2" name="work_category_id" id="actCat">
            <option value="">Select Category</option>
            <?php foreach($categories as $c): ?><option value="<?= $c['id'] ?>"><?= esc($c['name']) ?></option><?php endforeach ?>
          </select>
        </div>
        <div class="col-12 mb-3">
          <label class="form-label fw-semibold">Activity Title <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="title" id="actTitle" required placeholder="e.g. Network configuration and switch setup">
        </div>
        <div class="col-12 mb-3">
          <label class="form-label fw-semibold">Activity Description <span class="text-danger">*</span></label>
          <textarea class="form-control" name="description" id="actDesc" rows="4" required placeholder="Describe what you did in detail..."></textarea>
        </div>
        <div class="col-12 mb-3">
          <label class="form-label fw-semibold">Learning Outcome</label>
          <textarea class="form-control" name="learning_outcome" id="actOutcome" rows="2" placeholder="What did you learn from this activity?"></textarea>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      <button type="submit" name="action_type" value="draft" class="btn btn-outline-primary" onclick="$('#actAction').val('draft')"><i class="fas fa-save me-1"></i>Save Draft</button>
      <button type="button" class="btn btn-success" onclick="submitActivity()"><i class="fas fa-paper-plane me-1"></i>Submit Activity</button>
    </div>
    <input type="hidden" name="action" id="actAction" value="draft">
  </form>
</div></div></div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function openActivityModal() { resetActivityForm(); new bootstrap.Modal('#activityModal').show(); }
function resetActivityForm() {
  $('#actId,#actTitle,#actDesc,#actOutcome').val('');
  $('#actDate').val('<?= date("Y-m-d") ?>');
  $('#actCat').val('').trigger('change');
  $('#actAction').val('draft');
}
function editActivity(a) {
  $('#actId').val(a.id); $('#actDate').val(a.activity_date); $('#actTitle').val(a.title);
  $('#actCat').val(a.work_category_id||'').trigger('change');
  $('#actDesc').val(a.description); $('#actOutcome').val(a.learning_outcome||'');
  new bootstrap.Modal('#activityModal').show();
}
function submitActivity() { $('#actAction').val('submit'); $('#activityForm').submit(); }
function submitDraft(id) {
  confirmAction('Submit this draft activity? It cannot be edited after submission.',
    '/student/activities/submit/'+id, {}, () => location.reload());
}
$('#activityForm').on('submit', function(e) {
  e.preventDefault();
  var d = {}; $(this).serializeArray().forEach(f => d[f.name] = f.value);
  ajaxPost('/student/activities/save', d, function(r) {
    bootstrap.Modal.getInstance('#activityModal').hide();
    location.reload();
  });
});
</script>
<?= $this->endSection() ?>