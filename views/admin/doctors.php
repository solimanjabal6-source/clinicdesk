<?php
$pageTitle = 'Manage Doctors';
include __DIR__ . '/../shared/header.php';
?>

<?php if(!empty($_GET['added'])): ?>
  <div class="alert alert-success alert-dismissible"><button class="close" data-dismiss="alert">&times;</button>Doctor added successfully!</div>
<?php endif; ?>

<div class="row">
  <div class="col-md-8">
    <div class="card">
      <div class="card-header"><h3 class="card-title"><i class="fas fa-user-md mr-2"></i>All Doctors (<?= count($doctors) ?>)</h3></div>
      <div class="card-body p-0">
        <table class="table table-hover">
          <thead class="thead-light"><tr><th>Name</th><th>Email</th><th>Specialization</th><th>Fee</th><th>Status</th><th>Actions</th></tr></thead>
          <tbody>
          <?php foreach($doctors as $d): ?>
            <tr>
              <td><?= htmlspecialchars($d['name']) ?></td>
              <td><small><?= htmlspecialchars($d['email']) ?></small></td>
              <td><?= htmlspecialchars($d['specialization']) ?></td>
              <td>$<?= number_format($d['consultation_fee'],2) ?></td>
              <td><span class="badge badge-<?= $d['is_active']?'success':'secondary' ?>"><?= $d['is_active']?'Active':'Inactive' ?></span></td>
              <td>
                <form method="POST" action="<?= APP_URL ?>/admin/doctors.php?action=toggle" class="d-inline">
                  <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= Auth::csrfToken() ?>">
                  <input type="hidden" name="user_id" value="<?= $d['user_id'] ?>">
                  <input type="hidden" name="status" value="<?= $d['is_active']?0:1 ?>">
                  <button class="btn btn-xs btn-<?= $d['is_active']?'warning':'success' ?>">
                    <?= $d['is_active']?'Deactivate':'Activate' ?>
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Add Doctor Form -->
  <div class="col-md-4">
    <div class="card card-primary">
      <div class="card-header"><h3 class="card-title">Add New Doctor</h3></div>
      <div class="card-body">
        <?php if(!empty($formError)): ?>
          <div class="alert alert-danger small"><?= htmlspecialchars($formError) ?></div>
        <?php endif; ?>
        <form method="POST" action="<?= APP_URL ?>/admin/doctors.php?action=add">
          <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= Auth::csrfToken() ?>">
          <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" class="form-control form-control-sm" required>
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control form-control-sm" required>
          </div>
          <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control form-control-sm" required>
          </div>
          <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control form-control-sm">
          </div>
          <div class="form-group">
            <label>Specialization</label>
            <select name="specialization_id" class="form-control form-control-sm" required>
              <?php foreach($specializations as $s): ?>
                <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>License No.</label>
            <input type="text" name="license_number" class="form-control form-control-sm">
          </div>
          <div class="form-group">
            <label>Consultation Fee ($)</label>
            <input type="number" name="consultation_fee" class="form-control form-control-sm" value="0" min="0" step="0.01">
          </div>
          <button type="submit" class="btn btn-primary btn-block btn-sm">
            <i class="fas fa-plus mr-1"></i>Add Doctor
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../shared/footer.php'; ?>
