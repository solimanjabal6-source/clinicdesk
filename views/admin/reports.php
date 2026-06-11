<?php
$pageTitle = 'Reports & Analytics';
include __DIR__ . '/../shared/header.php';
$chartDates  = array_column($chartData, 'date');
$chartTotals = array_column($chartData, 'total');
?>
<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between">
        <h3 class="card-title"><i class="fas fa-chart-line mr-2"></i>Appointments Trend (Last 30 Days)</h3>
        <a href="<?= APP_URL ?>/admin/appointments.php?export=csv" class="btn btn-sm btn-success">
          <i class="fas fa-download mr-1"></i>Export Full CSV
        </a>
      </div>
      <div class="card-body"><canvas id="trendChart" height="80"></canvas></div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-md-4">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Appointment Status Breakdown</h3></div>
      <div class="card-body">
        <canvas id="statusPie"></canvas>
        <table class="table table-sm mt-3">
          <?php foreach($statusStats as $s): ?>
          <tr>
            <td><?= ucfirst($s['status']) ?></td>
            <td><strong><?= $s['total'] ?></strong></td>
          </tr>
          <?php endforeach; ?>
        </table>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Users Overview</h3></div>
      <div class="card-body">
        <?php foreach($userStats as $u): ?>
        <div class="d-flex justify-content-between border-bottom py-2">
          <span class="text-capitalize"><i class="fas fa-circle mr-2 text-info"></i><?= $u['role'] ?>s</span>
          <strong><?= $u['total'] ?></strong>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Quick Stats</h3></div>
      <div class="card-body">
        <div class="d-flex justify-content-between border-bottom py-2">
          <span>Total Prescriptions</span><strong><?= $prescCount ?></strong>
        </div>
        <div class="d-flex justify-content-between border-bottom py-2">
          <span>Total Doctors</span><strong><?= $docCount ?></strong>
        </div>
        <div class="d-flex justify-content-between py-2">
          <span>Completion Rate</span>
          <strong><?= $totalAppts > 0 ? round(($completedAppts/$totalAppts)*100) : 0 ?>%</strong>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
$sm = array_column($statusStats, 'total', 'status');
$extraJs = '<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
new Chart(document.getElementById("trendChart"),{type:"bar",data:{labels:'.json_encode($chartDates).',datasets:[{label:"Appointments",data:'.json_encode($chartTotals).',backgroundColor:"rgba(30,126,110,0.7)"}]},options:{responsive:true}});
new Chart(document.getElementById("statusPie"),{type:"pie",data:{labels:["Pending","Confirmed","Completed","Cancelled"],datasets:[{data:['.implode(',',[($sm['pending']??0),($sm['confirmed']??0),($sm['completed']??0),($sm['cancelled']??0)]).'],backgroundColor:["#ffc107","#17a2b8","#28a745","#dc3545"]}]}});
</script>';
include __DIR__ . '/../shared/footer.php';
