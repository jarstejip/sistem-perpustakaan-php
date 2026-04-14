<?php
$base_url = "http://localhost/perpustakaan";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Perpustakaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= $base_url ?>/assets/css/style.css">
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-book-reader"></i> PerpusApp
        </div>
        <ul class="nav-links">
            <li><a href="<?= $base_url ?>/index.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="<?= $base_url ?>/anggota/index.php"><i class="fas fa-users"></i> Anggota</a></li>
            <li><a href="<?= $base_url ?>/buku/index.php"><i class="fas fa-book"></i> Buku</a></li>
            <li><a href="<?= $base_url ?>/peminjaman/index.php"><i class="fas fa-hand-holding-hand"></i> Peminjaman</a></li>
            <li style="margin-top: 30px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 10px;"><a href="<?= $base_url ?>/logout.php" onclick="return confirm('Apakah Anda yakin ingin logout?');"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
