<?php
require_once __DIR__ . '/../models/UserModel.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function register() {
        header('Content-Type: application/json');
        
        $name     = trim($_POST['name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role     = $_POST['role'] ?? 'reader';

        if (empty($name) || empty($email) || strlen($password) < 8) {
            echo json_encode(['success' => false, 'error' => 'Password must be at least 8 characters long.']);
            exit;
        }

        $existingUser = $this->userModel->findByEmail($email);
        if ($existingUser) {
            echo json_encode(['success' => false, 'error' => 'This email address is already registered. Try logging in or use a different email.']);
            exit;
        }

        $passHash = password_hash($password, PASSWORD_BCRYPT);
        $pending  = ($role === 'author') ? 1 : 0;
        
        $actualRole = 'reader'; 

        try {
            $this->userModel->create($name, $email, $passHash, $actualRole, $pending);
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => 'An error occurred during registration save.']);
        }
        exit;
    }

    public function login() {
        header('Content-Type: application/json');
        
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']) && $_POST['remember'] === '1';

        $user = $this->userModel->findByEmail($email);
        
        if ($user && password_verify($password, $user['password_hash'])) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role']    = $user['role'];
            $_SESSION['name']    = $user['name'];

            if ($remember) {
                $token = bin2hex(random_bytes(16));
                $this->userModel->saveRememberToken($user['id'], $token);
                setcookie('remember_token', $token, time() + (86400 * 30), "/", "", false, true);
            }

            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Invalid email credentials or wrong password.']);
        }
        exit;
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (isset($_SESSION['user_id'])) {
            $this->userModel->clearToken($_SESSION['user_id']);
        }

        $_SESSION = [];
        session_destroy();

        if (isset($_COOKIE['remember_token'])) {
            setcookie('remember_token', '', time() - 3600, '/');
        }

        header('Location: ../views/auth/auth.php');
        exit;
    }
}

$action = $_GET['action'] ?? '';
$authController = new AuthController();

if ($action === 'register') {
    $authController->register();
} elseif ($action === 'login') {
    $authController->login();
} elseif ($action === 'logout') {
    $authController->logout();
} else {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Invalid router endpoint action.']);
    exit;
}