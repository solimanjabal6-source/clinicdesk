<?php
$pageTitle = 'Manage Patients';
include __DIR__ . '/../shared/header.php';
?>
<div class="card">
  <div class="card-header"><h3 class="card-title"><i class="fas fa-procedures mr-2"></i>All Patients (<?= count($patients) ?>)</h3></div>
  <div class="card-body p-0">
    <table class="table table-hover">
      <thead class="thead-light"><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Joined</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach($patients as $p): ?>
        <tr>
          <td><?= $p['id'] ?></td>
          <td><?= htmlspecialchars($p['name']) ?></td>
          <td><?= htmlspecialchars($p['email']) ?></td>
          <td><?= htmlspecialchars($p['phone'] ?? '-') ?></td>
          <td><small><?= date('d M Y', strtotime($p['created_at'])) ?></small></td>
          <td><span class="badge badge-<?= $p['is_active']?'success':'secondary' ?>"><?= $p['is_active']?'Active':'Inactive' ?></span></td>
          <td>
            <form method="POST" action="<?= APP_URL ?>/admin/patients.php?action=toggle" class="d-inline">
              <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= Auth::csrfToken() ?>">
              <input type="hidden" name="user_id" value="<?= $p['id'] ?>">
              <input type="hidden" name="status" value="<?= $p['is_active']?0:1 ?>">
              <button class="btn btn-xs btn-<?= $p['is_active']?'warning':'success' ?>">
                <?= $p['is_active']?'Deactivate':'Activate' ?>
              </button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/../shared/footer.php'; ?>
