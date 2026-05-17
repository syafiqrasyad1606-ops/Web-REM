<?php
session_start();
require 'koneksi.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Belum login']);
    exit;
}

$result = mysqli_query($conn, "SELECT id, nama, email, last_login, created_at FROM users ORDER BY created_at DESC");
$users  = mysqli_fetch_all($result, MYSQLI_ASSOC);

echo json_encode([
    'status' => 'success',
    'total'  => count($users),
    'users'  => $users
]);

mysqli_close($conn);
?>
