<li class="nav-item">
  <a href="<?= APP_URL ?>/doctor/dashboard.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':'' ?>">
    <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
  </a>
</li>
<li class="nav-item">
  <a href="<?= APP_URL ?>/doctor/appointments.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='appointments.php'?'active':'' ?>">
    <i class="nav-icon fas fa-calendar-check"></i><p>Appointments</p>
  </a>
</li>
<li class="nav-item">
  <a href="<?= APP_URL ?>/doctor/prescriptions.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='prescriptions.php'?'active':'' ?>">
    <i class="nav-icon fas fa-prescription-bottle-alt"></i><p>Prescriptions</p>
  </a>
</li>
