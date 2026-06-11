<?php
require_once __DIR__ . '/../bootstrap.php';
Auth::init();
Auth::requireRole('doctor');

$doctorModel = new DoctorModel();
$apptModel   = new AppointmentModel();
$prescModel  = new PrescriptionModel();

$doctor = $doctorModel->findByUserId(Auth::id());
if (!$doctor) { die('Doctor profile not found. Please contact admin.'); }

$allAppts   = $apptModel->getAll(['doctor_id' => $doctor['id']]);
$todayAppts = $apptModel->getAll(['doctor_id' => $doctor['id'], 'date' => date('Y-m-d')]);
$sm         = array_column($apptModel->countByStatus(), 'total', 'status');

$stats = [
    'today'         => count($todayAppts),
    'pending'       => $sm['pending'] ?? 0,
    'completed'     => $sm['completed'] ?? 0,
    'prescriptions' => count($prescModel->getByDoctor($doctor['id'])),
];

include __DIR__ . '/../views/doctor/dashboard.php';
