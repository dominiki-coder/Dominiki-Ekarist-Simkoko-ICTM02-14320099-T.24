<?php
require_once __DIR__ . '/common.php';
requireLogin('admin');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin_dashboard.php');
    exit;
}
$action = $_POST['action'] ?? '';
$role = $_POST['role'] ?? '';
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');
$name = trim($_POST['name'] ?? '');

if ($action !== 'add' || !in_array($role, ['teacher', 'student'], true) || $username === '' || $password === '' || $name === '') {
    header('Location: admin_dashboard.php?error=' . urlencode('All fields are required.'));
    exit;
}
$accounts = loadAccounts();
foreach ($accounts[$role] as $item) {
    if (strtolower($item['username']) === strtolower($username)) {
        header('Location: admin_dashboard.php?error=' . urlencode('Username already exists.'));
        exit;
    }
}
$accounts[$role][] = [
    'username' => $username,
    'password' => $password,
    'name' => $name
];
saveAccounts($accounts);
header('Location: admin_dashboard.php?success=' . urlencode(ucfirst($role) . ' account created.'));
exit;
