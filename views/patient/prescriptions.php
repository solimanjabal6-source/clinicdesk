<?php
$pageTitle = 'My Prescriptions';
include __DIR__ . '/../shared/header.php';
?>
<div class="card">
  <div class="card-header"><h3 class="card-title"><i class="fas fa-file-medical mr-2"></i>My Prescriptions (<?= count($prescriptions) ?>)</h3></div>
  <div class="card-body p-0">
    <table class="table table-hover">
      <thead class="thead-light"><tr><th>#</th><th>Doctor</th><th>Specialization</th><th>Appointment Date</th><th>Diagnosis</th><th>Medications</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach($prescriptions as $p): ?>
        <tr>
          <td><?= $p['id'] ?></td>
          <td>Dr. <?= htmlspecialchars($p['doctor_name']) ?></td>
          <td><?= htmlspecialchars($p['specialization']) ?></td>
          <td><?= $p['appointment_date'] ?></td>
          <td><small><?= htmlspecialchars(substr($p['diagnosis'],0,50)) ?>...</small></td>
          <td><small><?= htmlspecialchars(substr($p['medications'],0,50)) ?>...</small></td>
          <td>
            <button class="btn btn-xs btn-info" data-toggle="modal" data-target="#presc<?= $p['id'] ?>">
              <i class="fas fa-eye"></i> View
            </button>
            <?php if($p['file_path']): ?>
            <a href="<?= APP_URL ?>/patient/download_prescription.php?id=<?= $p['id'] ?>" class="btn btn-xs btn-success">
              <i class="fas fa-download"></i> PDF
            </a>
            <?php endif; ?>
          </td>
        </tr>

        <!-- Modal -->
        <div class="modal fade" id="presc<?= $p['id'] ?>">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-prescription mr-2"></i>Prescription #<?= $p['id'] ?></h5>
                <button class="close text-white" data-dismiss="modal">&times;</button>
              </div>
              <div class="modal-body">
                <p><strong>Doctor:</strong> Dr. <?= htmlspecialchars($p['doctor_name']) ?> (<?= htmlspecialchars($p['specialization']) ?>)</p>
                <p><strong>Date:</strong> <?= $p['appointment_date'] ?></p>
                <hr>
                <p><strong>Diagnosis:</strong><br><?= nl2br(htmlspecialchars($p['diagnosis'])) ?></p>
                <p><strong>Medications:</strong><br><?= nl2br(htmlspecialchars($p['medications'])) ?></p>
                <?php if($p['instructions']): ?>
                <p><strong>Instructions:</strong><br><?= nl2br(htmlspecialchars($p['instructions'])) ?></p>
                <?php endif; ?>
              </div>
              <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">Close</button>
                <?php if($p['file_path']): ?>
                <a href="<?= APP_URL ?>/patient/download_prescription.php?id=<?= $p['id'] ?>" class="btn btn-success">
                  <i class="fas fa-download mr-1"></i>Download PDF
                </a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
      <?php if(empty($prescriptions)): ?>
        <tr><td colspan="7" class="text-center py-4 text-muted">No prescriptions yet.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/../shared/footer.php'; ?>
