<?php
require_once __DIR__ . '/../bootstrap.php';
Auth::init();
Auth::requireRole('admin');

$userModel = new UserModel();
$action    = $_GET['action'] ?? '';

if ($action === 'toggle' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::verifyCsrf();
    $userId = (int)($_POST['user_id'] ?? 0);
    $status = (int)($_POST['status'] ?? 0);
    $userModel->update($userId, ['is_active' => $status]);
    header('Location: ' . APP_URL . '/admin/patients.php');
    exit;
}

$patients = $userModel->getAll('patient');
include __DIR__ . '/../views/admin/patients.php';
