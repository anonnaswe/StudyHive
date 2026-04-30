<?php
class AuthController {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $user = User::findByEmail($email);
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user'] = ['id'=>$user['id'], 'name'=>$user['name'], 'email'=>$user['email'], 'role'=>$user['role']];
                redirect('dashboard');
            }
            flash('error', 'Invalid email or password.');
        }
        require __DIR__ . '/../views/auth/login.php';
    }
    public function signup() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $role = $_POST['role'] ?? 'student';
            if (!$name || !$email || strlen($password) < 6) {
                flash('error', 'Please fill all fields. Password must be at least 6 characters.');
            } elseif (User::findByEmail($email)) {
                flash('error', 'Email already exists.');
            } else {
                User::create($name, $email, $password, in_array($role, ['student','teacher']) ? $role : 'student');
                flash('success', 'Account created. Please login.');
                redirect('login');
            }
        }
        require __DIR__ . '/../views/auth/signup.php';
    }
    public function logout() { session_destroy(); header('Location: ' . BASE_URL . '/index.php'); exit; }
}
