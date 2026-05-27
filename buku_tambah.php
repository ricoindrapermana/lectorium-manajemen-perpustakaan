<?php include 'koneksi.php'; include 'header.php'; ?>

<section class="card">
    <div class="card-header-row">
        <h2 class="card-title">Tambah Buku</h2>
        <a href="buku.php" class="btn btn-secondary">Kembali</a>
    </div>

    <form method="POST">
        <div class="form-grid">
            <div class="form-group"><label>Judul Buku</label><input type="text" name="judul" class="form-control" required></div>
            <div class="form-group"><label>Penulis</label><input type="text" name="penulis" class="form-control" required></div>
            <div class="form-group"><label>Penerbit</label><input type="text" name="penerbit" class="form-control" required></div>
            <div class="form-group"><label>Tahun Terbit</label><input type="number" name="tahun_terbit" class="form-control" required></div>
            <div class="form-group"><label>Stok</label><input type="number" name="stok" class="form-control" required></div>
        </div>
        <button type="submit" name="simpan" class="btn btn-primary"><i data-lucide="save"></i> Simpan Data</button>
        <a href="buku.php" class="btn btn-secondary">Batal</a>
    </form>
</section>

<?php
if (isset($_POST['simpan'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $penulis = mysqli_real_escape_string($koneksi, $_POST['penulis']);
    $penerbit = mysqli_real_escape_string($koneksi, $_POST['penerbit']);
    $tahun = $_POST['tahun_terbit'];
    $stok = $_POST['stok'];

    mysqli_query($koneksi, "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, stok) VALUES ('$judul', '$penulis', '$penerbit', '$tahun', '$stok')");
    echo "<script>alert('Data buku berhasil ditambahkan'); window.location='buku.php';</script>";
}
include 'footer.php';
?>
