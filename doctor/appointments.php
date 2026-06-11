<?php
require_once __DIR__ . '/../bootstrap.php';
$action = $_GET['action'] ?? '';
$ctrl   = new AppointmentController();
if ($action === 'update') $ctrl->updateStatus();
else $ctrl->listForDoctor();
