<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= esc($title) ?> — SIWES System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{font-family:'Segoe UI',system-ui,sans-serif;font-size:.85rem;color:#1e293b}
.report-header{background:#1a3c6b;color:#fff;padding:20px 30px;border-radius:0}
.report-header h4{margin:0;font-size:1.1rem}
.report-header p{margin:0;font-size:.78rem;opacity:.85}
.table th{background:#f8fafc;font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px}
.table td{font-size:.82rem;vertical-align:middle}
.badge-approved{background:#d1fae5;color:#065f46;padding:3px 8px;border-radius:10px;font-size:.73rem}
.badge-pending{background:#fef3c7;color:#92400e;padding:3px 8px;border-radius:10px;font-size:.73rem}
.badge-rejected{background:#fee2e2;color:#991b1b;padding:3px 8px;border-radius:10px;font-size:.73rem}
.badge-inactive{background:#f1f5f9;color:#64748b;padding:3px 8px;border-radius:10px;font-size:.73rem}
.footer-note{font-size:.72rem;color:#94a3b8;margin-top:20px;text-align:center}
@media print {
  .no-print{display:none!important}
  body{font-size:.78rem}
  a{text-decoration:none}
  .report-header{-webkit-print-color-adjust:exact;print-color-adjust:exact}
}
</style>
</head>
<body>
<div class="report-header mb-4">
  <h4><?= esc($institution ?? 'SIWES Monitoring System') ?></h4>
  <p><?= esc($title) ?> &mdash; Generated: <?= date('d M Y H:i') ?></p>
</div>

<div class="no-print mb-3 text-end">
  <button onclick="window.print()" class="btn btn-primary btn-sm"><i class="fas fa-print me-1"></i>Print</button>
  <button onclick="window.close()" class="btn btn-outline-secondary btn-sm ms-2">Close</button>
</div>

<?php if($type === 'attendance'): ?>
<table class="table table-bordered table-sm">
  <thead><tr><th>#</th><th>Student</th><th>Matric No</th><th>Faculty</th><th>Department</th><th>Present</th><th>Rejected</th></tr></thead>
  <tbody>
  <?php $i=1; foreach($data as $r): ?>
  <tr><td><?= $i++ ?></td><td><?= esc($r['surname'].' '.$r['first_name']) ?></td><td><?= esc($r['matric_no']) ?></td><td><?= esc($r['faculty_name']??'—') ?></td><td><?= esc($r['department_name']??'—') ?></td><td><?= $r['present'] ?></td><td><?= $r['rejected'] ?></td></tr>
  <?php endforeach ?>
  </tbody>
</table>

<?php elseif($type === 'activities'): ?>
<table class="table table-bordered table-sm">
  <thead><tr><th>#</th><th>Student</th><th>Matric No</th><th>Faculty</th><th>Department</th><th>Title</th><th>Category</th><th>Date</th><th>Status</th></tr></thead>
  <tbody>
  <?php $i=1; foreach($data as $r): ?>
  <tr><td><?= $i++ ?></td><td><?= esc($r['surname'].' '.$r['first_name']) ?></td><td><?= esc($r['matric_no']) ?></td><td><?= esc($r['faculty_name']??'—') ?></td><td><?= esc($r['department_name']??'—') ?></td><td><?= esc($r['title']) ?></td><td><?= esc($r['category_name']??'—') ?></td><td><?= formatDate($r['activity_date'],'d M Y') ?></td><td><?= $r['status'] ?></td></tr>
  <?php endforeach ?>
  </tbody>
</table>

<?php elseif($type === 'evaluations'): ?>
<table class="table table-bordered table-sm">
  <thead><tr><th>#</th><th>Student</th><th>Matric No</th><th>Department</th><th>Supervisor</th><th>Att.</th><th>Act.</th><th>Total</th><th>Recommendation</th><th>Status</th></tr></thead>
  <tbody>
  <?php $i=1; foreach($data as $r): ?>
  <tr><td><?= $i++ ?></td><td><?= esc($r['surname'].' '.$r['first_name']) ?></td><td><?= esc($r['matric_no']) ?></td><td><?= esc($r['department_name']??'—') ?></td><td><?= esc($r['supervisor_name']??'—') ?></td><td><?= number_format($r['attendance_score'],1) ?></td><td><?= number_format($r['activity_score'],1) ?></td><td><?= number_format($r['total_score'],1) ?></td><td><?= esc($r['recommendation']??'—') ?></td><td><?= $r['status'] ?></td></tr>
  <?php endforeach ?>
  </tbody>
</table>
<?php endif ?>

<div class="footer-note">
  <?= esc($institution ?? 'SIWES Monitoring System') ?> &mdash; Printed on <?= date('d M Y H:i') ?> &mdash; Confidential
</div>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</body>
</html>