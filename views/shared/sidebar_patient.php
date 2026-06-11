<li class="nav-item">
  <a href="<?= APP_URL ?>/patient/dashboard.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':'' ?>">
    <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
  </a>
</li>
<li class="nav-item">
  <a href="<?= APP_URL ?>/patient/book_appointment.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='book_appointment.php'?'active':'' ?>">
    <i class="nav-icon fas fa-calendar-plus"></i><p>Book Appointment</p>
  </a>
</li>
<li class="nav-item">
  <a href="<?= APP_URL ?>/patient/appointments.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='appointments.php'?'active':'' ?>">
    <i class="nav-icon fas fa-calendar-check"></i><p>My Appointments</p>
  </a>
</li>
<li class="nav-item">
  <a href="<?= APP_URL ?>/patient/prescriptions.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='prescriptions.php'?'active':'' ?>">
    <i class="nav-icon fas fa-file-medical"></i><p>Prescriptions</p>
  </a>
</li>
