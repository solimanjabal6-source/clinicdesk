<?php
$pageTitle = 'Book Appointment';
include __DIR__ . '/../shared/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card card-success">
      <div class="card-header"><h3 class="card-title"><i class="fas fa-calendar-plus mr-2"></i>Book New Appointment</h3></div>
      <div class="card-body">
        <?php if(!empty($bookError)): ?>
          <div class="alert alert-danger alert-dismissible">
            <button class="close" data-dismiss="alert">&times;</button>
            <?= htmlspecialchars($bookError) ?>
          </div>
        <?php endif; ?>
        <form method="POST" action="<?= APP_URL ?>/patient/book_appointment.php?action=book">
          <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= Auth::csrfToken() ?>">

          <div class="form-group">
            <label><i class="fas fa-user-md mr-1"></i>Select Doctor <span class="text-danger">*</span></label>
            <select name="doctor_id" id="doctorSelect" class="form-control" required onchange="showDoctorInfo(this)">
              <option value="">-- Choose a Doctor --</option>
              <?php foreach($doctors as $d): ?>
                <option value="<?= $d['id'] ?>"
                  data-spec="<?= htmlspecialchars($d['specialization']) ?>"
                  data-fee="<?= $d['consultation_fee'] ?>"
                  data-days="<?= htmlspecialchars($d['available_days']) ?>"
                  data-start="<?= $d['start_time'] ?>"
                  data-end="<?= $d['end_time'] ?>"
                  <?= ($_POST['doctor_id']??'')==$d['id']?'selected':'' ?>>
                  Dr. <?= htmlspecialchars($d['name']) ?> - <?= htmlspecialchars($d['specialization']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div id="doctorInfo" class="callout callout-success" style="display:none">
            <small>
              <strong>Specialization:</strong> <span id="dSpec"></span> |
              <strong>Fee:</strong> $<span id="dFee"></span> |
              <strong>Available:</strong> <span id="dDays"></span>
            </small>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label><i class="fas fa-calendar mr-1"></i>Date <span class="text-danger">*</span></label>
                <input type="date" name="appointment_date" class="form-control"
                  min="<?= date('Y-m-d') ?>"
                  value="<?= htmlspecialchars($_POST['appointment_date'] ?? '') ?>" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label><i class="fas fa-clock mr-1"></i>Time Slot <span class="text-danger">*</span></label>
                <select name="appointment_time" class="form-control" required>
                  <option value="">-- Select Time --</option>
                  <?php
                  $times = ['09:00','09:30','10:00','10:30','11:00','11:30',
                            '12:00','14:00','14:30','15:00','15:30','16:00','16:30'];
                  foreach($times as $t):
                  ?>
                    <option value="<?= $t ?>:00" <?= ($_POST['appointment_time']??'')==="$t:00"?'selected':'' ?>>
                      <?= date('g:i A', strtotime($t)) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label><i class="fas fa-comment-medical mr-1"></i>Reason for Visit <span class="text-danger">*</span></label>
            <textarea name="reason" class="form-control" rows="3" required
              placeholder="Briefly describe your symptoms or reason for the visit..."><?= htmlspecialchars($_POST['reason'] ?? '') ?></textarea>
          </div>

          <div class="d-flex justify-content-between mt-3">
            <a href="<?= APP_URL ?>/patient/dashboard.php" class="btn btn-secondary">
              <i class="fas fa-arrow-left mr-1"></i>Back
            </a>
            <button type="submit" class="btn btn-success">
              <i class="fas fa-calendar-check mr-1"></i>Confirm Booking
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php
$extraJs = '<script>
function showDoctorInfo(sel) {
  var opt = sel.options[sel.selectedIndex];
  if (opt.value) {
    document.getElementById("dSpec").textContent  = opt.dataset.spec;
    document.getElementById("dFee").textContent   = parseFloat(opt.dataset.fee).toFixed(2);
    document.getElementById("dDays").textContent  = opt.dataset.days;
    document.getElementById("doctorInfo").style.display = "block";
  } else {
    document.getElementById("doctorInfo").style.display = "none";
  }
}
// Restore on page load if doctor was pre-selected
window.onload = function() {
  var sel = document.getElementById("doctorSelect");
  if (sel.value) showDoctorInfo(sel);
};
</script>';
include __DIR__ . '/../shared/footer.php';
