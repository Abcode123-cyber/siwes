<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span><i class="fas fa-user-shield me-2"></i>Administrators</span>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#adminModal" onclick="resetForm()"><i class="fas fa-plus me-1"></i>Add Administrator</button>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0" data-table>
      <thead><tr><th>#</th><th>Full Name</th><th>Email</th><th>Phone</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach($admins as $i=>$a): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td class="fw-semibold"><?= esc($a['full_name']) ?></td>
        <td><?= esc($a['email']) ?></td>
        <td><?= esc($a['phone']??'--') ?></td>
        <td><span class="badge <?= $a['status']?'badge-active':'badge-inactive' ?>"><?= $a['status']?'Active':'Inactive' ?></span></td>
        <td>
          <button class="btn btn-sm btn-outline-primary me-1" onclick="editAdmin(<?= htmlspecialchars(json_encode($a)) ?>)"><i class="fas fa-edit"></i></button>
          <button class="btn btn-sm <?= $a['status']?'btn-outline-warning':'btn-outline-success' ?>" onclick="toggleAdmin(<?= $a['id'] ?>,<?= $a['status'] ?>)"><i class="fas fa-<?= $a['status']?'ban':'check' ?>"></i></button>
        </td>
      </tr>
      <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>
<div class="modal fade" id="adminModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title"><i class="fas fa-user-shield me-2"></i>Administrator Details</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <form id="adminForm"><?= csrf_field() ?><input type="hidden" name="id" id="adminId">
    <div class="modal-body">
      <div class="mb-3"><label class="form-label fw-semibold">Full Name *</label><input type="text" class="form-control" name="full_name" id="adminName" required></div>
      <div class="mb-3"><label class="form-label fw-semibold">Email *</label><input type="email" class="form-control" name="email" id="adminEmail" required></div>
      <div class="mb-3"><label class="form-label fw-semibold">Phone</label><input type="text" class="form-control" name="phone" id="adminPhone"></div>
      <div class="alert alert-info py-2" style="font-size:.82rem" id="pwdHint"><i class="fas fa-info-circle me-1"></i>Default password for new administrator: <strong>Admin@1234</strong></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Save</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function resetForm(){$('#adminId,#adminName,#adminEmail,#adminPhone').val('');$('#pwdHint').show();}
function editAdmin(a){$('#adminId').val(a.id);$('#adminName').val(a.full_name);$('#adminEmail').val(a.email);$('#adminPhone').val(a.phone||'');$('#pwdHint').hide();new bootstrap.Modal('#adminModal').show();}
function toggleAdmin(id,s){confirmAction(s?'Deactivate this administrator?':'Activate this administrator?','/admin/users/administrators/toggle/'+id,{},()=>location.reload());}
$('#adminForm').on('submit',function(e){e.preventDefault();var d={};$(this).serializeArray().forEach(f=>d[f.name]=f.value);ajaxPost('/admin/users/administrators/save',d,()=>{bootstrap.Modal.getInstance('#adminModal').hide();location.reload();});});
</script>
<?= $this->endSection() ?>