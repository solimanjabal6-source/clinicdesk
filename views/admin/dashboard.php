<?php
$pageTitle = 'Admin Dashboard';
include __DIR__ . '/../shared/header.php';

// Stats
$statusMap = array_column($stats['appointments'], 'total', 'status');
$userRoles  = array_column($stats['users'], 'total', 'role');
$chartDates  = array_column($stats['chart'], 'date');
$chartTotals = array_column($stats['chart'], 'total');
?>

<!-- Stats Cards -->
<div class="row">
  <div class="col-lg-3 col-6">
    <div class="small-box bg-info">
      <div class="inner"><h3><?= $stats['doctorsCount'] ?></h3><p>Doctors</p></div>
      <div class="icon"><i class="fas fa-user-md"></i></div>
      <a href="<?= APP_URL ?>/admin/doctors.php" class="small-box-footer">Manage <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box bg-success">
      <div class="inner"><h3><?= $userRoles['patient'] ?? 0 ?></h3><p>Patients</p></div>
      <div class="icon"><i class="fas fa-procedures"></i></div>
      <a href="<?= APP_URL ?>/admin/patients.php" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box bg-warning">
      <div class="inner"><h3><?= $statusMap['pending'] ?? 0 ?></h3><p>Pending Appointments</p></div>
      <div class="icon"><i class="fas fa-clock"></i></div>
      <a href="<?= APP_URL ?>/admin/appointments.php?status=pending" class="small-box-footer">Review <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box bg-danger">
      <div class="inner"><h3><?= $stats['prescriptionsCount'] ?></h3><p>Prescriptions</p></div>
      <div class="icon"><i class="fas fa-file-medical"></i></div>
      <a href="#" class="small-box-footer">Total <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
</div>

<!-- Chart -->
<div class="row">
  <div class="col-md-8">
    <div class="card">
      <div class="card-header"><h3 class="card-title"><i class="fas fa-chart-line mr-2"></i>Appointments (Last 30 Days)</h3></div>
      <div class="card-body"><canvas id="appointmentChart" height="120"></canvas></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card">
      <div class="card-header"><h3 class="card-title"><i class="fas fa-chart-pie mr-2"></i>Appointment Status</h3></div>
      <div class="card-body"><canvas id="statusChart"></canvas></div>
    </div>
  </div>
</div>

<!-- Recent Appointments Table -->
<div class="card">
  <div class="card-header d-flex justify-content-between">
    <h3 class="card-title"><i class="fas fa-calendar mr-2"></i>Recent Appointments</h3>
    <a href="<?= APP_URL ?>/admin/appointments.php?export=csv" class="btn btn-sm btn-success">
      <i class="fas fa-download mr-1"></i>Export CSV
    </a>
  </div>
  <div class="card-body p-0">
    <table class="table table-striped table-sm">
      <thead><tr><th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th></tr></thead>
      <tbody>
      <?php foreach (array_slice($recentAppointments, 0, 10) as $a): ?>
        <tr>
          <td><?= htmlspecialchars($a['patient_name']) ?></td>
          <td><?= htmlspecialchars($a['doctor_name']) ?></td>
          <td><?= htmlspecialchars($a['appointment_date']) ?></td>
          <td><?= htmlspecialchars($a['appointment_time']) ?></td>
          <td><span class="badge badge-status-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></span></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php
$extraJs = '<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
new Chart(document.getElementById("appointmentChart"), {
  type:"line",
  data:{
    labels:' . json_encode($chartDates) . ',
    datasets:[{label:"Appointments",data:' . json_encode($chartTotals) . ',
    borderColor:"#1e7e6e",backgroundColor:"rgba(30,126,110,0.1)",fill:true,tension:0.4}]
  },
  options:{responsive:true,plugins:{legend:{display:false}}}
});
new Chart(document.getElementById("statusChart"), {
  type:"doughnut",
  data:{
    labels:["Pending","Confirmed","Completed","Cancelled"],
    datasets:[{data:[' . implode(',', [
      $statusMap['pending']??0, $statusMap['confirmed']??0,
      $statusMap['completed']??0, $statusMap['cancelled']??0
    ]) . '],backgroundColor:["#ffc107","#17a2b8","#28a745","#dc3545"]}]
  }
});
</script>';
include __DIR__ . '/../shared/footer.php';
