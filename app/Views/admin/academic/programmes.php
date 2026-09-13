<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span><i class="fas fa-book me-2"></i>Programmes</span>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#progModal" onclick="resetForm()"><i class="fas fa-plus me-1"></i>Add Programme</button>
  </div>
  <div class="table-responsive p-4">
    <table class="table table-hover mb-0" data-table>
      <thead><tr><th>#</th><th>Name</th><th>Code</th><th>Department</th><th>Status</th><th>Action</th></tr></thead>
      <tbody><?php foreach($programmes as $i=>$p): ?><tr><td><?= $i+1 ?></td><td class="fw-semibold"><?= esc($p['name']) ?></td><td><?= esc($p['code']) ?></td><td><?= esc($p['department_name']) ?></td><td><span class="badge <?= $p['status']?'badge-active':'badge-inactive' ?>"><?= $p['status']?'Active':'Inactive' ?></span></td><td><button class="btn btn-sm btn-outline-primary me-1" onclick="editProg(<?= htmlspecialchars(json_encode($p)) ?>)"><i class="fas fa-edit"></i></button></td></tr><?php endforeach ?></tbody>
    </table>
  </div>
</div>
<div class="modal fade" id="progModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title">Programme Details</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <form id="progForm"><?= csrf_field() ?><input type="hidden" name="id" id="progId">
    <div class="modal-body">
      <div class="mb-3"><label class="form-label fw-semibold">Department *</label><select class="form-select select2" name="department_id" id="progDept" required><option value="">Select Department</option><?php foreach($departments as $d): ?><option value="<?= $d['id'] ?>"><?= esc($d['name']) ?></option><?php endforeach ?></select></div>
      <div class="mb-3"><label class="form-label fw-semibold">Programme Name *</label><input type="text" class="form-control" name="name" id="progName" required></div>
      <div class="mb-3"><label class="form-label fw-semibold">Code</label><input type="text" class="form-control" name="code" id="progCode"></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function resetForm(){$('#progId,#progName,#progCode').val('');$('#progDept').val('').trigger('change');}
function editProg(p){$('#progId').val(p.id);$('#progDept').val(p.department_id).trigger('change');$('#progName').val(p.name);$('#progCode').val(p.code);new bootstrap.Modal('#progModal').show();}
$('#progForm').on('submit',function(e){e.preventDefault();var d={};$(this).serializeArray().forEach(f=>d[f.name]=f.value);ajaxPost('/admin/academic/programmes/save',d,()=>{bootstrap.Modal.getInstance('#progModal').hide();location.reload();});});
</script>
<?= $this->endSection() ?>