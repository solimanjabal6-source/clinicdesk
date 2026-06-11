<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - ClinicDesk</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body { background: linear-gradient(135deg, #1e7e6e 0%, #155f52 100%); min-height:100vh; }
    .login-card { border-radius:15px; box-shadow:0 20px 60px rgba(0,0,0,0.3); }
    .login-logo { font-size:2rem; font-weight:700; color:#1e7e6e; }
    .btn-login { background:#1e7e6e; border-color:#1e7e6e; padding:10px 30px; font-size:1rem; }
    .btn-login:hover { background:#155f52; }
  </style>
</head>
<body class="d-flex align-items-center justify-content-center">
<div class="card login-card" style="width:420px">
  <div class="card-body p-5">
    <div class="text-center mb-4">
      <i class="fas fa-clinic-medical fa-3x text-success mb-2"></i>
      <div class="login-logo">ClinicDesk</div>
      <p class="text-muted small">Clinic Management System</p>
    </div>

    <?php if (!empty($loginError)): ?>
      <div class="alert alert-danger alert-dismissible">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <i class="fas fa-exclamation-circle mr-1"></i><?= htmlspecialchars($loginError) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="<?= APP_URL ?>/index.php?action=login">
      <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= Auth::csrfToken() ?>">
      <div class="form-group">
        <label>Email Address</label>
        <div class="input-group">
          <input type="email" name="email" class="form-control" placeholder="doctor@clinic.com"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
          <div class="input-group-append"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
        </div>
      </div>
      <div class="form-group">
        <label>Password</label>
        <div class="input-group">
          <input type="password" name="password" id="pwField" class="form-control" placeholder="••••••••" required>
          <div class="input-group-append">
            <button type="button" class="btn btn-outline-secondary" onclick="togglePw()"><i class="fas fa-eye" id="eyeIcon"></i></button>
          </div>
        </div>
      </div>
      <button type="submit" class="btn btn-login btn-block text-white mt-3">
        <i class="fas fa-sign-in-alt mr-2"></i>Sign In
      </button>
    </form>
    <hr>
    <div class="text-center">
      <small class="text-muted">New patient? <a href="<?= APP_URL ?>/register.php">Create account</a></small>
    </div>
   
  </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePw() {
  var f = document.getElementById('pwField');
  var i = document.getElementById('eyeIcon');
  f.type = f.type === 'password' ? 'text' : 'password';
  i.className = f.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
}
</script>
</body>
</html>
