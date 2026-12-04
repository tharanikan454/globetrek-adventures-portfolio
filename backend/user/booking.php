<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Invalid request.');
}

$service = clean($_POST['service_type'] ?? '');
$customer = clean($_POST['customer_name'] ?? '');
$phone = clean($_POST['phone'] ?? '');
$email = clean($_POST['email'] ?? '');
$address = clean($_POST['address'] ?? '');
$item = clean($_POST['item_name'] ?? '');
$travel_date = clean($_POST['travel_date'] ?? '');
$quantity = (int)($_POST['quantity'] ?? 1);
$unit_price = (float)($_POST['unit_price'] ?? 0);
$total = (float)($_POST['total_price'] ?? 0);

if ($unit_price <= 0 && $quantity > 0 && $total > 0) {
    $unit_price = $total / $quantity;
}

if ($service === '' || $customer === '' || $phone === '' || $email === '' || $item === '') {
    json_response(false, 'Please fill all required booking details.');
}

$stmt = $pdo->prepare('INSERT INTO bookings
    (service_type, customer_name, phone, email, address, item_name, travel_date, quantity, unit_price, total_price, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
$stmt->execute([$service, $customer, $phone, $email, $address, $item, $travel_date, $quantity, $unit_price, $total, 'pending']);

json_response(true, ucfirst($service) . ' booking request submitted.');
?>
