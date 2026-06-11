<?php
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../models/DoctorModel.php';

class AppointmentController {
    private AppointmentModel $appointments;
    private DoctorModel $doctors;

    public function __construct() {
        Auth::init();
        Auth::requireLogin();
        $this->appointments = new AppointmentModel();
        $this->doctors = new DoctorModel();
    }

    public function listAll(): void {
        Auth::requireRole('admin');
        $status = $_GET['status'] ?? '';
        $date   = $_GET['date'] ?? '';
        $appointments = $this->appointments->getAll(['status' => $status, 'date' => $date]);
        $stats = $this->appointments->countByStatus();
        include __DIR__ . '/../views/admin/appointments.php';
    }

    public function listForDoctor(): void {
        Auth::requireRole('doctor');
        $doctor = (new DoctorModel())->findByUserId(Auth::id());
        if (!$doctor) { die('Doctor profile not found.'); }
        $status = $_GET['status'] ?? '';
        $date   = $_GET['date'] ?? '';
        $appointments = $this->appointments->getAll(['doctor_id' => $doctor['id'], 'status' => $status, 'date' => $date]);
        include __DIR__ . '/../views/doctor/appointments.php';
    }

    public function listForPatient(): void {
        Auth::requireRole('patient');
        $appointments = $this->appointments->getAll(['patient_id' => Auth::id()]);
        include __DIR__ . '/../views/patient/appointments.php';
    }

    public function showBooking(): void {
        Auth::requireRole('patient');
        $doctors = $this->doctors->getAll();
        include __DIR__ . '/../views/patient/book_appointment.php';
    }

    public function book(): void {
        Auth::requireRole('patient');
        Auth::verifyCsrf();
        $doctorId = (int)($_POST['doctor_id'] ?? 0);
        $date     = $_POST['appointment_date'] ?? '';
        $time     = $_POST['appointment_time'] ?? '';
        $reason   = trim($_POST['reason'] ?? '');
        $errors   = [];

        if (!$doctorId) $errors[] = 'Please select a doctor.';
        if (!$date || strtotime($date) < strtotime('today')) $errors[] = 'Invalid appointment date.';
        if (!$time) $errors[] = 'Please select a time slot.';
        if (!$reason) $errors[] = 'Please provide a reason.';

        if (!$errors && $this->appointments->isSlotTaken($doctorId, $date, $time)) {
            $errors[] = 'This time slot is already booked. Please choose another.';
        }

        if (!$errors) {
            $this->appointments->create([
                'patient_id' => Auth::id(),
                'doctor_id'  => $doctorId,
                'appointment_date' => $date,
                'appointment_time' => $time,
                'reason' => $reason,
            ]);
            header('Location: ' . APP_URL . '/patient/appointments.php?booked=1');
            exit;
        }
        $bookError = implode(' ', $errors);
        $doctors = $this->doctors->getAll();
        include __DIR__ . '/../views/patient/book_appointment.php';
    }

    public function updateStatus(): void {
        Auth::requireRole('doctor','admin');
        Auth::verifyCsrf();
        $id     = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';
        $notes  = trim($_POST['notes'] ?? '');
        $valid  = ['confirmed','completed','cancelled'];
        if ($id && in_array($status, $valid)) {
            $this->appointments->updateStatus($id, $status, $notes);
        }
        $ref = $_SERVER['HTTP_REFERER'] ?? APP_URL;
        header('Location: ' . $ref);
        exit;
    }

    public function exportCsv(): void {
        Auth::requireRole('admin');
        $appointments = $this->appointments->exportCsv();
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="appointments_' . date('Ymd') . '.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['ID','Patient','Doctor','Specialization','Date','Time','Status','Reason','Notes']);
        foreach ($appointments as $a) {
            fputcsv($out, [$a['id'], $a['patient_name'], $a['doctor_name'], $a['specialization'],
                           $a['appointment_date'], $a['appointment_time'], $a['status'],
                           $a['reason'], $a['notes']]);
        }
        fclose($out);
        exit;
    }
}
