<?php
include '../koneksi.php';

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);

    $query = "INSERT INTO anggota (nama, jurusan) VALUES ('$nama', '$jurusan')";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil disimpan!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data: " . mysqli_error($koneksi) . "');</script>";
    }
}

include '../layout_header.php';
?>

<div class="page-header">
    <h1>Tambah Anggota</h1>
    <a href="index.php" class="btn" style="background:#E5E7EB; color:#374151"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card" style="max-width: 600px;">
    <form method="POST" action="">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" required placeholder="Masukkan Nama Lengkap">
        </div>
        <div class="form-group">
            <label>Jurusan</label>
            <input type="text" name="jurusan" class="form-control" required placeholder="Masukkan Jurusan">
        </div>
        <div style="margin-top: 30px;">
            <button type="submit" name="simpan" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Data</button>
        </div>
    </form>
</div>

<script>
    document.querySelectorAll('.nav-links a').forEach(link => {
        if(link.href.includes('anggota')) link.classList.add('active');
    });
</script>

<?php include '../layout_footer.php'; ?>
