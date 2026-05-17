<?php
session_start();
require 'koneksi.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Method tidak valid']);
    exit;
}

$email = trim($_POST['email']    ?? '');
$pass  = trim($_POST['password'] ?? '');

if (empty($email) || empty($pass)) {
    echo json_encode(['status' => 'error', 'message' => 'Email dan password wajib diisi']);
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => 'error', 'message' => 'Format email tidak valid']);
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT id, nama, email, password FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user   = mysqli_fetch_assoc($result);

if ($user && password_verify($pass, $user['password'])) {
    $_SESSION['user_id']    = $user['id'];
    $_SESSION['user_nama']  = $user['nama'];
    $_SESSION['user_email'] = $user['email'];
    echo json_encode([
        'status'  => 'success',
        'message' => 'Login berhasil',
        'nama'    => $user['nama']
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Email atau password salah']);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
