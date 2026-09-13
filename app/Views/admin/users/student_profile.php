<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex align-items-center gap-2 mb-3">
  <a href="/admin/users/students" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back</a>
  <h5 class="mb-0">Student Profile</h5>
</div>
<div class="row g-3">
  <div class="col-md-4">
    <div class="card text-center p-4">
      <div style="width:80px;height:80px;border-radius:50%;background:#1a3c6b;color:#fff;display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:700;margin:0 auto 16px">
        <?= strtoupper(substr($student['surname']??'S',0,1)) ?>
      </div>
      <h5 class="mb-1"><?= esc($student['surname'].' '.$student['first_name'].' '.($student['other_name']??'')) ?></h5>
      <p class="text-muted mb-1" style="font-size:.85rem"><?= esc($student['matric_no']) ?></p>
      <span class="badge <?= $student['status']?'badge-active':'badge-inactive' ?>"><?= $student['status']?'Active':'Inactive' ?></span>
    </div>
  </div>
  <div class="col-md-8">
    <div class="card mb-3">
      <div class="card-header">Academic Information</div>
      <div class="card-body">
        <div class="row g-2">
          <?php $fields=[['Faculty',$student['faculty_name']??'--'],['Department',$student['department_name']??'--'],['Programme',$student['programme_name']??'--'],['Level',$student['level_name']??'--'],['Study Mode',$student['study_mode_name']??'--'],['Session',$student['session_name']??'--'],['Gender',$student['gender']??'--'],['Email',$student['email']??'--'],['Phone',$student['phone']??'--']]; foreach($fields as $f): ?>
          <div class="col-md-4"><div class="p-2 bg-light rounded"><small class="text-muted d-block" style="font-size:.72rem"><?= $f[0] ?></small><span style="font-size:.88rem;font-weight:600"><?= esc($f[1]) ?></span></div></div>
          <?php endforeach ?>
        </div>
      </div>
    </div>
    <?php if($placement): ?>
    <div class="card">
      <div class="card-header">Current Placement</div>
      <div class="card-body">
        <div class="row g-2">
          <?php $pf=[['Organization',$placement['organization_name']??'--'],['Status',$placement['status']??'--'],['Start Date',formatDate($placement['placement_start_date']??'')],['End Date',formatDate($placement['placement_end_date']??'')],['Supervisor',$placement['supervisor_name']??'Not Assigned']]; foreach($pf as $f): ?>
          <div class="col-md-4"><div class="p-2 bg-light rounded"><small class="text-muted d-block" style="font-size:.72rem"><?= $f[0] ?></small><span style="font-size:.88rem;font-weight:600"><?= esc($f[1]) ?></span></div></div>
          <?php endforeach ?>
        </div>
      </div>
    </div>
    <?php else: ?><div class="alert alert-warning"><i class="fas fa-info-circle me-2"></i>No active placement found for this student.</div><?php endif ?>
  </div>
</div>
<?= $this->endSection() ?>