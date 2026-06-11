<?php
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/UserModel.php';

class AuthController {
    private UserModel $users;

    public function __construct() {
        Auth::init();
        $this->users = new UserModel();
    }

    public function showLogin(): void {
        if (Auth::check()) {
            $this->redirectByRole(Auth::role());
        }
        include __DIR__ . '/../views/shared/login.php';
    }

    public function handleLogin(): void {
        Auth::init();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . APP_URL . '/index.php');
            exit;
        }
        Auth::verifyCsrf();
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $errors   = [];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email format.';
        if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';

        if (!$errors) {
            $user = $this->users->findByEmail($email);
            if ($user && $this->users->verifyPassword($password, $user['password'])) {
                Auth::login($user);
                $this->redirectByRole($user['role']);
            } else {
                $errors[] = 'Invalid email or password.';
            }
        }
        $loginError = implode(' ', $errors);
        include __DIR__ . '/../views/shared/login.php';
    }

    public function handleLogout(): void {
        Auth::init();
        Auth::logout();
        header('Location: ' . APP_URL . '/index.php');
        exit;
    }

    public function showRegister(): void {
        if (Auth::check()) $this->redirectByRole(Auth::role());
        include __DIR__ . '/../views/shared/register.php';
    }

    public function handleRegister(): void {
        Auth::init();
        Auth::verifyCsrf();
        $name     = trim($_POST['name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $phone    = trim($_POST['phone'] ?? '');
        $errors   = [];

        if (strlen($name) < 2) $errors[] = 'Name too short.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email.';
        if (strlen($password) < 8) $errors[] = 'Password min 8 characters.';
        if ($this->users->findByEmail($email)) $errors[] = 'Email already registered.';

        if (!$errors) {
            $id = $this->users->create(['name'=>$name,'email'=>$email,'password'=>$password,'role'=>'patient','phone'=>$phone]);
            $user = $this->users->findById($id);
            Auth::login($user);
            header('Location: ' . APP_URL . '/patient/dashboard.php');
            exit;
        }
        $regError = implode(' ', $errors);
        include __DIR__ . '/../views/shared/register.php';
    }

    private function redirectByRole(string $role): void {
        $map = [
            'admin'   => APP_URL . '/admin/dashboard.php',
            'doctor'  => APP_URL . '/doctor/dashboard.php',
            'patient' => APP_URL . '/patient/dashboard.php',
        ];
        header('Location: ' . ($map[$role] ?? APP_URL . '/index.php'));
        exit;
    }
}
