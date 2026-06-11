<?php
require_once __DIR__ . '/../bootstrap.php';
Auth::init();
Auth::requireRole('patient');

$apptModel  = new AppointmentModel();
$prescModel = new PrescriptionModel();

$appointments = $apptModel->getAll(['patient_id' => Auth::id()]);
$sm           = array_column($apptModel->countByStatus(), 'total', 'status');

$stats = [
    'total'         => count($appointments),
    'pending'       => $sm['pending'] ?? 0,
    'completed'     => $sm['completed'] ?? 0,
    'prescriptions' => count($prescModel->getByPatient(Auth::id())),
];

include __DIR__ . '/../views/patient/dashboard.php';
