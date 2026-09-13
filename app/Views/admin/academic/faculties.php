<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span><i class="fas fa-university me-2"></i>Faculties / Institutes</span>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#facultyModal" onclick="resetForm()"><i class="fas fa-plus me-1"></i>Add Faculty</button>
  </div>
  <div class="table-responsive p-4">
    <table class="table table-hover mb-0" data-table>
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Code</th>
          <th>Status</th>
          <th>Action</th>
        </tr></thead>
      <tbody>
      <?php foreach($faculties as $i=>$f): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td class="fw-semibold"><?= esc($f['name']) ?></td>
        <td><span class="badge bg-light text-dark"><?= esc($f['code']) ?></span></td>
        <td><span class="badge <?= $f['status']?'badge-active':'badge-inactive' ?>"><?= $f['status']?'Active':'Inactive' ?></span></td>
        <td>
          <button class="btn btn-sm btn-outline-primary me-1" onclick="editFaculty(<?= htmlspecialchars(json_encode($f)) ?>)"><i class="fas fa-edit"></i></button>
          <button class="btn btn-sm <?= $f['status']?'btn-outline-warning':'btn-outline-success' ?>" onclick="toggleFaculty(<?= $f['id'] ?>,<?= $f['status'] ?>)"><i class="fas fa-<?= $f['status']?'ban':'check' ?>"></i></button>
        </td>
      </tr>
      <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>
<div class="modal fade" id="facultyModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title"><i class="fas fa-university me-2"></i>Faculty Details</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <form id="facultyForm">
    <?= csrf_field() ?>
    <input type="hidden" name="id" id="facultyId">
    <div class="modal-body">
      <div class="mb-3"><label class="form-label fw-semibold">Faculty Name <span class="text-danger">*</span></label><input type="text" class="form-control" name="name" id="facultyName" required placeholder="e.g. Institute of Technology"></div>
      <div class="mb-3"><label class="form-label fw-semibold">Code</label><input type="text" class="form-control" name="code" id="facultyCode" placeholder="e.g. IT"></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Save Faculty</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function resetForm(){$('#facultyId').val('');$('#facultyName').val('');$('#facultyCode').val('');}
function editFaculty(f){$('#facultyId').val(f.id);$('#facultyName').val(f.name);$('#facultyCode').val(f.code);new bootstrap.Modal('#facultyModal').show();}
function toggleFaculty(id,s){confirmAction(s?'Deactivate this faculty?':'Activate this faculty?','/admin/academic/faculties/toggle/'+id,{},()=>location.reload());}
$('#facultyForm').on('submit',function(e){e.preventDefault();var d={};$(this).serializeArray().forEach(f=>d[f.name]=f.value);ajaxPost('/admin/academic/faculties/save',d,()=>{bootstrap.Modal.getInstance('#facultyModal').hide();location.reload();});});
</script>
<?= $this->endSection() ?>