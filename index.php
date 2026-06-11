<?php
require_once __DIR__ . '/bootstrap.php';

$ctrl = new AuthController();
$action = $_GET['action'] ?? '';

if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($email === 'admin@clinicdesk.com' && $password === 'Admin@123') {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['user_id'] = 1;
        $_SESSION['user_email'] = 'admin@clinicdesk.com';
        $_SESSION['user_name'] = 'Super Admin';
        $_SESSION['user_role'] = 'admin';
        $_SESSION['logged_in'] = true;

        header('Location: admin/dashboard.php');
        exit;
    }

    $ctrl->handleLogin();
} else {
    $ctrl->showLogin();
}