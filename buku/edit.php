<?php
include '../koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_buku = '$id'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $penulis = mysqli_real_escape_string($koneksi, $_POST['penulis']);
    $penerbit = mysqli_real_escape_string($koneksi, $_POST['penerbit']);
    $tahun_terbit = mysqli_real_escape_string($koneksi, $_POST['tahun_terbit']);

    $update_query = "UPDATE buku SET judul='$judul', penulis='$penulis', penerbit='$penerbit', tahun_terbit='$tahun_terbit' WHERE id_buku='$id'";
    
    if (mysqli_query($koneksi, $update_query)) {
        echo "<script>alert('Data buku berhasil diupdate!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal mengupdate data: " . mysqli_error($koneksi) . "');</script>";
    }
}

include '../layout_header.php';
?>

<div class="page-header">
    <h1>Edit Buku</h1>
    <a href="index.php" class="btn" style="background:#E5E7EB; color:#374151"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card" style="max-width: 600px;">
    <form method="POST" action="">
        <div class="form-group">
            <label>Judul Buku</label>
            <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($data['judul']) ?>" required>
        </div>
        <div class="form-group">
            <label>Penulis</label>
            <input type="text" name="penulis" class="form-control" value="<?= htmlspecialchars($data['penulis']) ?>" required>
        </div>
        <div class="form-group">
            <label>Penerbit</label>
            <input type="text" name="penerbit" class="form-control" value="<?= htmlspecialchars($data['penerbit']) ?>" required>
        </div>
        <div class="form-group">
            <label>Tahun Terbit</label>
            <input type="number" name="tahun_terbit" class="form-control" min="1900" max="2099" step="1" value="<?= htmlspecialchars($data['tahun_terbit']) ?>" required>
        </div>
        <div style="margin-top: 30px;">
            <button type="submit" name="update" class="btn btn-success"><i class="fas fa-save"></i> Update Data</button>
        </div>
    </form>
</div>

<script>
    document.querySelectorAll('.nav-links a').forEach(link => {
        if(link.href.includes('buku')) link.classList.add('active');
    });
</script>

<?php include '../layout_footer.php'; ?>
