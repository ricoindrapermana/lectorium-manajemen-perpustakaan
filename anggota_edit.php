<?php
include 'koneksi.php';
include 'header.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota='$id'");
$row = mysqli_fetch_assoc($data);
?>

<section class="card">
    <div class="card-header-row">
        <h2 class="card-title">Edit Anggota</h2>
        <a href="anggota.php" class="btn btn-secondary">Kembali</a>
    </div>

    <form method="POST">
        <div class="form-grid">
            <div class="form-group"><label>Nama Anggota</label><input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($row['nama']) ?>" required></div>
            <div class="form-group"><label>NIM</label><input type="text" name="nim" class="form-control" value="<?= htmlspecialchars($row['nim']) ?>" required></div>
            <div class="form-group"><label>Program Studi</label><input type="text" name="prodi" class="form-control" value="<?= htmlspecialchars($row['prodi']) ?>" required></div>
            <div class="form-group"><label>Nomor HP</label><input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($row['no_hp']) ?>" required></div>
        </div>
        <button type="submit" name="update" class="btn btn-primary"><i data-lucide="save"></i> Update Data</button>
        <a href="anggota.php" class="btn btn-secondary">Batal</a>
    </form>
</section>

<?php
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $nim = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $prodi = mysqli_real_escape_string($koneksi, $_POST['prodi']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);

    mysqli_query($koneksi, "UPDATE anggota SET nama='$nama', nim='$nim', prodi='$prodi', no_hp='$no_hp' WHERE id_anggota='$id'");
    echo "<script>alert('Data anggota berhasil diupdate'); window.location='anggota.php';</script>";
}
include 'footer.php';
?>
