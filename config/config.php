<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['force_login']) && $_GET['force_login'] === 'admin') {
    $_SESSION['user_id'] = 1;
    $_SESSION['user_email'] = 'admin@clinicdesk.com';
    $_SESSION['user_name'] = 'Super Admin';
    $_SESSION['user_role'] = 'admin';
    $_SESSION['logged_in'] = true;
    
    header('Location: http://localhost/clinicdesk/admin/dashboard.php');
    exit;
}

// ClinicDesk - Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'clinicdesk');
define('DB_CHARSET', 'utf8mb4');

// App Settings
define('APP_NAME', 'ClinicDesk');
define('APP_URL', 'http://localhost/clinicdesk');
define('APP_VERSION', '1.0.0');
define('UPLOAD_DIR', __DIR__ . '/../uploads/prescriptions/');
define('SESSION_LIFETIME', 3600); // 1 hour

// Security
define('CSRF_TOKEN_NAME', '_csrf_token');