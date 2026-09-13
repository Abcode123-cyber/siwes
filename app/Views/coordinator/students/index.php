<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/coordinator_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <span><i class="fas fa-user-graduate me-2"></i>Department Students <?php if($department): ?><span class="badge bg-primary ms-2"><?= esc($department['name']) ?></span><?php endif ?></span>
    <div class="d-flex gap-2">
      <button class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#importModal"><i class="fas fa-file-csv me-1"></i>Import CSV</button>
      <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#studentModal" onclick="resetForm()"><i class="fas fa-plus me-1"></i>Add Student</button>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0" data-table>
      <thead><tr><th>#</th><th>Matric No</th><th>Full Name</th><th>Programme</th><th>Level</th><th>Session</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach($students as $i=>$s): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td class="fw-bold text-primary"><?= esc($s['matric_no']) ?></td>
        <td><?= esc($s['surname'].' '.$s['first_name']) ?></td>
        <td><?= esc($s['programme_name']??'--') ?></td>
        <td><?= esc($s['level_name']??'--') ?></td>
        <td><?= esc($s['session_name']??'--') ?></td>
        <td><span class="badge <?= $s['status']?'badge-active':'badge-inactive' ?>"><?= $s['status']?'Active':'Inactive' ?></span></td>
        <td><a href="/coordinator/students/view/<?= $s['id'] ?>" class="btn btn-sm btn-outline-info"><i class="fas fa-eye"></i></a></td>
      </tr>
      <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="studentModal" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title">Add Student</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <form id="studentForm"><?= csrf_field() ?><input type="hidden" name="id" id="studentId">
    <div class="modal-body">
      <div class="row">
        <div class="col-md-4 mb-3"><label class="form-label fw-semibold">Matric No *</label><input type="text" class="form-control" name="matric_no" id="sMatric" required></div>
        <div class="col-md-4 mb-3"><label class="form-label fw-semibold">Surname *</label><input type="text" class="form-control" name="surname" id="sSurname" required></div>
        <div class="col-md-4 mb-3"><label class="form-label fw-semibold">First Name *</label><input type="text" class="form-control" name="first_name" id="sFirstName" required></div>
        <div class="col-md-4 mb-3"><label class="form-label fw-semibold">Programme *</label><select class="form-select select2" name="programme_id" id="sProg" required><option value="">Select</option><?php foreach($programmes as $p): ?><option value="<?= $p['id'] ?>"><?= esc($p['name']) ?></option><?php endforeach ?></select></div>
        <div class="col-md-4 mb-3"><label class="form-label fw-semibold">Level *</label><select class="form-select select2" name="level_id" id="sLevel" required><option value="">Select</option><?php foreach($levels as $l): ?><option value="<?= $l['id'] ?>"><?= esc($l['name']) ?></option><?php endforeach ?></select></div>
        <div class="col-md-4 mb-3"><label class="form-label fw-semibold">Study Mode *</label><select class="form-select select2" name="study_mode_id" id="sMode" required><option value="">Select</option><?php foreach($study_modes as $m): ?><option value="<?= $m['id'] ?>"><?= esc($m['name']) ?></option><?php endforeach ?></select></div>
        <div class="col-md-6 mb-3"><label class="form-label fw-semibold">Session *</label><select class="form-select select2" name="academic_session_id" id="sSession" required><option value="">Select</option><?php foreach($sessions as $se): ?><option value="<?= $se['id'] ?>"><?= esc($se['session_name']) ?></option><?php endforeach ?></select></div>
        <div class="col-md-3 mb-3"><label class="form-label fw-semibold">Email</label><input type="email" class="form-control" name="email" id="sEmail"></div>
        <div class="col-md-3 mb-3"><label class="form-label fw-semibold">Phone</label><input type="text" class="form-control" name="phone" id="sPhone"></div>
      </div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save</button></div>
  </form>
</div></div></div>

<div class="modal fade" id="importModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title">Import Students (CSV)</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <form id="importForm" enctype="multipart/form-data"><?= csrf_field() ?>
    <div class="modal-body">
      <div class="alert alert-info py-2" style="font-size:.82rem"><i class="fas fa-info-circle me-1"></i>Required columns: <strong>matric_no, surname, first_name</strong> (optional: email, phone, level_id, programme_id, study_mode_id)</div>
      <div class="mb-3"><label class="form-label fw-semibold">Session *</label><select class="form-select" name="session_id" required><option value="">Select</option><?php foreach($sessions as $se): ?><option value="<?= $se['id'] ?>"><?= esc($se['session_name']) ?></option><?php endforeach ?></select></div>
      <div class="mb-3"><label class="form-label fw-semibold">CSV File *</label><input type="file" class="form-control" name="import_file" accept=".csv" required></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-success"><i class="fas fa-upload me-1"></i>Import</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function resetForm(){$('#studentId,#sMatric,#sSurname,#sFirstName,#sEmail,#sPhone').val('');$('#sProg,#sLevel,#sMode,#sSession').val('').trigger('change');}
$('#studentForm').on('submit',function(e){e.preventDefault();var d={};$(this).serializeArray().forEach(f=>d[f.name]=f.value);ajaxPost('/coordinator/students/save',d,()=>{bootstrap.Modal.getInstance('#studentModal').hide();location.reload();});});
$('#importForm').on('submit',function(e){
  e.preventDefault();var fd=new FormData(this);fd.append('<?= csrf_token() ?>',CSRF);showLoader();
  $.ajax({url:'/coordinator/students/import',type:'POST',data:fd,processData:false,contentType:false,success:function(r){if(r.csrf_hash)CSRF=r.csrf_hash;hideLoader();let msg=r.message;if(r.data&&r.data.errors&&r.data.errors.length)msg+='\n\nErrors:\n'+r.data.errors.slice(0,5).join('\n');Swal.fire({icon:r.status?'success':'error',title:r.status?'Done':'Failed',text:msg});if(r.status){bootstrap.Modal.getInstance('#importModal').hide();setTimeout(()=>location.reload(),2500);}}},'json').fail(function(){hideLoader();Swal.fire({icon:'error',title:'Error',text:'Upload failed.'});});
});
</script>
<?= $this->endSection() ?>