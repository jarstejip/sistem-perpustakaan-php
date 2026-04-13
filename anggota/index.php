<?php
include '../koneksi.php';
include '../layout_header.php';
?>

<div class="page-header">
    <h1>Data Anggota</h1>
    <a href="tambah.php" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Anggota</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY id_anggota DESC");
            $no = 1;
            while ($row = mysqli_fetch_assoc($query)):
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['jurusan']) ?></td>
                <td>
                    <div class="action-buttons">
                        <a href="edit.php?id=<?= $row['id_anggota'] ?>" class="btn btn-sm btn-success"><i class="fas fa-edit"></i></a>
                        <a href="hapus.php?id=<?= $row['id_anggota'] ?>" onclick="return confirm('Yakin ingin menghapus data ini?')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php if(mysqli_num_rows($query) == 0): ?>
            <tr>
                <td colspan="6" style="text-align: center;">Belum ada data anggota</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
    document.querySelectorAll('.nav-links a').forEach(link => {
        if(link.href.includes('anggota')) {
            link.classList.add('active');
        }
    });
</script>

<?php include '../layout_footer.php'; ?>
