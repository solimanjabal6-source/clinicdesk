<li class="nav-item">
  <a href="<?= APP_URL ?>/admin/dashboard.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':'' ?>">
    <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
  </a>
</li>
<li class="nav-item">
  <a href="<?= APP_URL ?>/admin/doctors.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='doctors.php'?'active':'' ?>">
    <i class="nav-icon fas fa-user-md"></i><p>Doctors</p>
  </a>
</li>
<li class="nav-item">
  <a href="<?= APP_URL ?>/admin/patients.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='patients.php'?'active':'' ?>">
    <i class="nav-icon fas fa-procedures"></i><p>Patients</p>
  </a>
</li>
<li class="nav-item">
  <a href="<?= APP_URL ?>/admin/appointments.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='appointments.php'?'active':'' ?>">
    <i class="nav-icon fas fa-calendar-check"></i><p>Appointments</p>
  </a>
</li>
<li class="nav-item">
  <a href="<?= APP_URL ?>/admin/reports.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='reports.php'?'active':'' ?>">
    <i class="nav-icon fas fa-chart-bar"></i><p>Reports</p>
  </a>
</li>
