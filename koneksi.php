<?php
$host     = "localhost";
$user     = "root";        // default XAMPP
$password = "";            // default XAMPP kosong
$database = "db_rem";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");
?>
