<?php
require_once __DIR__ . '/../bootstrap.php';
$action = $_GET['action'] ?? '';
$ctrl = new AppointmentController();

if ($action === 'update') {
    $ctrl->updateStatus();
} elseif (isset($_GET['export']) && $_GET['export'] === 'csv') {
    $ctrl->exportCsv();
} else {
    $ctrl->listAll();
}
