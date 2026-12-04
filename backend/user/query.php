<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Invalid request.');
}

$name = clean($_POST['name'] ?? '');
$email = clean($_POST['email'] ?? '');
$message = clean($_POST['message'] ?? '');

if ($name === '' || $email === '' || $message === '') {
    json_response(false, 'Please fill all contact details.');
}

$stmt = $pdo->prepare('INSERT INTO customer_queries (name, email, message, status) VALUES (?, ?, ?, ?)');
$stmt->execute([$name, $email, $message, 'new']);

json_response(true, 'Message sent successfully.');
?>
