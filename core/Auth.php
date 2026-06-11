<?php
class Auth {
    public static function init(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => SESSION_LIFETIME,
                'httponly' => true,
                'samesite' => 'Strict',
            ]);
            session_start();
        }
    }

    public static function login(array $user): void {
        session_regenerate_id(true);
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_email']= $user['email'];
        $_SESSION['logged_in'] = true;
    }

    public static function logout(): void {
        $_SESSION = [];
        session_destroy();
    }

    public static function check(): bool {
        return !empty($_SESSION['logged_in']);
    }

    public static function requireLogin(): void {
        if (!self::check()) {
            header('Location: ' . APP_URL . '/index.php');
            exit;
        }
    }

    public static function requireRole(string ...$roles): void {
        self::requireLogin();
        if (!in_array($_SESSION['user_role'], $roles)) {
            http_response_code(403);
            include __DIR__ . '/../views/shared/403.php';
            exit;
        }
    }

    public static function id(): int    { return (int)($_SESSION['user_id'] ?? 0); }
    public static function name(): string { return $_SESSION['user_name'] ?? ''; }
    public static function role(): string { return $_SESSION['user_role'] ?? ''; }
    public static function email(): string { return $_SESSION['user_email'] ?? ''; }

    public static function csrfToken(): string {
        if (empty($_SESSION[CSRF_TOKEN_NAME])) {
            $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
        }
        return $_SESSION[CSRF_TOKEN_NAME];
    }

    public static function verifyCsrf(): void {
        $token = $_POST[CSRF_TOKEN_NAME] ?? '';
        if (!hash_equals($_SESSION[CSRF_TOKEN_NAME] ?? '', $token)) {
            http_response_code(403);
            die('CSRF token mismatch.');
        }
    }
}
