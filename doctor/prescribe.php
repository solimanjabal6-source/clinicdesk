<?php
require_once __DIR__ . '/../bootstrap.php';
Auth::init();
Auth::requireRole('doctor');

$action = $_GET['action'] ?? '';
$ctrl   = new PrescriptionController();

if ($action === 'create') {
    $ctrl->create();
} else {
    // Show form
    $appointmentId = (int)($_GET['appointment_id'] ?? 0);
    $apptModel  = new AppointmentModel();
    $doctorModel = new DoctorModel();
    $appointment = $apptModel->findById($appointmentId);
    $doctor      = $doctorModel->findByUserId(Auth::id());

    if (!$appointment || !$doctor || $appointment['doctor_id'] != $doctor['id']) {
        http_response_code(403); die('Unauthorized.');
    }
    if ($appointment['status'] !== 'confirmed') {
        die('Appointment must be confirmed before prescribing.');
    }
    include __DIR__ . '/../views/doctor/create_prescription.php';
}
