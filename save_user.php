<?php

session_start();
require 'koneksi.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Method tidak valid']);
    exit;
}

$email     = trim($_POST['email']    ?? '');
$nama      = trim($_POST['nama']     ?? '');
$firebase_uid = trim($_POST['uid']   ?? '');

if (empty($email) || empty($firebase_uid)) {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
    exit;
}

// Nama default dari email jika kosong
if (empty($nama)) {
    $nama = explode('@', $email)[0];
}

// Cek apakah user sudah ada di MySQL
$check = mysqli_prepare($conn, "SELECT id, nama, email FROM users WHERE email = ? OR firebase_uid = ?");
mysqli_stmt_bind_param($check, "ss", $email, $firebase_uid);
mysqli_stmt_execute($check);
$result = mysqli_stmt_get_result($check);
$user   = mysqli_fetch_assoc($result);
mysqli_stmt_close($check);

if ($user) {
    // User sudah ada — update last login
    $upd = mysqli_prepare($conn, "UPDATE users SET last_login = NOW() WHERE id = ?");
    mysqli_stmt_bind_param($upd, "i", $user['id']);
    mysqli_stmt_execute($upd);
    mysqli_stmt_close($upd);

    // Simpan ke session
    $_SESSION['user_id']       = $user['id'];
    $_SESSION['user_nama']     = $user['nama'];
    $_SESSION['user_email']    = $user['email'];
    $_SESSION['firebase_uid']  = $firebase_uid;

    echo json_encode([
        'status' => 'success',
        'message' => 'Login berhasil',
        'nama'   => $user['nama'],
        'email'  => $user['email'],
        'is_new' => false
    ]);
} else {
    // User baru — simpan ke MySQL
    $ins = mysqli_prepare($conn, "INSERT INTO users (nama, email, firebase_uid, last_login) VALUES (?, ?, ?, NOW())");
    mysqli_stmt_bind_param($ins, "sss", $nama, $email, $firebase_uid);

    if (mysqli_stmt_execute($ins)) {
        $new_id = mysqli_insert_id($conn);
        mysqli_stmt_close($ins);

        $_SESSION['user_id']      = $new_id;
        $_SESSION['user_nama']    = $nama;
        $_SESSION['user_email']   = $email;
        $_SESSION['firebase_uid'] = $firebase_uid;

        echo json_encode([
            'status' => 'success',
            'message' => 'Akun baru tersimpan',
            'nama'   => $nama,
            'email'  => $email,
            'is_new' => true
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan data']);
    }
}

mysqli_close($conn);
?>
