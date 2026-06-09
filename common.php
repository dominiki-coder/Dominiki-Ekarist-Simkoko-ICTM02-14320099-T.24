<?php
session_start();
$accountsPath = __DIR__ . '/data/accounts.json';

function loadAccounts() {
    global $accountsPath;
    if (!file_exists($accountsPath)) {
        file_put_contents($accountsPath, json_encode([
            'admin' => [],
            'teacher' => [],
            'student' => []
        ], JSON_PRETTY_PRINT));
    }

    $json = file_get_contents($accountsPath);
    $accounts = json_decode($json, true);
    if (!is_array($accounts)) {
        $accounts = [
            'admin' => [],
            'teacher' => [],
            'student' => []
        ];
    }
    return $accounts;
}

function saveAccounts(array $accounts) {
    global $accountsPath;
    file_put_contents($accountsPath, json_encode($accounts, JSON_PRETTY_PRINT));
}

function findAccount(string $role, string $username) {
    $accounts = loadAccounts();
    foreach ($accounts[$role] ?? [] as $account) {
        if (strtolower($account['username']) === strtolower($username)) {
            return $account;
        }
    }
    return null;
}

function requireLogin(string $role) {
    if (empty($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== $role) {
        header('Location: ' . $role . '_login.php');
        exit;
    }
}

function escape(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
