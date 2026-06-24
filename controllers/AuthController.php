<?php
class AuthController extends Controller {
    public function register() {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $firstName = trim($_POST['first_name'] ?? '');
            $lastName = trim($_POST['last_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            $acceptedTerms = isset($_POST['terms']);

            if ($firstName === '' || $lastName === '' || $email === '' || $password === '' || $confirmPassword === '') {
                $error = 'Please fill in all required fields.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Please enter a valid email address.';
            } elseif (strlen($password) < 8) {
                $error = 'Password must contain at least 8 characters.';
            } elseif ($password !== $confirmPassword) {
                $error = 'Passwords do not match.';
            } elseif (!$acceptedTerms) {
                $error = 'Please accept the terms and privacy policy.';
            } else {
                try {
                    $userModel = new User();
                    $user = $userModel->create($firstName, $lastName, $email, $phone, $password);
                    $_SESSION['user'] = strtolower($email);
                    $_SESSION['user_name'] = trim(($user['first_name'] ?? $firstName) . ' ' . ($user['last_name'] ?? $lastName));
                    redirect('dashboard');
                } catch (Exception $e) {
                    if ($e->getMessage() === 'This email is already registered. Please login instead.') {
                        $error = 'This email is already registered. Please login instead.';
                    } else {
                        $error = 'Database error: ' . $e->getMessage();
                    }
                }
            }
        }
        $this->render('auth/register', ['title' => 'Create Account', 'error' => $error]);
    }

    public function login() {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            try {
                $userModel = new User();
                $user = $userModel->findByEmail($email);
                if ($user && password_verify($password, $user['password'])) {
                    $_SESSION['user'] = $user['email'] ?: $user['username'];
                    $_SESSION['user_name'] = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) ?: ($_SESSION['user']);
                    redirect('dashboard');
                } else {
                    $error = 'Wrong email or password.';
                }
            } catch (Exception $e) {
                $error = 'Database error: ' . $e->getMessage();
            }
        }
        $this->render('auth/login', ['title' => 'Login', 'error' => $error]);
    }

    public function logout() {
        session_destroy();
        redirect('home');
    }
}
