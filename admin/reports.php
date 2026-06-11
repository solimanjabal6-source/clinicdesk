<?php
require_once __DIR__ . '/../bootstrap.php';
Auth::init();
Auth::requireRole('admin');

$apptModel  = new AppointmentModel();
$userModel  = new UserModel();
$docModel   = new DoctorModel();
$prescModel = new PrescriptionModel();

$chartData   = $apptModel->getStats('month');
$statusStats = $apptModel->countByStatus();
$userStats   = $userModel->countByRole();
$prescCount  = $prescModel->count();
$docCount    = $docModel->count();

$sm              = array_column($statusStats, 'total', 'status');
$totalAppts      = array_sum(array_column($statusStats, 'total'));
$completedAppts  = $sm['completed'] ?? 0;

include __DIR__ . '/../views/admin/reports.php';
