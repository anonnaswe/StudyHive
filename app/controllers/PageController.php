<?php
class PageController {
    public function home() { require __DIR__ . '/../views/home.php'; }
    public function dashboard() { requireLogin(); require __DIR__ . '/../views/dashboard/index.php'; }
    public function profile() {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? ''); $email = trim($_POST['email'] ?? '');
            if ($name && $email) {
                User::updateProfile(currentUser()['id'], $name, $email);
                $_SESSION['user']['name'] = $name; $_SESSION['user']['email'] = $email;
                flash('success', 'Profile updated successfully.');
            }
        }
        require __DIR__ . '/../views/profile/index.php';
    }
    public function adminUsers() {
        requireRole('admin');
        $users = User::all();
        require __DIR__ . '/../views/admin/users.php';
    }
}
