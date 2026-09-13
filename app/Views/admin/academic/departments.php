<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span><i class="fas fa-building me-2"></i>Departments</span>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#deptModal" onclick="resetForm()"><i class="fas fa-plus me-1"></i>Add Department</button>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0" data-table>
      <thead><tr><th>#</th><th>Name</th><th>Code</th><th>Faculty</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach($departments as $i=>$d): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td class="fw-semibold"><?= esc($d['name']) ?></td>
        <td><span class="badge bg-light text-dark"><?= esc($d['code']) ?></span></td>
        <td><span class="badge bg-success text-white"><?= esc($d['faculty_code']) ?></span></td>
        <td><span class="badge <?= $d['status']?'badge-active':'badge-inactive' ?>"><?= $d['status']?'Active':'Inactive' ?></span></td>
        <td>
          <button class="btn btn-sm btn-outline-primary me-1" onclick="editDept(<?= htmlspecialchars(json_encode($d)) ?>)"><i class="fas fa-edit"></i></button>
          <button class="btn btn-sm <?= $d['status']?'btn-outline-warning':'btn-outline-success' ?>" onclick="toggleDept(<?= $d['id'] ?>,<?= $d['status'] ?>)"><i class="fas fa-<?= $d['status']?'ban':'check' ?>"></i></button>
        </td>
      </tr>
      <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>
<div class="modal fade" id="deptModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title"><i class="fas fa-building me-2"></i>Department Details</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <form id="deptForm">
    <?= csrf_field() ?>
    <input type="hidden" name="id" id="deptId">
    <div class="modal-body">
      <div class="mb-3"><label class="form-label fw-semibold">Faculty <span class="text-danger">*</span></label>
        <select class="form-select select2" name="faculty_id" id="deptFaculty" required>
          <option value="">Select Faculty</option>
          <?php foreach($faculties as $f): ?><option value="<?= $f['id'] ?>"><?= esc($f['name']) ?></option><?php endforeach ?>
        </select>
      </div>
      <div class="mb-3"><label class="form-label fw-semibold">Department Name <span class="text-danger">*</span></label><input type="text" class="form-control" name="name" id="deptName" required></div>
      <div class="mb-3"><label class="form-label fw-semibold">Code</label><input type="text" class="form-control" name="code" id="deptCode"></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Save</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function resetForm(){$('#deptId,#deptName,#deptCode').val('');$('#deptFaculty').val('').trigger('change');}
function editDept(d){$('#deptId').val(d.id);$('#deptFaculty').val(d.faculty_id).trigger('change');$('#deptName').val(d.name);$('#deptCode').val(d.code);new bootstrap.Modal('#deptModal').show();}
function toggleDept(id,s){confirmAction(s?'Deactivate?':'Activate?','/admin/academic/departments/toggle/'+id,{},()=>location.reload());}
$('#deptForm').on('submit',function(e){e.preventDefault();var d={};$(this).serializeArray().forEach(f=>d[f.name]=f.value);ajaxPost('/admin/academic/departments/save',d,()=>{bootstrap.Modal.getInstance('#deptModal').hide();location.reload();});});
</script>
<?= $this->endSection() ?>