<?php
require_once __DIR__ . '/../bootstrap.php';
Auth::init();
Auth::requireRole('admin');

$userModel   = new UserModel();
$doctorModel = new DoctorModel();
$action = $_GET['action'] ?? '';
$formError = '';

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::verifyCsrf();
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $phone    = trim($_POST['phone'] ?? '');
    $specId   = (int)($_POST['specialization_id'] ?? 0);
    $license  = trim($_POST['license_number'] ?? '');
    $fee      = (float)($_POST['consultation_fee'] ?? 0);
    $errors   = [];
    if (strlen($name) < 2)  $errors[] = 'Name too short.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email.';
    if (strlen($password) < 8) $errors[] = 'Password min 8 chars.';
    if ($userModel->findByEmail($email)) $errors[] = 'Email already exists.';
    if (!$errors) {
        $userId = $userModel->create(['name'=>$name,'email'=>$email,'password'=>$password,'role'=>'doctor','phone'=>$phone]);
        $doctorModel->create($userId, ['specialization_id'=>$specId,'license_number'=>$license,'consultation_fee'=>$fee]);
        header('Location: ' . APP_URL . '/admin/doctors.php?added=1');
        exit;
    }
    $formError = implode(' ', $errors);
} elseif ($action === 'toggle' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::verifyCsrf();
    $userId = (int)($_POST['user_id'] ?? 0);
    $status = (int)($_POST['status'] ?? 0);
    $userModel->update($userId, ['is_active' => $status]);
    header('Location: ' . APP_URL . '/admin/doctors.php');
    exit;
}

$doctors = $doctorModel->getAll();
$specializations = $doctorModel->getSpecializations();
include __DIR__ . '/../views/admin/doctors.php';
