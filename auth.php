<?php
require_once __DIR__ . '/common.php';
$role = $_GET['role'] ?? '';
$role = strtolower($role);
$validRoles = ['admin', 'teacher', 'student'];
if (!in_array($role, $validRoles, true)) {
    http_response_code(400);
    echo 'Invalid role.';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $role . '_login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');
if ($username === '' || $password === '') {
    header('Location: ' . $role . '_login.php?error=' . urlencode('Please enter username and password.'));
    exit;
}

$account = findAccount($role, $username);
if (!$account || $account['password'] !== $password) {
    header('Location: ' . $role . '_login.php?error=' . urlencode('Invalid credentials.'));
    exit;
}

$_SESSION['user'] = [
    'role' => $role,
    'username' => $account['username'],
    'name' => $account['name'] ?? $account['username']
];

header('Location: ' . $role . '_dashboard.php');
exit;
