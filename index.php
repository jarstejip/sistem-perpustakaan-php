<?php
include 'koneksi.php';

// Get counts
$query_anggota = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM anggota");
$total_anggota = mysqli_fetch_assoc($query_anggota)['total'];

$query_buku = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM buku");
$total_buku = mysqli_fetch_assoc($query_buku)['total'];

$query_peminjaman = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE status = 'Dipinjam'");
$total_peminjaman = mysqli_fetch_assoc($query_peminjaman)['total'];

include 'layout_header.php';
?>

<div class="page-header">
    <h1>Dashboard Perpustakaan</h1>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-details">
            <p>Total Anggota</p>
            <h3><?= $total_anggota ?></h3>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-book"></i>
        </div>
        <div class="stat-details">
            <p>Total Buku</p>
            <h3><?= $total_buku ?></h3>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background-color: rgba(239, 68, 68, 0.1); color: var(--danger)">
            <i class="fas fa-book-reader"></i>
        </div>
        <div class="stat-details">
            <p>Buku Dipinjam</p>
            <h3><?= $total_peminjaman ?></h3>
        </div>
    </div>
</div>

<div class="card">
    <div style="margin-bottom: 20px;">
        <h2 style="font-size: 1.2rem; font-weight: 600; color: var(--text-main);">Peminjaman Terbaru</h2>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Anggota</th>
                <th>Judul Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT p.*, a.nama, b.judul 
                      FROM peminjaman p 
                      JOIN anggota a ON p.id_anggota = a.id_anggota 
                      JOIN buku b ON p.id_buku = b.id_buku 
                      ORDER BY p.id_peminjaman DESC LIMIT 5";
            $result = mysqli_query($koneksi, $query);
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)):
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['judul'] ?></td>
                    <td><?= date('d-m-Y', strtotime($row['tanggal_pinjam'])) ?></td>
                    <td><?= date('d-m-Y', strtotime($row['tanggal_kembali'])) ?></td>
                    <td>
                        <?php if ($row['status'] == 'Dipinjam'): ?>
                            <span
                                style="background: #FEF2F2; color: #EF4444; padding: 4px 12px; border-radius: 99px; font-size: 0.85em; font-weight: 600;">Dipinjam</span>
                        <?php else: ?>
                            <span
                                style="background: #ECFDF5; color: #10B981; padding: 4px 12px; border-radius: 99px; font-size: 0.85em; font-weight: 600;">Dikembalikan</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            <?php if (mysqli_num_rows($result) == 0): ?>
                <tr>
                    <td colspan="6" style="text-align: center;">Belum ada data peminjaman</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
    // Set active nav
    document.querySelectorAll('.nav-links a').forEach(link => {
        if (link.href === window.location.href) {
            link.classList.add('active');
        }
    });
</script>

<?php include 'layout_footer.php'; ?>