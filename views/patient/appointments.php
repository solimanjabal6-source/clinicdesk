<?php
$pageTitle = 'My Appointments';
include __DIR__ . '/../shared/header.php';
?>
<?php if(!empty($_GET['booked'])): ?>
  <div class="alert alert-success alert-dismissible"><button class="close" data-dismiss="alert">&times;</button>
    <i class="fas fa-check-circle mr-1"></i>Appointment booked successfully! Awaiting confirmation.
  </div>
<?php endif; ?>
<div class="card">
  <div class="card-header d-flex justify-content-between">
    <h3 class="card-title"><i class="fas fa-calendar-check mr-2"></i>My Appointments (<?= count($appointments) ?>)</h3>
    <a href="<?= APP_URL ?>/patient/book_appointment.php" class="btn btn-sm btn-success">
      <i class="fas fa-plus mr-1"></i>Book New
    </a>
  </div>
  <div class="card-body p-0">
    <table class="table table-hover">
      <thead class="thead-light"><tr><th>#</th><th>Doctor</th><th>Specialization</th><th>Date</th><th>Time</th><th>Status</th><th>Notes</th></tr></thead>
      <tbody>
      <?php foreach($appointments as $a): ?>
        <tr>
          <td><?= $a['id'] ?></td>
          <td>Dr. <?= htmlspecialchars($a['doctor_name']) ?></td>
          <td><?= htmlspecialchars($a['specialization']) ?></td>
          <td><?= $a['appointment_date'] ?></td>
          <td><?= substr($a['appointment_time'],0,5) ?></td>
          <td><span class="badge badge-status-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></span></td>
          <td><small><?= htmlspecialchars($a['notes'] ?? '-') ?></small></td>
        </tr>
      <?php endforeach; ?>
      <?php if(empty($appointments)): ?>
        <tr><td colspan="7" class="text-center py-4 text-muted">
          No appointments yet. <a href="<?= APP_URL ?>/patient/book_appointment.php">Book your first one!</a>
        </td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/../shared/footer.php'; ?>
