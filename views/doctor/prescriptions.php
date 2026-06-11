<?php
$pageTitle = 'My Prescriptions';
include __DIR__ . '/../shared/header.php';
?>
<div class="card">
  <div class="card-header"><h3 class="card-title"><i class="fas fa-prescription-bottle-alt mr-2"></i>Prescriptions Written (<?= count($prescriptions) ?>)</h3></div>
  <div class="card-body p-0">
    <table class="table table-hover">
      <thead class="thead-light"><tr><th>#</th><th>Patient</th><th>Appointment Date</th><th>Diagnosis</th><th>Date Written</th></tr></thead>
      <tbody>
      <?php foreach($prescriptions as $p): ?>
        <tr>
          <td><?= $p['id'] ?></td>
          <td><?= htmlspecialchars($p['patient_name']) ?></td>
          <td><?= $p['appointment_date'] ?></td>
          <td><small><?= htmlspecialchars(substr($p['diagnosis'],0,60)) ?>...</small></td>
          <td><?= date('d M Y', strtotime($p['created_at'])) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if(empty($prescriptions)): ?>
        <tr><td colspan="5" class="text-center py-3 text-muted">No prescriptions yet.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/../shared/footer.php'; ?>
