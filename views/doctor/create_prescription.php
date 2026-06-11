<?php
$pageTitle = 'Create Prescription';
include __DIR__ . '/../shared/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card card-primary">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-prescription mr-2"></i>New Prescription</h3>
      </div>
      <div class="card-body">
        <!-- Patient Info -->
        <div class="callout callout-info mb-4">
          <h6><i class="fas fa-user mr-1"></i>Patient: <strong><?= htmlspecialchars($appointment['patient_name']) ?></strong></h6>
          <small>Appointment: <?= $appointment['appointment_date'] ?> at <?= substr($appointment['appointment_time'],0,5) ?></small><br>
          <small>Reason: <?= htmlspecialchars($appointment['reason']) ?></small>
        </div>

        <?php if(!empty($prescError)): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($prescError) ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= APP_URL ?>/doctor/prescribe.php?action=create" enctype="multipart/form-data">
          <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= Auth::csrfToken() ?>">
          <input type="hidden" name="appointment_id" value="<?= $appointment['id'] ?>">

          <div class="form-group">
            <label><i class="fas fa-stethoscope mr-1"></i>Diagnosis <span class="text-danger">*</span></label>
            <textarea name="diagnosis" class="form-control" rows="3" required
              placeholder="Enter diagnosis..."><?= htmlspecialchars($_POST['diagnosis'] ?? '') ?></textarea>
          </div>

          <div class="form-group">
            <label><i class="fas fa-pills mr-1"></i>Medications <span class="text-danger">*</span></label>
            <textarea name="medications" class="form-control" rows="4" required
              placeholder="e.g.&#10;1. Amoxicillin 500mg - 3x daily for 7 days&#10;2. Paracetamol 1g - as needed"><?= htmlspecialchars($_POST['medications'] ?? '') ?></textarea>
          </div>

          <div class="form-group">
            <label><i class="fas fa-clipboard-list mr-1"></i>Instructions</label>
            <textarea name="instructions" class="form-control" rows="3"
              placeholder="Patient instructions, follow-up notes..."><?= htmlspecialchars($_POST['instructions'] ?? '') ?></textarea>
          </div>

          <div class="form-group">
            <label><i class="fas fa-file-pdf mr-1"></i>Attach PDF (optional, max 5MB)</label>
            <input type="file" name="prescription_file" class="form-control-file" accept=".pdf">
          </div>

          <div class="d-flex justify-content-between mt-3">
            <a href="<?= APP_URL ?>/doctor/appointments.php" class="btn btn-secondary">
              <i class="fas fa-arrow-left mr-1"></i>Back
            </a>
            <button type="submit" class="btn btn-success">
              <i class="fas fa-save mr-1"></i>Save Prescription & Complete
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../shared/footer.php'; ?>
