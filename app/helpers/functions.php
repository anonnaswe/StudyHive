<?php
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirect($page) { header('Location: ' . BASE_URL . '/index.php?page=' . $page); exit; }
function isLoggedIn() { return isset($_SESSION['user']); }
function currentUser() { return $_SESSION['user'] ?? null; }
function requireLogin() { if (!isLoggedIn()) redirect('login'); }
function requireRole($role) { requireLogin(); if (currentUser()['role'] !== $role) redirect('dashboard'); }
function flash($key, $message = null) {
    if ($message !== null) { $_SESSION['flash'][$key] = $message; return; }
    if (isset($_SESSION['flash'][$key])) { $m = $_SESSION['flash'][$key]; unset($_SESSION['flash'][$key]); return $m; }
    return null;
}
function active($page) { return ($_GET['page'] ?? 'home') === $page ? 'active fw-semibold' : ''; }
