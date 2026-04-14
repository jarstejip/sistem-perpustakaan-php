<?php
session_start();

$host = "localhost";
$username = "root";
$password = "";
$database = "perpustakaan";

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$current_page = basename($_SERVER['PHP_SELF']);

// Auto-create users table and admin account if not exists
$check_table = mysqli_query($koneksi, "SHOW TABLES LIKE 'users'");
if(mysqli_num_rows($check_table) == 0) {
    mysqli_query($koneksi, "CREATE TABLE users (
        id_user INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100) NOT NULL,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL
    )");
    mysqli_query($koneksi, "INSERT INTO users (nama, username, password) VALUES ('Administrator', 'admin', MD5('admin123'))");
}

// Auto-patch peminjaman table (tambahkan kolom status jika belum ada)
$check_status_column = mysqli_query($koneksi, "SHOW COLUMNS FROM peminjaman LIKE 'status'");
if(mysqli_num_rows($check_status_column) == 0) {
    mysqli_query($koneksi, "ALTER TABLE peminjaman ADD COLUMN status ENUM('Dipinjam', 'Dikembalikan') DEFAULT 'Dipinjam'");
}

if(!isset($_SESSION['user_id']) && $current_page != 'login.php' && $current_page != 'logout.php'){
    header("Location: http://localhost/perpustakaan/login.php");
    exit;
}
?>