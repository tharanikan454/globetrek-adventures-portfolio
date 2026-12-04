<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function clean($value) {
    return trim(htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8'));
}

function json_response($success, $message, $extra = []) {
    header('Content-Type: application/json');
    echo json_encode(array_merge([
        'success' => $success,
        'message' => $message
    ], $extra));
    exit;
}

function current_user() {
    return $_SESSION['user'] ?? null;
}

function require_login() {
    if (!current_user()) {
        header('Location: ../auth/login_page.php');
        exit;
    }
}

function require_admin() {
    require_login();
    if ($_SESSION['user']['role'] !== 'admin') {
        header('Location: ../auth/login_page.php');
        exit;
    }
}

function require_staff_or_admin() {
    require_login();
    $role = $_SESSION['user']['role'];
    if ($role !== 'staff' && $role !== 'admin') {
        header('Location: ../auth/login_page.php');
        exit;
    }
}

function upload_image($file_key) {
    if (empty($_FILES[$file_key]['name'])) {
        return '';
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0777, true);
    }

    $ext = strtolower(pathinfo($_FILES[$file_key]['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($ext, $allowed)) {
        return '';
    }

    $file_name = time() . '_' . rand(1000, 9999) . '.' . $ext;
    $target = UPLOAD_DIR . $file_name;

    if (move_uploaded_file($_FILES[$file_key]['tmp_name'], $target)) {
        return 'uploads/' . $file_name;
    }

    return '';
}

function image_src($path) {
    if (!$path) {
        return '';
    }
    if (strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0) {
        return $path;
    }
    return '../' . $path;
}

function selected($a, $b) {
    return $a === $b ? 'selected' : '';
}
?>
