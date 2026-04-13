<?php
include '../koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "UPDATE peminjaman SET status = 'Dikembalikan' WHERE id_peminjaman = '$id'";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Buku berhasil dikembalikan!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal memproses pengembalian: " . mysqli_error($koneksi) . "'); window.location='index.php';</script>";
    }
} else {
    header("Location: index.php");
}
?>
