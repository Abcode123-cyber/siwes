<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/supervisor_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="card">
  <div class="card-header"><i class="fas fa-users me-2"></i>Assigned Students</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0" data-table>
      <thead><tr><th>#</th><th>Student</th><th>Matric No</th><th>Email</th><th>Phone</th><th>Organization</th><th>Placement</th></tr></thead>
      <tbody>
      <?php foreach($placements as $i=>$p): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td class="fw-semibold"><?= esc($p['surname'].' '.$p['first_name']) ?></td>
        <td class="text-primary"><?= esc($p['matric_no']) ?></td>
        <td><?= esc($p['email']??'--') ?></td>
        <td><?= esc($p['phone']??'--') ?></td>
        <td><?= esc($p['organization_name']??'--') ?></td>
        <td><span class="badge badge-<?= strtolower($p['status']) ?>"><?= $p['status'] ?></span></td>
      </tr>
      <?php endforeach ?>
      <?php if(empty($placements)): ?>
      <tr><td colspan="7" class="text-center text-muted py-4">No students assigned.</td></tr>
      <?php endif ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>