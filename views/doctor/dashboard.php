<?php
$pageTitle = 'Doctor Dashboard';
include __DIR__ . '/../shared/header.php';
?>
<div class="row">
  <div class="col-lg-3 col-6">
    <div class="small-box bg-info">
      <div class="inner"><h3><?= $stats['today'] ?></h3><p>Today's Appointments</p></div>
      <div class="icon"><i class="fas fa-calendar-day"></i></div>
      <a href="<?= APP_URL ?>/doctor/appointments.php?date=<?= date('Y-m-d') ?>" class="small-box-footer">View <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box bg-warning">
      <div class="inner"><h3><?= $stats['pending'] ?></h3><p>Pending</p></div>
      <div class="icon"><i class="fas fa-clock"></i></div>
      <a href="<?= APP_URL ?>/doctor/appointments.php?status=pending" class="small-box-footer">View <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box bg-success">
      <div class="inner"><h3><?= $stats['completed'] ?></h3><p>Completed</p></div>
      <div class="icon"><i class="fas fa-check-circle"></i></div>
      <a href="<?= APP_URL ?>/doctor/appointments.php?status=completed" class="small-box-footer">View <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box bg-danger">
      <div class="inner"><h3><?= $stats['prescriptions'] ?></h3><p>Prescriptions Written</p></div>
      <div class="icon"><i class="fas fa-prescription-bottle-alt"></i></div>
      <a href="<?= APP_URL ?>/doctor/prescriptions.php" class="small-box-footer">View <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
</div>

<!-- Today's Schedule -->
<div class="card">
  <div class="card-header"><h3 class="card-title"><i class="fas fa-calendar-day mr-2"></i>Today's Schedule</h3></div>
  <div class="card-body p-0">
    <table class="table table-sm">
      <thead class="thead-light"><tr><th>Time</th><th>Patient</th><th>Reason</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php if(empty($todayAppts)): ?>
        <tr><td colspan="5" class="text-center text-muted py-3">No appointments today.</td></tr>
      <?php else: ?>
        <?php foreach($todayAppts as $a): ?>
        <tr>
          <td><strong><?= substr($a['appointment_time'],0,5) ?></strong></td>
          <td><?= htmlspecialchars($a['patient_name']) ?></td>
          <td><small><?= htmlspecialchars($a['reason']) ?></small></td>
          <td><span class="badge badge-status-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></span></td>
          <td>
            <?php if($a['status']==='confirmed'): ?>
            <a href="<?= APP_URL ?>/doctor/prescribe.php?appointment_id=<?= $a['id'] ?>" class="btn btn-xs btn-success">
              <i class="fas fa-prescription mr-1"></i>Prescribe
            </a>
            <?php endif; ?>
            <?php if($a['status']==='pending'): ?>
            <form method="POST" action="<?= APP_URL ?>/doctor/appointments.php?action=update" class="d-inline">
              <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= Auth::csrfToken() ?>">
              <input type="hidden" name="id" value="<?= $a['id'] ?>">
              <input type="hidden" name="status" value="confirmed">
              <button class="btn btn-xs btn-info"><i class="fas fa-check"></i></button>
            </form>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/../shared/footer.php'; ?>
