<?php
session_start();
require 'koneksi.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Method tidak valid']);
    exit;
}

$nama    = trim($_POST['nama']    ?? '');
$email   = trim($_POST['email']   ?? '');
$pass    = trim($_POST['password'] ?? '');
$pass2   = trim($_POST['password2'] ?? '');

// Validasi
if (empty($nama) || empty($email) || empty($pass) || empty($pass2)) {
    echo json_encode(['status' => 'error', 'message' => 'Semua kolom wajib diisi']);
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => 'error', 'message' => 'Format email tidak valid']);
    exit;
}
if (strlen($pass) < 6) {
    echo json_encode(['status' => 'error', 'message' => 'Password minimal 6 karakter']);
    exit;
}
if ($pass !== $pass2) {
    echo json_encode(['status' => 'error', 'message' => 'Konfirmasi password tidak cocok']);
    exit;
}

// Cek email sudah terdaftar?
$check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
mysqli_stmt_bind_param($check, "s", $email);
mysqli_stmt_execute($check);
mysqli_stmt_store_result($check);

if (mysqli_stmt_num_rows($check) > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Email sudah terdaftar, silakan login']);
    exit;
}
mysqli_stmt_close($check);

// Simpan user baru
$hashed = password_hash($pass, PASSWORD_BCRYPT);
$stmt   = mysqli_prepare($conn, "INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $hashed);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['status' => 'success', 'message' => 'Akun berhasil dibuat! Silakan login.']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal membuat akun, coba lagi']);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
