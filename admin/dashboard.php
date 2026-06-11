<?php
require_once __DIR__ . '/../bootstrap.php';


$appointments = new AppointmentModel();
$users        = new UserModel();
$doctors      = new DoctorModel();
$prescs       = new PrescriptionModel();

$stats = [
    'appointments'      => $appointments->countByStatus(),
    'users'             => $users->countByRole(),
    'chart'             => $appointments->getStats('month'),
    'doctorsCount'      => $doctors->count(),
    'prescriptionsCount'=> $prescs->count(),
];
$recentAppointments = $appointments->getAll();

include __DIR__ . '/../views/admin/dashboard.php';