<?php
include '../koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM peminjaman WHERE id_peminjaman = '$id'";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data histori peminjaman berhasil dihapus!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data: " . mysqli_error($koneksi) . "'); window.location='index.php';</script>";
    }
} else {
    header("Location: index.php");
}
?>
