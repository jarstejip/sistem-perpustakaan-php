<?php
include '../koneksi.php';

if (isset($_POST['simpan'])) {
    $id_anggota = mysqli_real_escape_string($koneksi, $_POST['id_anggota']);
    $id_buku = mysqli_real_escape_string($koneksi, $_POST['id_buku']);
    $tanggal_pinjam = mysqli_real_escape_string($koneksi, $_POST['tanggal_pinjam']);
    $tanggal_kembali = mysqli_real_escape_string($koneksi, $_POST['tanggal_kembali']);

    $query = "INSERT INTO peminjaman (id_anggota, id_buku, tanggal_pinjam, tanggal_kembali, status) VALUES ('$id_anggota', '$id_buku', '$tanggal_pinjam', '$tanggal_kembali', 'Dipinjam')";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data peminjaman berhasil disimpan!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data: " . mysqli_error($koneksi) . "');</script>";
    }
}

include '../layout_header.php';
?>

<div class="page-header">
    <h1>Tambah Transaksi Peminjaman</h1>
    <a href="index.php" class="btn" style="background:#E5E7EB; color:#374151"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card" style="max-width: 600px;">
    <form method="POST" action="">
        <div class="form-group">
            <label>Anggota Peminjam</label>
            <select name="id_anggota" class="form-control" required>
                <option value="">-- Pilih Anggota --</option>
                <?php
                $q_anggota = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY nama ASC");
                while($a = mysqli_fetch_assoc($q_anggota)):
                ?>
                <option value="<?= $a['id_anggota'] ?>"><?= htmlspecialchars($a['nama']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Buku yang Dipinjam</label>
            <select name="id_buku" class="form-control" required>
                <option value="">-- Pilih Buku --</option>
                <?php
                $q_buku = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY judul ASC");
                while($b = mysqli_fetch_assoc($q_buku)):
                ?>
                <option value="<?= $b['id_buku'] ?>"><?= htmlspecialchars($b['judul']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" class="form-control" value="<?= date('Y-m-d') ?>" required>
        </div>

        <div class="form-group">
            <label>Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" class="form-control" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>
        </div>

        <div style="margin-top: 30px;">
            <button type="submit" name="simpan" class="btn btn-primary"><i class="fas fa-save"></i> Proses Peminjaman</button>
        </div>
    </form>
</div>

<script>
    document.querySelectorAll('.nav-links a').forEach(link => {
        if(link.href.includes('peminjaman')) link.classList.add('active');
    });
</script>

<?php include '../layout_footer.php'; ?>
