<?php
require_once __DIR__ . '/../bootstrap.php';
Auth::init();
Auth::requireRole('doctor');

$doctorModel  = new DoctorModel();
$prescModel   = new PrescriptionModel();

$doctor       = $doctorModel->findByUserId(Auth::id());
if (!$doctor)  die('Doctor profile not found.');

$prescriptions = $prescModel->getByDoctor($doctor['id']);
include __DIR__ . '/../views/doctor/prescriptions.php';
