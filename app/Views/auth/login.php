<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login | SIWES Monitoring System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
body{min-height:100vh;background:linear-gradient(135deg,#0f2444 0%,#1a3c6b 50%,#1e5096 100%);display:flex;align-items:center;justify-content:center;font-family:'Segoe UI',system-ui,sans-serif}
.login-card{background:#fff;border-radius:20px;padding:40px;width:100%;max-width:420px;box-shadow:0 20px 60px rgba(0,0,0,.3)}
.login-logo{text-align:center;margin-bottom:28px}
.login-logo .logo-circle{width:72px;height:72px;background:linear-gradient(135deg,#1a3c6b,#1e5096);border-radius:50%;display:inline-flex;align-items:center;justify-content:center;margin-bottom:14px}
.login-logo h4{color:#1a3c6b;font-weight:700;margin:0;font-size:1.15rem}
.login-logo p{color:#64748b;font-size:.82rem;margin:0}
.form-control{border:1.5px solid #e2e8f0;border-radius:8px;padding:10px 14px;font-size:.88rem}
.form-control:focus{border-color:#1a3c6b;box-shadow:0 0 0 3px rgba(26,60,107,.12)}
.form-label{font-size:.83rem;font-weight:600;color:#374151}
.btn-login{background:linear-gradient(135deg,#1a3c6b,#1e5096);border:none;width:100%;padding:12px;border-radius:8px;font-weight:600;font-size:.9rem;color:#fff;transition:.2s}
.btn-login:hover{opacity:.9;transform:translateY(-1px)}
.input-group-text{background:#f8fafc;border:1.5px solid #e2e8f0;cursor:pointer}
</style>
</head>
<body>
<div class="login-card">
  <div class="login-logo">
    <div class="logo-circle"><i class="fas fa-graduation-cap fa-2x text-white"></i></div>
    <h4>SIWES Monitoring System</h4>
    <p>Student Industrial Work Experience Scheme</p>
  </div>
  <?php if(session()->getFlashdata('error')): ?>
  <div class="alert alert-danger py-2" style="font-size:.85rem"><i class="fas fa-exclamation-circle me-1"></i><?= session()->getFlashdata('error') ?></div>
  <?php endif ?>
  <form id="loginForm">
    <?= csrf_field() ?>
    <div class="mb-3">
      <label class="form-label">Username or Email</label>
      <div class="input-group">
        <span class="input-group-text"><i class="fas fa-user text-muted"></i></span>
        <input type="text" class="form-control" name="login" placeholder="Enter username or email" required autofocus>
      </div>
    </div>
    <div class="mb-4">
      <label class="form-label">Password</label>
      <div class="input-group">
        <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
        <input type="password" class="form-control" name="password" id="passwordField" placeholder="Enter password" required>
        <span class="input-group-text" onclick="togglePwd()"><i class="fas fa-eye text-muted" id="eyeIcon"></i></span>
      </div>
    </div>
    <button type="submit" class="btn-login" id="loginBtn"><i class="fas fa-sign-in-alt me-2"></i>Login to System</button>
  </form>
  <div class="text-center mt-3" style="font-size:.76rem;color:#94a3b8">
    <i class="fas fa-shield-alt me-1"></i>Secured System &mdash; Authorized Users Only
  </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
function togglePwd(){var f=$('#passwordField'),e=$('#eyeIcon');f.attr('type',f.attr('type')==='password'?'text':'password');e.toggleClass('fa-eye fa-eye-slash')}
let CSRF='<?= csrf_hash() ?>';
// $('#loginForm').on('submit',function(e){
//   e.preventDefault();
//   var btn=$('#loginBtn');btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Logging in...').attr('disabled',true);
//   var data=$(this).serialize()+'&<?= csrf_token() ?>='+CSRF;
//   $.post('/auth/login',data,function(r){
//     if(r.csrf_hash)CSRF=r.csrf_hash;
//     if(r.status){window.location.href=r.redirect;}
//     else{Swal.fire({icon:'error',title:'Login Failed',text:r.message});btn.html('<i class="fas fa-sign-in-alt me-2"></i>Login to System').attr('disabled',false);}
//   },'json').fail(function(){Swal.fire({icon:'error',title:'Error',text:'Server error. Please try again.'});btn.html('<i class="fas fa-sign-in-alt me-2"></i>Login to System').attr('disabled',false);});
// });

$('#loginForm').on('submit', function(e) {
    e.preventDefault();
    var btn = $('#loginBtn');
    btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Logging in...').attr('disabled', true);
    $.post('/auth/login', $(this).serialize(), function(r) {
        if (r.status) {
            window.location.href = r.redirect;
        } else {
            Swal.fire({icon:'error', title:'Login Failed', text: r.message});
            btn.html('<i class="fas fa-sign-in-alt me-2"></i>Login to System').attr('disabled', false);
        }
    }, 'json').fail(function() {
        Swal.fire({icon:'error', title:'Error', text:'Server error. Please try again.'});
        btn.html('<i class="fas fa-sign-in-alt me-2"></i>Login to System').attr('disabled', false);
    });
});
</script>
</body>
</html>