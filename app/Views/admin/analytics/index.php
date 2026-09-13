<?= $this->extend('layouts/main') ?>
<?= $this->section('sidebar') ?><?= $this->include('partials/admin_sidebar') ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<!-- KPI strip -->
<div class="row g-3 mb-4">
  <?php $kpi=[
    ['Total Students','user-graduate',$total_students,'#dbeafe','#1e40af'],
    ['Active Placements','map-marker-alt',$active_placements,'#d1fae5','#065f46'],
    ['Completed','award',$completed_placements,'#ede9fe','#5b21b6'],
    ['Pending Evaluations','clock',$pending_evaluations,'#fef3c7','#92400e'],
  ]; foreach($kpi as $k): ?>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:<?= $k[3] ?>;color:<?= $k[4] ?>"><i class="fas fa-<?= $k[1] ?>"></i></div>
      <div><div class="stat-number"><?= number_format($k[2]) ?></div><p class="stat-label"><?= $k[0] ?></p></div>
    </div>
  </div>
  <?php endforeach ?>
</div>

<!-- Compliance summary -->
<div class="row g-3 mb-4">
  <?php $c=$compliance;
  $pct=fn($n,$d)=>$d>0?round($n/$d*100,1).'%':'0%';
  $items=[
    ['With Attendance',$pct($c['with_attendance'],$c['placed_students']),'calendar-check','#d1fae5','#065f46'],
    ['With Activities',$pct($c['with_activities'],$c['placed_students']),'book-open','#dbeafe','#1e40af'],
    ['With Evaluation',$pct($c['with_evaluation'],$c['placed_students']),'star','#ede9fe','#5b21b6'],
    ['Completion Rate',$c['completion_rate'].'%','award','#fef3c7','#92400e'],
  ]; foreach($items as $it): ?>
  <div class="col-6 col-md-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="stat-icon" style="background:<?= $it[3] ?>;color:<?= $it[4] ?>"><i class="fas fa-<?= $it[2] ?>"></i></div>
      <div><div class="stat-number"><?= $it[1] ?></div><p class="stat-label"><?= $it[0] ?></p></div>
    </div>
  </div>
  <?php endforeach ?>
</div>

<div class="row g-3 mb-3">
  <!-- Monthly Attendance Trend -->
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header"><i class="fas fa-chart-line me-2"></i>Monthly Attendance Trend</div>
      <div class="card-body"><canvas id="attChart" height="200"></canvas></div>
    </div>
  </div>
  <!-- Monthly Activity Trend -->
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header"><i class="fas fa-chart-bar me-2"></i>Monthly Activity Submissions</div>
      <div class="card-body"><canvas id="actChart" height="200"></canvas></div>
    </div>
  </div>
</div>

<div class="row g-3">
  <!-- Recommendation distribution -->
  <div class="col-lg-5">
    <div class="card">
      <div class="card-header"><i class="fas fa-chart-pie me-2"></i>Evaluation Recommendations</div>
      <div class="card-body">
        <?php if(empty($rec_dist)): ?>
        <div class="text-center text-muted py-4"><i class="fas fa-chart-pie fa-2x mb-2 d-block"></i>No evaluation data yet.</div>
        <?php else: ?>
        <canvas id="recChart" height="220"></canvas>
        <?php endif ?>
      </div>
    </div>
  </div>
  <!-- Compliance breakdown -->
  <div class="col-lg-7">
    <div class="card">
      <div class="card-header"><i class="fas fa-tasks me-2"></i>SIWES Compliance Overview</div>
      <div class="card-body">
        <?php $total=$compliance['placed_students']?:1;
        $bars=[
          ['Students Placed',$compliance['placed_students'],$compliance['total_students'],'#3b82f6'],
          ['With Attendance',$compliance['with_attendance'],$total,'#22c55e'],
          ['With Activities',$compliance['with_activities'],$total,'#8b5cf6'],
          ['Completed',$compliance['completed_students'],$total,'#f59e0b'],
        ]; foreach($bars as $b): $pct=round($b[1]/max(1,$b[2])*100); ?>
        <div class="mb-3">
          <div class="d-flex justify-content-between mb-1" style="font-size:.83rem"><span><?= $b[0] ?></span><strong><?= $b[1] ?> <span class="text-muted">(<?= $pct ?>%)</span></strong></div>
          <div class="progress" style="height:8px;border-radius:8px"><div class="progress-bar" style="width:<?= $pct ?>%;background:<?= $b[3] ?>;border-radius:8px"></div></div>
        </div>
        <?php endforeach ?>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const attLabels = <?= json_encode(array_column($monthly_att,'month')) ?>;
const attData   = <?= json_encode(array_column($monthly_att,'count')) ?>;
const actLabels = <?= json_encode(array_column($monthly_act,'month')) ?>;
const actData   = <?= json_encode(array_column($monthly_act,'count')) ?>;

new Chart(document.getElementById('attChart'), {
  type:'line',
  data:{labels:attLabels,datasets:[{label:'Present Days',data:attData,borderColor:'#22c55e',backgroundColor:'rgba(34,197,94,.1)',fill:true,tension:.4,pointBackgroundColor:'#22c55e'}]},
  options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{stepSize:1}}}}
});

new Chart(document.getElementById('actChart'), {
  type:'bar',
  data:{labels:actLabels,datasets:[{label:'Activities',data:actData,backgroundColor:'rgba(59,130,246,.7)',borderRadius:6}]},
  options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{stepSize:1}}}}
});

<?php if(!empty($rec_dist)): ?>
const recLabels = <?= json_encode(array_column($rec_dist,'recommendation')) ?>;
const recData   = <?= json_encode(array_column($rec_dist,'cnt')) ?>;
const recColors = {'Excellent':'#22c55e','Very Good':'#3b82f6','Good':'#8b5cf6','Fair':'#f59e0b','Poor':'#ef4444'};
new Chart(document.getElementById('recChart'), {
  type:'doughnut',
  data:{labels:recLabels,datasets:[{data:recData,backgroundColor:recLabels.map(l=>recColors[l]||'#94a3b8'),borderWidth:2}]},
  options:{responsive:true,plugins:{legend:{position:'bottom'}}}
});
<?php endif ?>
</script>
<?= $this->endSection() ?>