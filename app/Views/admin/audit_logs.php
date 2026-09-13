<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="card">
  <div class="card-header"><i class="fas fa-history me-2"></i>Audit Logs</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0" data-table>
      <thead><tr><th>#</th><th>User</th><th>Role</th><th>Action</th><th>Description</th><th>IP Address</th><th>Date & Time</th></tr></thead>
      <tbody>
      <?php foreach($logs as $i=>$l): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td><?= $l['user_id']?'#'.$l['user_id']:'System' ?></td>
        <td><span class="badge bg-secondary" style="text-transform:capitalize"><?= esc($l['user_type']??'--') ?></span></td>
        <td><code style="font-size:.8rem"><?= esc($l['action']) ?></code></td>
        <td style="font-size:.82rem;max-width:300px"><?= esc($l['description']??'') ?></td>
        <td><?= esc($l['ip_address']??'--') ?></td>
        <td style="font-size:.82rem"><?= formatDate($l['created_at']??'','d M Y H:i:s') ?></td>
      </tr>
      <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>