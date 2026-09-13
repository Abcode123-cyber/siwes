<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span><i class="fas fa-calendar me-2"></i>Academic Sessions</span>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#sessionModal" onclick="resetForm()"><i class="fas fa-plus me-1"></i>Add Session</button>
  </div>
  <div class="table-responsive p-4">
    <table class="table table-hover mb-0" data-table>
      <thead><tr><th>#</th><th>Session</th><th>Current</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach($sessions as $i=>$s): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td class="fw-bold fs-6"><?= esc($s['session_name']) ?></td>
        <td><?php if($s['is_current']): ?><span class="badge badge-approved"><i class="fas fa-star me-1"></i>Current</span><?php else: ?><button class="btn btn-xs btn-outline-primary" onclick="setCurrentSession(<?= $s['id'] ?>)">Set Current</button><?php endif ?></td>
        <td><span class="badge <?= $s['status']?'badge-active':'badge-inactive' ?>"><?= $s['status']?'Active':'Inactive' ?></span></td>
        <td><button class="btn btn-sm btn-outline-primary" onclick="editSession(<?= htmlspecialchars(json_encode($s)) ?>)"><i class="fas fa-edit"></i></button></td>
      </tr>
      <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>
<div class="modal fade" id="sessionModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title">Academic Session</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <form id="sessionForm">
    <?= csrf_field() ?>
    <input type="hidden" name="id" id="sessionId">
    <div class="modal-body">
      <div class="mb-3"><label class="form-label fw-semibold">Session Name <span class="text-danger">*</span></label><input type="text" class="form-control" name="session_name" id="sessionName" required placeholder="e.g. 2025/2026"></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function resetForm(){$('#sessionId,#sessionName').val('');}
function editSession(s){$('#sessionId').val(s.id);$('#sessionName').val(s.session_name);new bootstrap.Modal('#sessionModal').show();}
function setCurrentSession(id){confirmAction('Set this as the current session?','/admin/academic/sessions/set-current/'+id,{},()=>location.reload());}
$('#sessionForm').on('submit',function(e){e.preventDefault();var d={};$(this).serializeArray().forEach(f=>d[f.name]=f.value);ajaxPost('/admin/academic/sessions/save',d,()=>{bootstrap.Modal.getInstance('#sessionModal').hide();location.reload();});});
</script>
<?= $this->endSection() ?>