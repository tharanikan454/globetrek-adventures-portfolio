<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Invalid request.');
}

$email = clean($_POST['username'] ?? $_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    json_response(false, 'Email and password are required.');
}

$stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

$ok = false;
if ($user) {
    $ok = password_verify($password, $user['password']) || $password === $user['password'];
}

if (!$user || !$ok) {
    $history = $pdo->prepare('INSERT INTO login_history (email, role, status, ip_address) VALUES (?, ?, ?, ?)');
    $history->execute([$email, '', 'failed', $_SERVER['REMOTE_ADDR'] ?? '']);
    json_response(false, 'Wrong email or password.');
}

if ($user['status'] !== 'active') {
    json_response(false, 'Your account is not active.');
}

$_SESSION['user'] = [
    'id' => $user['id'],
    'name' => $user['full_name'],
    'email' => $user['email'],
    'role' => $user['role']
];

$history = $pdo->prepare('INSERT INTO login_history (user_id, email, role, status, ip_address) VALUES (?, ?, ?, ?, ?)');
$history->execute([$user['id'], $user['email'], $user['role'], 'success', $_SERVER['REMOTE_ADDR'] ?? '']);

$redirect = 'index.html';
if ($user['role'] === 'admin') {
    $redirect = 'backend/admin/dashboard.php';
} elseif ($user['role'] === 'staff') {
    $redirect = 'backend/staff/dashboard.php';
}

json_response(true, 'Login successful.', ['redirect' => $redirect]);
?>
