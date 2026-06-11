<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - ClinicDesk</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body { background: linear-gradient(135deg, #1e7e6e 0%, #155f52 100%); min-height:100vh; }
    .reg-card { border-radius:15px; box-shadow:0 20px 60px rgba(0,0,0,0.3); }
    .btn-reg { background:#1e7e6e; border-color:#1e7e6e; }
    .btn-reg:hover { background:#155f52; }
  </style>
</head>
<body class="d-flex align-items-center justify-content-center py-4">
<div class="card reg-card" style="width:460px">
  <div class="card-body p-5">
    <div class="text-center mb-4">
      <i class="fas fa-user-plus fa-2x text-success mb-2"></i>
      <h4 class="font-weight-bold">Create Patient Account</h4>
    </div>
    <?php if (!empty($regError)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($regError) ?></div>
    <?php endif; ?>
    <form method="POST" action="<?= APP_URL ?>/register.php?action=register">
      <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= Auth::csrfToken() ?>">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
      </div>
      <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Password <small class="text-muted">(min 8 chars)</small></label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-reg btn-block text-white">
        <i class="fas fa-user-plus mr-2"></i>Register
      </button>
    </form>
    <div class="text-center mt-3">
      <small>Already have an account? <a href="<?= APP_URL ?>/index.php">Login</a></small>
    </div>
  </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
