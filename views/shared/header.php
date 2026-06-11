<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? APP_NAME) ?></title>
  <!-- AdminLTE & Bootstrap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700">
  <link rel="stylesheet" href="<?= APP_URL ?>/public/assets/css/custom.css">
  <style>
    :root { --brand: #1e7e6e; --brand-dark: #155f52; }
    .brand-link, .main-header { background: var(--brand) !important; }
    .nav-sidebar .nav-link.active { background: var(--brand-dark) !important; }
    .badge-status-pending   { background:#ffc107;color:#000; }
    .badge-status-confirmed { background:#17a2b8;color:#fff; }
    .badge-status-completed { background:#28a745;color:#fff; }
    .badge-status-cancelled { background:#dc3545;color:#fff; }
    .card { border-radius:10px; }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-dark">
  <ul class="navbar-nav">
    <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li>
  </ul>
  <ul class="navbar-nav ml-auto">
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">
        <i class="fas fa-user-circle mr-1"></i><?= htmlspecialchars(Auth::name()) ?>
      </a>
      <div class="dropdown-menu dropdown-menu-right">
        <a class="dropdown-item" href="<?= APP_URL ?>/logout.php"><i class="fas fa-sign-out-alt mr-2"></i>Logout</a>
      </div>
    </li>
  </ul>
</nav>

<!-- Sidebar -->
<aside class="main-sidebar sidebar-dark-primary elevation-4" style="background:var(--brand-dark)">
  <a href="<?= APP_URL ?>" class="brand-link text-center">
    <i class="fas fa-clinic-medical brand-image mr-2"></i>
    <span class="brand-text font-weight-bold"><?= APP_NAME ?></span>
  </a>
  <div class="sidebar">
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image"><i class="fas fa-user-circle fa-2x text-white"></i></div>
      <div class="info">
        <a href="#" class="d-block text-white"><?= htmlspecialchars(Auth::name()) ?></a>
        <span class="badge badge-light text-capitalize"><?= Auth::role() ?></span>
      </div>
    </div>
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
        <?php include __DIR__ . '/sidebar_' . Auth::role() . '.php'; ?>
      </ul>
    </nav>
  </div>
</aside>

<!-- Content Wrapper -->
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1 class="m-0"><?= htmlspecialchars($pageTitle ?? '') ?></h1></div>
      </div>
    </div>
  </div>
  <div class="content">
    <div class="container-fluid">
