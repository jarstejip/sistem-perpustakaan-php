<?php
include '../koneksi.php';
include '../layout_header.php';
?>

<div class="page-header">
    <h1>Data Buku</h1>
    <a href="tambah.php" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Buku</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Tahun Terbit</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY id_buku DESC");
            $no = 1;
            while ($row = mysqli_fetch_assoc($query)):
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['judul']) ?></td>
                <td><?= htmlspecialchars($row['penulis']) ?></td>
                <td><?= htmlspecialchars($row['penerbit']) ?></td>
                <td><?= htmlspecialchars($row['tahun_terbit']) ?></td>
                <td>
                    <div class="action-buttons">
                        <a href="edit.php?id=<?= $row['id_buku'] ?>" class="btn btn-sm btn-success"><i class="fas fa-edit"></i></a>
                        <a href="hapus.php?id=<?= $row['id_buku'] ?>" onclick="return confirm('Yakin ingin menghapus data buku ini?')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php if(mysqli_num_rows($query) == 0): ?>
            <tr>
                <td colspan="6" style="text-align: center;">Belum ada data buku</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
    document.querySelectorAll('.nav-links a').forEach(link => {
        if(link.href.includes('buku')) link.classList.add('active');
    });
</script>

<?php include '../layout_footer.php'; ?>
