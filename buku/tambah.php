<?php
include '../koneksi.php';

if (isset($_POST['simpan'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $penulis = mysqli_real_escape_string($koneksi, $_POST['penulis']);
    $penerbit = mysqli_real_escape_string($koneksi, $_POST['penerbit']);
    $tahun_terbit = mysqli_real_escape_string($koneksi, $_POST['tahun_terbit']);

    $query = "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit) VALUES ('$judul', '$penulis', '$penerbit', '$tahun_terbit')";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data buku berhasil disimpan!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data: " . mysqli_error($koneksi) . "');</script>";
    }
}

include '../layout_header.php';
?>

<div class="page-header">
    <h1>Tambah Buku</h1>
    <a href="index.php" class="btn" style="background:#E5E7EB; color:#374151"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card" style="max-width: 600px;">
    <form method="POST" action="">
        <div class="form-group">
            <label>Judul Buku</label>
            <input type="text" name="judul" class="form-control" required placeholder="Masukkan Judul Buku">
        </div>
        <div class="form-group">
            <label>Penulis</label>
            <input type="text" name="penulis" class="form-control" required placeholder="Masukkan Nama Penulis">
        </div>
        <div class="form-group">
            <label>Penerbit</label>
            <input type="text" name="penerbit" class="form-control" required placeholder="Masukkan Nama Penerbit">
        </div>
        <div class="form-group">
            <label>Tahun Terbit</label>
            <input type="number" name="tahun_terbit" class="form-control" min="1900" max="2099" step="1" required placeholder="Contoh: 2023">
        </div>
        <div style="margin-top: 30px;">
            <button type="submit" name="simpan" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Data</button>
        </div>
    </form>
</div>

<script>
    document.querySelectorAll('.nav-links a').forEach(link => {
        if(link.href.includes('buku')) link.classList.add('active');
    });
</script>

<?php include '../layout_footer.php'; ?>
