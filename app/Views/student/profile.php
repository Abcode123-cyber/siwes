<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/student_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="row justify-content-center">
<div class="col-lg-8">
  <div class="card">
    <div class="card-header"><i class="fas fa-user me-2"></i>My Profile</div>
    <div class="card-body p-4">
      <div class="text-center mb-4">
        <div style="width:80px;height:80px;border-radius:50%;background:#1a3c6b;color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:2rem;font-weight:700">
          <?= strtoupper(substr($student['surname']??'S',0,1)) ?>
        </div>
        <h5 class="mt-2 mb-0"><?= esc($student['surname'].' '.$student['first_name'].' '.($student['other_name']??'')) ?></h5>
        <div class="text-primary fw-bold"><?= esc($student['matric_no']) ?></div>
        <span class="badge <?= $student['status']?'badge-active':'badge-inactive' ?>"><?= $student['status']?'Active':'Inactive' ?></span>
      </div>
      <div class="row g-3">
        <?php foreach([['Faculty',$student['faculty_name']??'--'],['Department',$student['department_name']??'--'],['Programme',$student['programme_name']??'--'],['Level',$student['level_name']??'--'],['Study Mode',$student['study_mode_name']??'--'],['Session',$student['session_name']??'--'],['Gender',$student['gender']??'--'],['Email',$student['email']??'--'],['Phone',$student['phone']??'--']] as $f): ?>
        <div class="col-md-4">
          <div class="p-3 bg-light rounded text-center">
            <small class="text-muted d-block mb-1" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.5px"><?= $f[0] ?></small>
            <span class="fw-semibold" style="font-size:.9rem"><?= esc($f[1]) ?></span>
          </div>
        </div>
        <?php endforeach ?>
      </div>
      <div class="mt-4 text-center">
        <a href="/auth/change-password" class="btn btn-outline-primary"><i class="fas fa-key me-2"></i>Change Password</a>
      </div>
    </div>
  </div>
</div>
</div>
<?= $this->endSection() ?>