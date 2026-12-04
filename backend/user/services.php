<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/functions.php';

$category = clean($_GET['category'] ?? '');
$allowed = ['package', 'hotel', 'transport', 'guide'];

if (!in_array($category, $allowed)) {
    json_response(false, 'Invalid category.');
}

$stmt = $pdo->prepare('SELECT id, category, title, place, description, price, image FROM services WHERE category = ? ORDER BY id ASC');
$stmt->execute([$category]);
$services = $stmt->fetchAll();

foreach ($services as &$service) {
    if ($service['image'] && strpos($service['image'], 'http://') !== 0 && strpos($service['image'], 'https://') !== 0) {
        $service['image'] = 'backend/' . $service['image'];
    }
}

json_response(true, 'Services loaded.', ['services' => $services]);
?>
