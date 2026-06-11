<?php
$pageTitle = 'My Appointments';
include __DIR__ . '/../shared/header.php';
?>
<?php if(!empty($_GET['prescribed'])): ?>
  <div class="alert alert-success alert-dismissible"><button class="close" data-dismiss="alert">&times;</button>Prescription created successfully!</div>
<?php endif; ?>

<div class="card">
  <div class="card-header d-flex justify-content-between">
    <h3 class="card-title">Appointments (<?= count($appointments) ?>)</h3>
    <form method="GET" class="form-inline">
      <select name="status" class="form-control form-control-sm mr-2">
        <option value="">All Status</option>
        <?php foreach(['pending','confirmed','completed','cancelled'] as $s): ?>
          <option value="<?= $s ?>" <?= ($_GET['status']??'')===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
      </select>
      <input type="date" name="date" class="form-control form-control-sm mr-2" value="<?= htmlspecialchars($_GET['date']??'') ?>">
      <button class="btn btn-sm btn-primary"><i class="fas fa-search"></i></button>
    </form>
  </div>
  <div class="card-body p-0">
    <table class="table table-hover">
      <thead class="thead-light"><tr><th>#</th><th>Patient</th><th>Phone</th><th>Date</th><th>Time</th><th>Reason</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach($appointments as $a): ?>
        <tr>
          <td><?= $a['id'] ?></td>
          <td><?= htmlspecialchars($a['patient_name']) ?></td>
          <td><?= htmlspecialchars($a['patient_phone'] ?? '-') ?></td>
          <td><?= $a['appointment_date'] ?></td>
          <td><?= substr($a['appointment_time'],0,5) ?></td>
          <td><small><?= htmlspecialchars(substr($a['reason'],0,50)) ?>...</small></td>
          <td><span class="badge badge-status-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></span></td>
          <td>
            <?php if($a['status']==='pending'): ?>
            <form method="POST" action="<?= APP_URL ?>/doctor/appointments.php?action=update" class="d-inline">
              <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= Auth::csrfToken() ?>">
              <input type="hidden" name="id" value="<?= $a['id'] ?>">
              <input type="hidden" name="status" value="confirmed">
              <button class="btn btn-xs btn-info" title="Confirm"><i class="fas fa-check"></i> Confirm</button>
            </form>
            <?php elseif($a['status']==='confirmed'): ?>
            <a href="<?= APP_URL ?>/doctor/prescribe.php?appointment_id=<?= $a['id'] ?>" class="btn btn-xs btn-success">
              <i class="fas fa-prescription mr-1"></i>Prescribe
            </a>
            <form method="POST" action="<?= APP_URL ?>/doctor/appointments.php?action=update" class="d-inline">
              <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= Auth::csrfToken() ?>">
              <input type="hidden" name="id" value="<?= $a['id'] ?>">
              <input type="hidden" name="status" value="cancelled">
              <button class="btn btn-xs btn-danger" title="Cancel"><i class="fas fa-times"></i></button>
            </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if(empty($appointments)): ?>
        <tr><td colspan="8" class="text-center py-3 text-muted">No appointments found.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/../shared/footer.php'; ?>
