<?php
include '../koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota = '$id'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);

    $update_query = "UPDATE anggota SET nama='$nama', jurusan='$jurusan' WHERE id_anggota='$id'";
    
    if (mysqli_query($koneksi, $update_query)) {
        echo "<script>alert('Data berhasil diupdate!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal mengupdate data: " . mysqli_error($koneksi) . "');</script>";
    }
}

include '../layout_header.php';
?>

<div class="page-header">
    <h1>Edit Anggota</h1>
    <a href="index.php" class="btn" style="background:#E5E7EB; color:#374151"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card" style="max-width: 600px;">
    <form method="POST" action="">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']) ?>" required>
        </div>
        <div class="form-group">
            <label>Jurusan</label>
            <input type="text" name="jurusan" class="form-control" value="<?= htmlspecialchars($data['jurusan']) ?>" required>
        </div>
        <div style="margin-top: 30px;">
            <button type="submit" name="update" class="btn btn-success"><i class="fas fa-save"></i> Update Data</button>
        </div>
    </form>
</div>

<script>
    document.querySelectorAll('.nav-links a').forEach(link => {
        if(link.href.includes('anggota')) link.classList.add('active');
    });
</script>

<?php include '../layout_footer.php'; ?>
