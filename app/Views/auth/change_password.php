<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?>
<?php /* sidebar rendered by role */ ?>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="row justify-content-center">
<div class="col-md-6">
<div class="card">
  <div class="card-header"><i class="fas fa-key me-2"></i>Change Password</div>
  <div class="card-body p-4">
    <form id="changePwdForm">
      <?= csrf_field() ?>
      <div class="mb-3"><label class="form-label fw-semibold">Current Password</label><input type="password" class="form-control" name="current_password" required></div>
      <div class="mb-3"><label class="form-label fw-semibold">New Password</label><input type="password" class="form-control" name="new_password" required><div class="form-text">Min 8 chars, uppercase, lowercase, number.</div></div>
      <div class="mb-4"><label class="form-label fw-semibold">Confirm New Password</label><input type="password" class="form-control" name="confirm_password" required></div>
      <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Change Password</button>
    </form>
  </div>
</div>
</div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$('#changePwdForm').on('submit',function(e){
  e.preventDefault();
  var data={}; $(this).serializeArray().forEach(f=>data[f.name]=f.value);
  if(data.new_password!==data.confirm_password){Swal.fire({icon:'error',title:'Error',text:'Passwords do not match.'});return;}
  ajaxPost('/auth/change-password',data,function(){setTimeout(()=>location.href='/auth/login',2500)});
});
</script>
<?= $this->endSection() ?>