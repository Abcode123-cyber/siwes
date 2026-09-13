<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span><i class="fas fa-clock me-2"></i>Study Modes</span>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modeModal" onclick="resetForm()"><i class="fas fa-plus me-1"></i>Add Mode</button>
  </div>
  <div class="table-responsive p-4">
    <table class="table table-hover mb-0" data-table>
      <thead><tr><th>#</th><th>Name</th><th>Code</th><th>Status</th><th>Action</th></tr></thead>
      <tbody><?php foreach($modes as $i=>$m): ?><tr><td><?= $i+1 ?></td><td class="fw-semibold"><?= esc($m['name']) ?></td><td><?= esc($m['code']) ?></td><td><span class="badge <?= $m['status']?'badge-active':'badge-inactive' ?>"><?= $m['status']?'Active':'Inactive' ?></span></td><td><button class="btn btn-sm btn-outline-primary me-1" onclick="editMode(<?= htmlspecialchars(json_encode($m)) ?>)"><i class="fas fa-edit"></i></button><button class="btn btn-sm <?= $m['status']?'btn-outline-warning':'btn-outline-success' ?>" onclick="toggle(<?= $m['id'] ?>,<?= $m['status'] ?>)"><i class="fas fa-<?= $m['status']?'ban':'check' ?>"></i></button></td></tr><?php endforeach ?></tbody>
    </table>
  </div>
</div>
<div class="modal fade" id="modeModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title">Study Mode</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <form id="modeForm"><?= csrf_field() ?><input type="hidden" name="id" id="modeId">
    <div class="modal-body">
      <div class="mb-3"><label class="form-label fw-semibold">Mode Name *</label><input type="text" class="form-control" name="name" id="modeName" required placeholder="e.g. Full Time"></div>
      <div class="mb-3"><label class="form-label fw-semibold">Code</label><input type="text" class="form-control" name="code" id="modeCode" placeholder="e.g. FT"></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function resetForm(){$('#modeId,#modeName,#modeCode').val('');}
function editMode(m){$('#modeId').val(m.id);$('#modeName').val(m.name);$('#modeCode').val(m.code);new bootstrap.Modal('#modeModal').show();}
function toggle(id,s){confirmAction(s?'Deactivate?':'Activate?','/admin/academic/study-modes/toggle/'+id,{},()=>location.reload());}
$('#modeForm').on('submit',function(e){e.preventDefault();var d={};$(this).serializeArray().forEach(f=>d[f.name]=f.value);ajaxPost('/admin/academic/study-modes/save',d,()=>{bootstrap.Modal.getInstance('#modeModal').hide();location.reload();});});
</script>
<?= $this->endSection() ?>