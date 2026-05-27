<?php
include 'koneksi.php';
include 'header.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_buku='$id'");
$row = mysqli_fetch_assoc($data);
?>

<section class="card">
    <div class="card-header-row">
        <h2 class="card-title">Edit Buku</h2>
        <a href="buku.php" class="btn btn-secondary">Kembali</a>
    </div>

    <form method="POST">
        <div class="form-grid">
            <div class="form-group"><label>Judul Buku</label><input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($row['judul']) ?>" required></div>
            <div class="form-group"><label>Penulis</label><input type="text" name="penulis" class="form-control" value="<?= htmlspecialchars($row['penulis']) ?>" required></div>
            <div class="form-group"><label>Penerbit</label><input type="text" name="penerbit" class="form-control" value="<?= htmlspecialchars($row['penerbit']) ?>" required></div>
            <div class="form-group"><label>Tahun Terbit</label><input type="number" name="tahun_terbit" class="form-control" value="<?= $row['tahun_terbit'] ?>" required></div>
            <div class="form-group"><label>Stok</label><input type="number" name="stok" class="form-control" value="<?= $row['stok'] ?>" required></div>
        </div>
        <button type="submit" name="update" class="btn btn-primary"><i data-lucide="save"></i> Update Data</button>
        <a href="buku.php" class="btn btn-secondary">Batal</a>
    </form>
</section>

<?php
if (isset($_POST['update'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $penulis = mysqli_real_escape_string($koneksi, $_POST['penulis']);
    $penerbit = mysqli_real_escape_string($koneksi, $_POST['penerbit']);
    $tahun = $_POST['tahun_terbit'];
    $stok = $_POST['stok'];

    mysqli_query($koneksi, "UPDATE buku SET judul='$judul', penulis='$penulis', penerbit='$penerbit', tahun_terbit='$tahun', stok='$stok' WHERE id_buku='$id'");
    echo "<script>alert('Data buku berhasil diupdate'); window.location='buku.php';</script>";
}
include 'footer.php';
?>
