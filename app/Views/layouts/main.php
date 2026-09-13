<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= esc($title ?? 'SIWES') ?> | SIWES Monitoring System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
<style>
:root{--primary:#1a3c6b;--accent:#f59e0b;--sidebar-bg:#0f2444;--sidebar-text:#c8d9f0;--sidebar-width:260px}
body{font-family:'Segoe UI',system-ui,sans-serif;background:#f0f4f8;color:#1e293b}
#sidebar{
  width:var(--sidebar-width);
  min-height:100vh;
  background:var(--sidebar-bg);
  position:fixed;top:0;left:0;z-index:1000;
  transition:.3s; overflow-y: auto;
  height: 100vh;
}
#sidebar .brand{padding:20px;border-bottom:1px solid rgba(255,255,255,.1)}
#sidebar .brand h5{color:#fff;font-weight:700;font-size:1rem;margin:0}
#sidebar .brand small{color:var(--sidebar-text);font-size:.72rem}
#sidebar .nav-link{color:var(--sidebar-text);padding:9px 20px;font-size:.84rem;display:flex;align-items:center;gap:10px;transition:.2s}
#sidebar .nav-link:hover,#sidebar .nav-link.active{background:rgba(255,255,255,.1);color:#fff}
#sidebar .nav-link i{width:18px;text-align:center}
#sidebar .nav-heading{color:rgba(255,255,255,.35);font-size:.68rem;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;padding:14px 20px 4px}
.collapse-toggle::after{content:'\f107';font-family:'Font Awesome 6 Free';font-weight:900;margin-left:auto;transition:.3s}
.collapse-toggle[aria-expanded="true"]::after{transform:rotate(-180deg)}
#content{margin-left:var(--sidebar-width);min-height:100vh;transition:.3s}
.topbar{background:#fff;padding:10px 24px;border-bottom:1px solid #e2e8f0;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;box-shadow:0 1px 3px rgba(0,0,0,.06)}
.avatar{width:34px;height:34px;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-size:.82rem;font-weight:600;flex-shrink:0}
.main-content{padding:22px}
.stat-card{background:#fff;border-radius:12px;padding:18px 22px;border:1px solid #e2e8f0;transition:.2s}
.stat-card:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(0,0,0,.08)}
.stat-icon{width:46px;height:46px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.15rem}
.stat-number{font-size:1.65rem;font-weight:700;color:var(--primary);line-height:1.1}
.stat-label{font-size:.78rem;color:#64748b;margin:0}
.card{border:1px solid #e2e8f0;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,.04)}
.card-header{background:#fff;border-bottom:1px solid #e2e8f0;padding:14px 20px;font-weight:600;color:var(--primary);border-radius:12px 12px 0 0}
.btn-primary{background:var(--primary);border-color:var(--primary)}
.btn-primary:hover{background:#14305a;border-color:#14305a}
.table th{font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#475569;background:#f8fafc;border-color:#e2e8f0}
.table td{font-size:.875rem;vertical-align:middle}
.modal-header{background:var(--primary);color:#fff;border-radius:12px 12px 0 0}
.modal-header .btn-close{filter:brightness(0) invert(1)}
.badge-pending{background:#fef3c7;color:#92400e}
.badge-approved{background:#d1fae5;color:#065f46}
.badge-rejected{background:#fee2e2;color:#991b1b}
.badge-completed{background:#dbeafe;color:#1e40af}
.badge-active{background:#d1fae5;color:#065f46}
.badge-inactive{background:#f1f5f9;color:#64748b}
.noti-dot{position:absolute;top:-3px;right:-3px;width:9px;height:9px;background:#ef4444;border-radius:50%;border:2px solid #fff}
@media(max-width:768px){#sidebar{left:calc(-1 * var(--sidebar-width))} #sidebar.show{left:0} #content{margin-left:0}}
#globalLoader{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:9999;align-items:center;justify-content:center}
#globalLoader.active{display:flex}
</style>
</head>
<body>
<?= $this->renderSection('sidebar') ?>
<div id="content">
  <div class="topbar">
    <div class="d-flex align-items-center gap-3">
      <button class="btn btn-sm d-md-none border-0" id="sidebarToggle"><i class="fas fa-bars"></i></button>
      <span style="font-weight:600;color:var(--primary);font-size:.95rem"><?= esc($title??'') ?></span>
    </div>
    <div class="d-flex align-items-center gap-3">
      <div class="position-relative">
        <a href="#" class="text-secondary" data-bs-toggle="dropdown">
          <i class="fas fa-bell fa-lg"></i>
          <?php if(($unread_notifications??0)>0): ?><span class="noti-dot"></span><?php endif ?>
        </a>
        <div class="dropdown-menu dropdown-menu-end p-0" style="width:310px;max-height:360px;overflow-y:auto">
          <div class="p-3 border-bottom fw-bold" style="font-size:.85rem">Notifications</div>
          <?php foreach(($notifications??[]) as $n): ?>
          <a class="dropdown-item py-2 px-3 <?= !$n['is_read']?'bg-light':'' ?>" href="#">
            <div style="font-size:.83rem;font-weight:600"><?= esc($n['title']) ?></div>
            <div class="text-muted" style="font-size:.76rem"><?= esc(mb_strimwidth($n['message'],0,80,'...')) ?></div>
            <div class="text-muted" style="font-size:.7rem"><?= formatDate($n['created_at']??'','d M Y H:i') ?></div>
          </a>
          <?php endforeach ?>
          <?php if(empty($notifications??[])): ?><div class="dropdown-item text-muted py-3 text-center">No notifications</div><?php endif ?>
        </div>
      </div>
      <div class="dropdown">
        <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-dark" data-bs-toggle="dropdown">
          <div class="avatar"><?= strtoupper(substr(currentUser()['full_name']??'U',0,1)) ?></div>
          <div class="d-none d-md-block">
            <div style="font-size:.83rem;font-weight:600"><?= esc(currentUser()['full_name']??'') ?></div>
            <div style="font-size:.71rem;color:#64748b;text-transform:capitalize"><?= currentUser()['user_type']??'' ?></div>
          </div>
          <i class="fas fa-chevron-down fa-xs text-muted"></i>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="/auth/change-password"><i class="fas fa-key me-2 text-muted"></i>Change Password</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="/auth/logout"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
        </ul>
      </div>
    </div>
  </div>
  <div class="main-content">
    <?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif ?>
    <?php if(session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show"><i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif ?>
    <?= $this->renderSection('content') ?>
  </div>
</div>
<div id="globalLoader"><div class="text-center text-white"><div class="spinner-border mb-2"></div><div style="font-size:.9rem">Processing...</div></div></div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const CSRF_NAME='<?= csrf_token() ?>';
let CSRF='<?= csrf_hash() ?>';
function showLoader(){$('#globalLoader').addClass('active')}
function hideLoader(){$('#globalLoader').removeClass('active')}
function ajaxPost(url,data,cb,errCb){
  data[CSRF_NAME]=CSRF;showLoader();
  $.post(url,data,function(r){
    if(r.csrf_hash)CSRF=r.csrf_hash;
    hideLoader();
    if(r.status){Swal.fire({icon:'success',title:'Success',text:r.message,timer:2200,showConfirmButton:false});if(cb)cb(r);}
    else{Swal.fire({icon:'error',title:'Error',text:r.message});if(errCb)errCb(r);}
  },'json').fail(function(){hideLoader();Swal.fire({icon:'error',title:'Error',text:'An unexpected error occurred.'});});
}
function confirmAction(msg,url,data,cb){
  Swal.fire({title:'Are you sure?',text:msg,icon:'warning',showCancelButton:true,confirmButtonColor:'#1a3c6b',cancelButtonColor:'#dc3545',confirmButtonText:'Yes, proceed!'})
  .then(r=>{if(r.isConfirmed)ajaxPost(url,data||{},cb)});
}
function statusBadge(s){
  const m={'Pending':'badge-pending','Approved':'badge-approved','Rejected':'badge-rejected','Completed':'badge-completed','Active':'badge-active',1:'badge-active',0:'badge-inactive'};
  return '<span class="badge '+( m[s]||'bg-secondary' )+'">'+s+'</span>';
}
$(document).ready(function(){
  $('[data-table]').DataTable({pageLength:15,responsive:true,language:{search:'<i class="fas fa-search"></i> _INPUT_',searchPlaceholder:'Search...'}});
  $('.select2').select2({theme:'bootstrap-5'});
  $('#sidebarToggle').on('click',function(){$('#sidebar').toggleClass('show')});
});
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>