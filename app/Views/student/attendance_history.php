<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/student_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<!-- Analytics cards -->
<?php if($analytics): ?>
<div class="row g-3 mb-4">
  <?php $ac=[
    ['Total Present','calendar-check',$analytics['total_present'],'#dbeafe','#1e40af'],
    ['Missed','calendar-times',$analytics['missed'],'#fee2e2','#991b1b'],
    ['Workdays','calendar-alt',$analytics['total_workdays'],'#f0fdf4','#15803d'],
    ['Attendance %','percent',$analytics['percentage'].'%','#fef3c7','#92400e']
  ]; foreach($ac as $s): ?>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:<?= $s[3] ?>;color:<?= $s[4] ?>"><i class="fas fa-<?= $s[1] ?>"></i></div>
      <div><div class="stat-number"><?= $s[2] ?></div><p class="stat-label"><?= $s[0] ?></p></div>
    </div>
  </div>
  <?php endforeach ?>
</div>
<?php endif ?>

<!-- Filter bar -->
<div class="card mb-3">
  <div class="card-body py-3">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-3">
        <label class="form-label fw-semibold" style="font-size:.82rem">Month</label>
        <select class="form-select form-select-sm" name="month">
          <?php for($m=1;$m<=12;$m++): ?>
          <option value="<?= $m ?>" <?= $month==$m?'selected':'' ?>><?= date('F', mktime(0,0,0,$m,1)) ?></option>
          <?php endfor ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label fw-semibold" style="font-size:.82rem">Year</label>
        <select class="form-select form-select-sm" name="year">
          <?php for($y=date('Y');$y>=date('Y')-3;$y--): ?>
          <option value="<?= $y ?>" <?= $year==$y?'selected':'' ?>><?= $y ?></option>
          <?php endfor ?>
        </select>
      </div>
      <div class="col-md-2">
        <button class="btn btn-primary btn-sm w-100"><i class="fas fa-filter me-1"></i>Filter</button>
      </div>
      <div class="col-md-4 text-end">
        <a href="/student/attendance" class="btn btn-outline-primary btn-sm"><i class="fas fa-camera me-1"></i>Mark Today's Attendance</a>
      </div>
    </form>
  </div>
</div>

<div class="row g-3">
  <!-- Calendar view -->
  <div class="col-lg-7">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-calendar me-2"></i><?= date('F Y', mktime(0,0,0,$month,1,$year)) ?> Calendar</span>
        <div class="d-flex gap-2" style="font-size:.76rem">
          <span class="d-flex align-items-center gap-1"><span style="width:12px;height:12px;background:#22c55e;border-radius:2px;display:inline-block"></span>Present</span>
          <span class="d-flex align-items-center gap-1"><span style="width:12px;height:12px;background:#ef4444;border-radius:2px;display:inline-block"></span>Missed</span>
          <span class="d-flex align-items-center gap-1"><span style="width:12px;height:12px;background:#e2e8f0;border-radius:2px;display:inline-block"></span>Weekend/Future</span>
        </div>
      </div>
      <div class="card-body">
        <!-- Weekday headers -->
        <div class="row g-1 mb-1">
          <?php foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $wd): ?>
          <div class="col" style="text-align:center;font-size:.72rem;font-weight:700;color:#64748b"><?= $wd ?></div>
          <?php endforeach ?>
        </div>
        <!-- Calendar grid -->
        <?php
        $firstDow = (int)date('N', mktime(0,0,0,$month,1,$year));
        $col = 0;
        echo '<div class="row g-1">';
        // Empty cells before first day
        for($i=1;$i<$firstDow;$i++){
          echo '<div class="col"><div style="height:38px"></div></div>';
          $col++;
        }
        foreach($calendar_days as $day):
          $bg = match($day['status']) {
            'Present' => '#dcfce7', 'Missing' => '#fee2e2',
            'Rejected'=> '#fef3c7', default    => '#f8fafc'
          };
          $tc = match($day['status']) {
            'Present' => '#15803d', 'Missing' => '#991b1b',
            'Rejected'=> '#92400e', default    => '#94a3b8'
          };
          if($col>0 && $col%7===0) echo '</div><div class="row g-1">';
          $col++;
        ?>
          <div class="col">
            <div style="height:38px;border-radius:6px;background:<?= $bg ?>;color:<?= $tc ?>;display:flex;align-items:center;justify-content:center;font-size:.82rem;font-weight:600;cursor:default" title="<?= $day['date'] ?>: <?= $day['status'] ?>">
              <?= $day['day'] ?>
            </div>
          </div>
        <?php endforeach ?>
        <!-- Fill trailing cells -->
        <?php while($col%7!==0){echo '<div class="col"><div style="height:38px"></div></div>';$col++;} ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Records list -->
  <div class="col-lg-5">
    <div class="card">
      <div class="card-header"><i class="fas fa-list me-2"></i>Attendance Records (<?= count($records) ?>)</div>
      <div style="max-height:450px;overflow-y:auto">
        <table class="table table-hover mb-0">
          <thead style="position:sticky;top:0"><tr><th style="font-size:.75rem">Date</th><th style="font-size:.75rem">Time</th><th style="font-size:.75rem">Status</th><th style="font-size:.75rem">Dist.</th></tr></thead>
          <tbody>
          <?php foreach($records as $r): ?>
          <tr>
            <td style="font-size:.82rem"><?= formatDate($r['attendance_date'],'d M') ?></td>
            <td style="font-size:.82rem"><?= date('h:i A',strtotime($r['check_in_time'])) ?></td>
            <td><span class="badge <?= $r['status']==='Present'?'badge-approved':'badge-rejected' ?>" style="font-size:.7rem"><?= $r['status'] ?></span></td>
            <td style="font-size:.8rem"><?= number_format($r['distance'],0) ?>m</td>
          </tr>
          <?php endforeach ?>
          <?php if(empty($records)): ?><tr><td colspan="4" class="text-center text-muted py-3">No records for this period</td></tr><?php endif ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>