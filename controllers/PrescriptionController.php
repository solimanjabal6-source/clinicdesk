<?php
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/PrescriptionModel.php';
require_once __DIR__ . '/../models/DoctorModel.php';
require_once __DIR__ . '/../models/AppointmentModel.php';

class PrescriptionController {
    private PrescriptionModel $prescriptions;

    public function __construct() {
        Auth::init();
        Auth::requireLogin();
        $this->prescriptions = new PrescriptionModel();
    }

    public function create(): void {
        Auth::requireRole('doctor');
        Auth::verifyCsrf();
        $appointmentId = (int)($_POST['appointment_id'] ?? 0);
        $diagnosis     = trim($_POST['diagnosis'] ?? '');
        $medications   = trim($_POST['medications'] ?? '');
        $instructions  = trim($_POST['instructions'] ?? '');
        $errors = [];

        if (!$diagnosis) $errors[] = 'Diagnosis is required.';
        if (!$medications) $errors[] = 'Medications are required.';

        $doctor = (new DoctorModel())->findByUserId(Auth::id());
        $appt   = (new AppointmentModel())->findById($appointmentId);

        if (!$doctor || !$appt || $appt['doctor_id'] != $doctor['id']) {
            die('Unauthorized action.');
        }

        $filePath = null;
        if (!empty($_FILES['prescription_file']['name'])) {
            $filePath = $this->uploadFile($_FILES['prescription_file'], $errors);
        }

        if (!$errors) {
            $this->prescriptions->create([
                'appointment_id' => $appointmentId,
                'doctor_id'      => $doctor['id'],
                'patient_id'     => $appt['patient_id'],
                'diagnosis'      => $diagnosis,
                'medications'    => $medications,
                'instructions'   => $instructions,
                'file_path'      => $filePath,
            ]);
            // Mark appointment as completed
            (new AppointmentModel())->updateStatus($appointmentId, 'completed');
            header('Location: ' . APP_URL . '/doctor/appointments.php?prescribed=1');
            exit;
        }
        $prescError = implode(' ', $errors);
        include __DIR__ . '/../views/doctor/create_prescription.php';
    }

    public function download(): void {
        Auth::requireLogin();
        $id = (int)($_GET['id'] ?? 0);
        $prescription = $this->prescriptions->findById($id);
        if (!$prescription) { http_response_code(404); die('Not found.'); }

        // Ownership check
        if (Auth::role() === 'patient' && !$this->prescriptions->ownsFile($id, Auth::id())) {
            http_response_code(403); die('Forbidden.');
        }

        if (empty($prescription['file_path'])) { die('No file attached.'); }
        $path = UPLOAD_DIR . basename($prescription['file_path']);
        if (!file_exists($path)) { die('File not found.'); }

        $mime = mime_content_type($path);
        header("Content-Type: $mime");
        header('Content-Disposition: attachment; filename="prescription_' . $id . '.pdf"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }

    private function uploadFile(array $file, array &$errors): ?string {
        $allowed = ['application/pdf'];
        $maxSize = 5 * 1024 * 1024; // 5MB
        if ($file['error'] !== UPLOAD_ERR_OK) { $errors[] = 'File upload error.'; return null; }
        if (!in_array(mime_content_type($file['tmp_name']), $allowed)) { $errors[] = 'Only PDF files allowed.'; return null; }
        if ($file['size'] > $maxSize) { $errors[] = 'File too large (max 5MB).'; return null; }
        $filename = bin2hex(random_bytes(16)) . '.pdf';
        if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
        if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $filename)) { $errors[] = 'Failed to save file.'; return null; }
        return $filename;
    }
}
