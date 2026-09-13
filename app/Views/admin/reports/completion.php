<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<?php $c=$compliance; ?>

<!-- Institution KPIs -->
<div class="row g-3 mb-4">
  <?php $items=[
    ['Total Students','users',$c['total_students'],'#dbeafe','#1e40af'],
    ['Placed Students','map-marker-alt',$c['placed_students'],'#d1fae5','#065f46'],
    ['Completed SIWES','award',$c['completed_students'],'#ede9fe','#5b21b6'],
    ['Completion Rate','percent',$c['completion_rate'].'%','#fef3c7','#92400e'],
  ]; foreach($items as $it): ?>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:<?= $it[3] ?>;color:<?= $it[4] ?>"><i class="fas fa-<?= $it[1] ?>"></i></div>
      <div><div class="stat-number"><?= $it[2] ?></div><p class="stat-label"><?= $it[0] ?></p></div>
    </div>
  </div>
  <?php endforeach ?>
</div>

<!-- Compliance pipeline -->
<div class="card mb-4">
  <div class="card-header"><i class="fas fa-chart-bar me-2"></i>SIWES Lifecycle Compliance</div>
  <div class="card-body">
    <div class="row g-3">
      <?php
      $placed = max(1,$c['placed_students']);
      $pipeline=[
        ['Placed',$c['placed_students'],$c['total_students'],'#3b82f6'],
        ['With Attendance',$c['with_attendance'],$placed,'#22c55e'],
        ['With Activities',$c['with_activities'],$placed,'#8b5cf6'],
        ['With Evaluation',$c['with_evaluation'],$placed,'#f59e0b'],
        ['Completed',$c['completed_students'],$placed,'#ef4444'],
      ];
      foreach($pipeline as $p):
        $pct = round($p[1]/max(1,$p[2])*100);
      ?>
      <div class="col-md">
        <div class="text-center p-3 rounded" style="background:#f8fafc;border:2px solid <?= $p[3] ?>20">
          <div style="font-size:1.8rem;font-weight:700;color:<?= $p[3] ?>"><?= $p[1] ?></div>
          <div style="font-size:.8rem;color:#64748b;margin-bottom:6px"><?= $p[0] ?></div>
          <div class="progress" style="height:6px;border-radius:4px"><div class="progress-bar" style="width:<?= $pct ?>%;background:<?= $p[3] ?>"></div></div>
          <div style="font-size:.75rem;color:<?= $p[3] ?>;font-weight:600;margin-top:4px"><?= $pct ?>%</div>
        </div>
      </div>
      <?php endforeach ?>
    </div>
  </div>
</div>

<!-- Department breakdown -->
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span><i class="fas fa-building me-2"></i>Department Completion Breakdown</span>
    <a href="/admin/reports/print/evaluations" class="btn btn-outline-dark btn-sm" target="_blank"><i class="fas fa-print me-1"></i>Print</a>
  </div>
  <div class="table-responsive p-4">
    <table class="table table-hover mb-0" data-table>
      <thead>
        <tr>
          <th>Department</th>
          <th>Faculty</th>
          <th>Total Students</th>
          <th>Placed</th>
          <th>Completed</th>
          <th>Completion Rate</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach($dept_stats as $d):
        $rc=$d['rate']>=80?'text-success':($d['rate']>=50?'text-warning':'text-danger');
      ?>
      <tr>
        <td class="fw-semibold"><?= esc($d['name']) ?></td>
        <td><?= esc($d['faculty_name']??'—') ?></td>
        <td><?= $d['total'] ?></td>
        <td><?= $d['placed'] ?></td>
        <td><?= $d['completed'] ?></td>
        <td>
          <div class="d-flex align-items-center gap-2">
            <div class="progress flex-grow-1" style="height:6px;border-radius:4px"><div class="progress-bar <?= $d['rate']>=80?'bg-success':($d['rate']>=50?'bg-warning':'bg-danger') ?>" style="width:<?= $d['rate'] ?>%"></div></div>
            <span class="<?= $rc ?> fw-bold" style="font-size:.82rem;min-width:40px"><?= $d['rate'] ?>%</span>
          </div>
        </td>
      </tr>
      <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>