<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span><i class="fas fa-user-tie me-2"></i>Coordinators</span>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#coordModal" onclick="resetForm()"><i class="fas fa-plus me-1"></i>Add Coordinator</button>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0" data-table>
      <thead>
        <tr>
          <th>#</th>
          <th>Full Name</th>
          <th>Department</th>
          <th>Level</th>
          <th>Study Mode</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach($coordinators as $i=>$c): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td class="fw-semibold"><?= esc($c['full_name']) ?></td>
        <td><?= esc($c['department_name']??'--') ?></td>
        <td><?= esc($c['level_name']??'All') ?></td>
        <td><?= esc($c['study_mode_name']??'All') ?></td>
        <td><?= esc($c['email']) ?></td>
        <td><?= esc($c['phone']??'--') ?></td>
        <td><span class="badge <?= $c['status']?'badge-active':'badge-inactive' ?>"><?= $c['status']?'Active':'Inactive' ?></span></td>
        <td>
          <button class="btn btn-sm btn-outline-primary me-1" onclick="editCoord(<?= htmlspecialchars(json_encode($c)) ?>)"><i class="fas fa-edit"></i></button>
          <button class="btn btn-sm <?= $c['status']?'btn-outline-warning':'btn-outline-success' ?>" onclick="toggleCoord(<?= $c['id'] ?>,<?= $c['status'] ?>)"><i class="fas fa-<?= $c['status']?'ban':'check' ?>"></i></button>
        </td>
      </tr>
      <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>
<div class="modal fade" id="coordModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title"><i class="fas fa-user-tie me-2"></i>Coordinator Details</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <form id="coordForm"><?= csrf_field() ?><input type="hidden" name="id" id="coordId">
    <div class="modal-body">
      <div class="mb-3"><label class="form-label fw-semibold">Department *</label>
        <select class="form-select select2" name="department_id" id="coordDept" required>
          <option value="">Select Department</option>
          <?php foreach($departments as $d): ?><option value="<?= $d['id'] ?>"><?= esc($d['name']) ?></option><?php endforeach ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Level</label>
        <select class="form-select select2" name="level_id" id="coordLevel">
          <option value="">All Levels</option>
          <?php foreach($levels as $l): ?>
          <option value="<?= $l['id'] ?>"><?= esc($l['name']) ?></option>
          <?php endforeach ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Study Mode</label>
        <select class="form-select select2" name="study_mode_id" id="coordMode">
          <option value="">All Modes</option>
          <?php foreach($study_modes as $m): ?>
          <option value="<?= $m['id'] ?>"><?= esc($m['name']) ?></option>
          <?php endforeach ?>
        </select>
      </div>
      <div class="mb-3"><label class="form-label fw-semibold">Full Name *</label><input type="text" class="form-control" name="full_name" id="coordName" required></div>
      <div class="mb-3"><label class="form-label fw-semibold">Email *</label><input type="email" class="form-control" name="email" id="coordEmail" required></div>
      <div class="mb-3"><label class="form-label fw-semibold">Phone</label><input type="text" class="form-control" name="phone" id="coordPhone"></div>
      <div class="alert alert-info py-2" style="font-size:.82rem" id="coordPwdHint"><i class="fas fa-info-circle me-1"></i>Default password: <strong>Coord@1234</strong></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Save</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function resetForm() {
    $('#coordId,#coordName,#coordEmail,#coordPhone').val('');
    $('#coordDept,#coordLevel,#coordMode').val('').trigger('change');
    $('#coordPwdHint').show();
}
function editCoord(c) {
    $('#coordId').val(c.id);
    $('#coordDept').val(c.department_id).trigger('change');
    $('#coordLevel').val(c.level_id||'').trigger('change');
    $('#coordMode').val(c.study_mode_id||'').trigger('change');
    $('#coordName').val(c.full_name);
    $('#coordEmail').val(c.email);
    $('#coordPhone').val(c.phone||'');
    $('#coordPwdHint').hide();
    new bootstrap.Modal('#coordModal').show();
}
function toggleCoord(id,s){confirmAction(s?'Deactivate?':'Activate?','/admin/users/coordinators/toggle/'+id,{},()=>location.reload());}
$('#coordForm').on('submit',function(e){e.preventDefault();var d={};$(this).serializeArray().forEach(f=>d[f.name]=f.value);ajaxPost('/admin/users/coordinators/save',d,()=>{bootstrap.Modal.getInstance('#coordModal').hide();location.reload();});});
</script>
<?= $this->endSection() ?>