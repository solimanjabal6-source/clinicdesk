<?php
require_once __DIR__ . '/../bootstrap.php';
Auth::init();
Auth::requireRole('patient');

$prescModel    = new PrescriptionModel();
$prescriptions = $prescModel->getByPatient(Auth::id());
include __DIR__ . '/../views/patient/prescriptions.php';
