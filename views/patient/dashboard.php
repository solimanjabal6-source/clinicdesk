<?php
$pageTitle = 'Patient Dashboard';
include __DIR__ . '/../shared/header.php';
?>
<div class="row">
  <div class="col-lg-3 col-6">
    <div class="small-box bg-info">
      <div class="inner"><h3><?= $stats['total'] ?></h3><p>Total Appointments</p></div>
      <div class="icon"><i class="fas fa-calendar"></i></div>
      <a href="<?= APP_URL ?>/patient/appointments.php" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box bg-warning">
      <div class="inner"><h3><?= $stats['pending'] ?></h3><p>Pending</p></div>
      <div class="icon"><i class="fas fa-clock"></i></div>
      <a href="<?= APP_URL ?>/patient/appointments.php" class="small-box-footer">View <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box bg-success">
      <div class="inner"><h3><?= $stats['completed'] ?></h3><p>Completed</p></div>
      <div class="icon"><i class="fas fa-check-circle"></i></div>
      <a href="<?= APP_URL ?>/patient/appointments.php" class="small-box-footer">View <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box bg-primary">
      <div class="inner"><h3><?= $stats['prescriptions'] ?></h3><p>Prescriptions</p></div>
      <div class="icon"><i class="fas fa-file-medical"></i></div>
      <a href="<?= APP_URL ?>/patient/prescriptions.php" class="small-box-footer">View <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-8">
    <div class="card">
      <div class="card-header d-flex justify-content-between">
        <h3 class="card-title">Recent Appointments</h3>
        <a href="<?= APP_URL ?>/patient/book_appointment.php" class="btn btn-sm btn-success">
          <i class="fas fa-plus mr-1"></i>Book New
        </a>
      </div>
      <div class="card-body p-0">
        <table class="table table-sm">
          <thead class="thead-light"><tr><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th></tr></thead>
          <tbody>
          <?php foreach(array_slice($appointments, 0, 5) as $a): ?>
            <tr>
              <td><?= htmlspecialchars($a['doctor_name']) ?><br><small class="text-muted"><?= htmlspecialchars($a['specialization']) ?></small></td>
              <td><?= $a['appointment_date'] ?></td>
              <td><?= substr($a['appointment_time'],0,5) ?></td>
              <td><span class="badge badge-status-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></span></td>
            </tr>
          <?php endforeach; ?>
          <?php if(empty($appointments)): ?>
            <tr><td colspan="4" class="text-center py-3 text-muted">
              No appointments yet. <a href="<?= APP_URL ?>/patient/book_appointment.php">Book one now!</a>
            </td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Quick Actions</h3></div>
      <div class="card-body">
        <a href="<?= APP_URL ?>/patient/book_appointment.php" class="btn btn-success btn-block mb-2">
          <i class="fas fa-calendar-plus mr-2"></i>Book Appointment
        </a>
        <a href="<?= APP_URL ?>/patient/prescriptions.php" class="btn btn-info btn-block mb-2">
          <i class="fas fa-file-medical mr-2"></i>View Prescriptions
        </a>
        <a href="<?= APP_URL ?>/patient/appointments.php" class="btn btn-secondary btn-block">
          <i class="fas fa-history mr-2"></i>View History
        </a>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../shared/footer.php'; ?>
