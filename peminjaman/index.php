<?php
include '../koneksi.php';
include '../layout_header.php';
?>

<div class="page-header">
    <h1>Transaksi Peminjaman</h1>
    <a href="tambah.php" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Pinjaman</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Anggota</th>
                <th>Judul Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th width="200">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = mysqli_query($koneksi, "
                SELECT p.*, a.nama, b.judul 
                FROM peminjaman p 
                JOIN anggota a ON p.id_anggota = a.id_anggota 
                JOIN buku b ON p.id_buku = b.id_buku 
                ORDER BY p.id_peminjaman DESC
            ");
            $no = 1;
            while ($row = mysqli_fetch_assoc($query)):
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['judul']) ?></td>
                <td><?= date('d-m-Y', strtotime($row['tanggal_pinjam'])) ?></td>
                <td><?= date('d-m-Y', strtotime($row['tanggal_kembali'])) ?></td>
                <td>
                    <?php if($row['status'] == 'Dipinjam'): ?>
                        <span style="background: #FEF2F2; color: #EF4444; padding: 4px 12px; border-radius: 99px; font-size: 0.85em; font-weight: 600;">Dipinjam</span>
                    <?php else: ?>
                        <span style="background: #ECFDF5; color: #10B981; padding: 4px 12px; border-radius: 99px; font-size: 0.85em; font-weight: 600;">Dikembalikan</span>
                    <?php endif; ?>
                </td>
                <td>
                    <div class="action-buttons">
                        <?php if($row['status'] == 'Dipinjam'): ?>
                            <a href="kembalikan.php?id=<?= $row['id_peminjaman'] ?>" onclick="return confirm('Proses pengembalian buku?')" class="btn btn-sm btn-success" title="Kembalikan Buku"><i class="fas fa-undo"></i> Return</a>
                        <?php endif; ?>
                        <a href="hapus.php?id=<?= $row['id_peminjaman'] ?>" onclick="return confirm('Yakin ingin menghapus data ini?')" class="btn btn-sm btn-danger" title="Hapus Data"><i class="fas fa-trash"></i></a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php if(mysqli_num_rows($query) == 0): ?>
            <tr>
                <td colspan="7" style="text-align: center;">Belum ada data peminjaman</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
    document.querySelectorAll('.nav-links a').forEach(link => {
        if(link.href.includes('peminjaman')) link.classList.add('active');
    });
</script>

<?php include '../layout_footer.php'; ?>
