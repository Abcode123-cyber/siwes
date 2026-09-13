<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span><i class="fas fa-layer-group me-2"></i>Academic Levels</span>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#levelModal" onclick="resetForm()"><i class="fas fa-plus me-1"></i>Add Level</button>
  </div>
  <div class="table-responsive p-4">
    <table class="table table-hover mb-0" data-table>
      <thead><tr><th>#</th><th>Name</th><th>Order</th><th>Status</th><th>Action</th></tr></thead>
      <tbody><?php foreach($levels as $i=>$l): ?><tr><td><?= $i+1 ?></td><td class="fw-semibold"><?= esc($l['name']) ?></td><td><?= $l['level_order'] ?></td><td><span class="badge <?= $l['status']?'badge-active':'badge-inactive' ?>"><?= $l['status']?'Active':'Inactive' ?></span></td><td><button class="btn btn-sm btn-outline-primary me-1" onclick="editLevel(<?= htmlspecialchars(json_encode($l)) ?>)"><i class="fas fa-edit"></i></button><button class="btn btn-sm <?= $l['status']?'btn-outline-warning':'btn-outline-success' ?>" onclick="toggle(<?= $l['id'] ?>,<?= $l['status'] ?>)"><i class="fas fa-<?= $l['status']?'ban':'check' ?>"></i></button></td></tr><?php endforeach ?></tbody>
    </table>
  </div>
</div>
<div class="modal fade" id="levelModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title">Level Details</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <form id="levelForm"><?= csrf_field() ?><input type="hidden" name="id" id="levelId">
    <div class="modal-body">
      <div class="mb-3"><label class="form-label fw-semibold">Level Name *</label><input type="text" class="form-control" name="name" id="levelName" required placeholder="e.g. ND I"></div>
      <div class="mb-3"><label class="form-label fw-semibold">Display Order</label><input type="number" class="form-control" name="level_order" id="levelOrder" min="1"></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function resetForm(){$('#levelId,#levelName,#levelOrder').val('');}
function editLevel(l){$('#levelId').val(l.id);$('#levelName').val(l.name);$('#levelOrder').val(l.level_order);new bootstrap.Modal('#levelModal').show();}
function toggle(id,s){confirmAction(s?'Deactivate?':'Activate?','/admin/academic/levels/toggle/'+id,{},()=>location.reload());}
$('#levelForm').on('submit',function(e){e.preventDefault();var d={};$(this).serializeArray().forEach(f=>d[f.name]=f.value);ajaxPost('/admin/academic/levels/save',d,()=>{bootstrap.Modal.getInstance('#levelModal').hide();location.reload();});});
</script>
<?= $this->endSection() ?>