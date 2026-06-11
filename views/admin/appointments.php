<?php
$pageTitle = 'Appointments';
include __DIR__ . '/../shared/header.php';
$statusMap = array_column($stats, 'total', 'status');
?>

<!-- Filter Bar -->
<div class="card card-outline card-primary mb-3">
  <div class="card-body">
    <form method="GET" class="form-inline">
      <div class="form-group mr-3">
        <label class="mr-2">Status:</label>
        <select name="status" class="form-control form-control-sm">
          <option value="">All</option>
          <?php foreach(['pending','confirmed','completed','cancelled'] as $s): ?>
            <option value="<?= $s ?>" <?= ($_GET['status']??'')===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group mr-3">
        <label class="mr-2">Date:</label>
        <input type="date" name="date" class="form-control form-control-sm" value="<?= htmlspecialchars($_GET['date']??'') ?>">
      </div>
      <button type="submit" class="btn btn-sm btn-primary mr-2"><i class="fas fa-search mr-1"></i>Filter</button>
      <a href="<?= APP_URL ?>/admin/appointments.php" class="btn btn-sm btn-secondary">Reset</a>
    </form>
  </div>
</div>

<!-- Status Summary -->
<div class="row mb-3">
  <?php foreach(['pending'=>'warning','confirmed'=>'info','completed'=>'success','cancelled'=>'danger'] as $s=>$c): ?>
  <div class="col-md-3">
    <div class="info-box">
      <span class="info-box-icon bg-<?= $c ?>"><i class="fas fa-calendar"></i></span>
      <div class="info-box-content">
        <span class="info-box-text"><?= ucfirst($s) ?></span>
        <span class="info-box-number"><?= $statusMap[$s] ?? 0 ?></span>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Appointments Table -->
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h3 class="card-title">All Appointments (<?= count($appointments) ?>)</h3>
    <a href="<?= APP_URL ?>/admin/appointments.php?export=csv" class="btn btn-sm btn-success">
      <i class="fas fa-file-csv mr-1"></i>Export CSV
    </a>
  </div>
  <div class="card-body p-0">
    <table class="table table-hover table-sm">
      <thead class="thead-light">
        <tr><th>#</th><th>Patient</th><th>Doctor</th><th>Specialization</th><th>Date</th><th>Time</th><th>Status</th><th>Actions</th></tr>
      </thead>
      <tbody>
      <?php foreach($appointments as $a): ?>
        <tr>
          <td><?= $a['id'] ?></td>
          <td><?= htmlspecialchars($a['patient_name']) ?></td>
          <td><?= htmlspecialchars($a['doctor_name']) ?></td>
          <td><small><?= htmlspecialchars($a['specialization']) ?></small></td>
          <td><?= $a['appointment_date'] ?></td>
          <td><?= substr($a['appointment_time'],0,5) ?></td>
          <td><span class="badge badge-status-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></span></td>
          <td>
            <?php if($a['status']==='pending'): ?>
            <form method="POST" action="<?= APP_URL ?>/admin/appointments.php?action=update" class="d-inline">
              <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= Auth::csrfToken() ?>">
              <input type="hidden" name="id" value="<?= $a['id'] ?>">
              <input type="hidden" name="status" value="confirmed">
              <button class="btn btn-xs btn-info" title="Confirm"><i class="fas fa-check"></i></button>
            </form>
            <form method="POST" action="<?= APP_URL ?>/admin/appointments.php?action=update" class="d-inline">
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
        <tr><td colspan="8" class="text-center text-muted py-3">No appointments found.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/../shared/footer.php'; ?>
