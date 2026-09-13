<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span><i class="fas fa-cogs me-2"></i>SIWES Exercises</span>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#exerciseModal" onclick="resetForm()"><i class="fas fa-plus me-1"></i>New Exercise</button>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0" data-table>
      <thead><tr><th>#</th><th>Exercise Name</th><th>Session</th><th>Start Date</th><th>End Date</th><th>Radius(m)</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach($exercises as $i=>$e): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td class="fw-semibold"><?= esc($e['exercise_name']) ?></td>
        <td><?= esc($e['session_name']??'--') ?></td>
        <td><?= formatDate($e['start_date']) ?></td>
        <td><?= formatDate($e['end_date']) ?></td>
        <td><?= $e['attendance_radius'] ?>m</td>
        <td><span class="badge <?= $e['status']?'badge-active':'badge-inactive' ?>"><?= $e['status']?'Active':'Inactive' ?></span></td>
        <td>
          <button class="btn btn-sm btn-outline-primary me-1" onclick="editExercise(<?= $e['id'] ?>)"><i class="fas fa-edit"></i></button>
          <button class="btn btn-sm <?= $e['status']?'btn-outline-warning':'btn-outline-success' ?>" onclick="toggleExercise(<?= $e['id'] ?>,<?= $e['status'] ?>)"><i class="fas fa-<?= $e['status']?'ban':'check' ?>"></i></button>
        </td>
      </tr>
      <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="exerciseModal" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title"><i class="fas fa-cogs me-2"></i>SIWES Exercise</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <form id="exerciseForm"><?= csrf_field() ?><input type="hidden" name="id" id="exId">
    <div class="modal-body">
      <div class="row">
        <div class="col-md-8 mb-3"><label class="form-label fw-semibold">Exercise Name *</label><input type="text" class="form-control" name="exercise_name" id="exName" required placeholder="e.g. SIWES 2025/2026"></div>
        <div class="col-md-4 mb-3"><label class="form-label fw-semibold">Academic Session *</label><select class="form-select select2" name="academic_session_id" id="exSession" required><option value="">Select Session</option><?php foreach($sessions as $s): ?><option value="<?= $s['id'] ?>"><?= esc($s['session_name']) ?></option><?php endforeach ?></select></div>
        <div class="col-md-4 mb-3"><label class="form-label fw-semibold">Start Date *</label><input type="date" class="form-control" name="start_date" id="exStart" required></div>
        <div class="col-md-4 mb-3"><label class="form-label fw-semibold">End Date *</label><input type="date" class="form-control" name="end_date" id="exEnd" required></div>
        <div class="col-md-4 mb-3"><label class="form-label fw-semibold">Attendance Radius (m)</label><input type="number" class="form-control" name="attendance_radius" id="exRadius" value="100" min="50" max="5000"></div>
        <div class="col-12 mb-3">
          <label class="form-label fw-semibold">Eligible Levels *</label>
          <div class="row">
          <?php foreach($levels as $l): ?>
          <div class="col-md-3">
            <div class="form-check">
              <input class="form-check-input level-check" type="checkbox" name="eligible_levels[]" value="<?= $l['id'] ?>" id="level_<?= $l['id'] ?>">
              <label class="form-check-label" for="level_<?= $l['id'] ?>"><?= esc($l['name']) ?></label>
            </div>
          </div>
          <?php endforeach ?>
          </div>
        </div>
      </div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Save Exercise</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function resetForm(){$('#exId,#exName,#exStart,#exEnd').val('');$('#exRadius').val(100);$('#exSession').val('').trigger('change');$('.level-check').prop('checked',false);}
function editExercise(id){
  $.get('/admin/siwes/exercises/get/'+id,function(r){
    if(!r.status)return;var e=r.data;
    $( '#exId').val(e.id);$('#exName').val(e.exercise_name);
    $('#exSession').val(e.academic_session_id).trigger('change');
    $('#exStart').val(e.start_date);$('#exEnd').val(e.end_date);$('#exRadius').val(e.attendance_radius);
    $('.level-check').prop('checked',false);
    (e.eligible_levels||[]).forEach(lid=>$('#level_'+lid).prop('checked',true));
    new bootstrap.Modal('#exerciseModal').show();
  },'json');
}
function toggleExercise(id,s){confirmAction(s?'Deactivate this exercise?':'Activate this exercise?','/admin/siwes/exercises/toggle/'+id,{},()=>location.reload());}
$('#exerciseForm').on('submit',function(e){
  e.preventDefault();
  var d={};$(this).serializeArray().forEach(f=>{if(d[f.name]===undefined)d[f.name]=f.value; else{if(!Array.isArray(d[f.name]))d[f.name]=[d[f.name]];d[f.name].push(f.value);}});
  ajaxPost('/admin/siwes/exercises/save',d,()=>{bootstrap.Modal.getInstance('#exerciseModal').hide();location.reload();});
});
</script>
<?= $this->endSection() ?>