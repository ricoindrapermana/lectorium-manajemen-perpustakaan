<?php include 'koneksi.php'; include 'header.php'; ?>

<section class="card">
    <div class="card-header-row">
        <h2 class="card-title">Tambah Anggota</h2>
        <a href="anggota.php" class="btn btn-secondary">Kembali</a>
    </div>

    <form method="POST">
        <div class="form-grid">
            <div class="form-group"><label>Nama Anggota</label><input type="text" name="nama" class="form-control" required></div>
            <div class="form-group"><label>NIM</label><input type="text" name="nim" class="form-control" required></div>
            <div class="form-group"><label>Program Studi</label><input type="text" name="prodi" class="form-control" value="Bisnis Digital" required></div>
            <div class="form-group"><label>Nomor HP</label><input type="text" name="no_hp" class="form-control" required></div>
        </div>
        <button type="submit" name="simpan" class="btn btn-primary"><i data-lucide="save"></i> Simpan Data</button>
        <a href="anggota.php" class="btn btn-secondary">Batal</a>
    </form>
</section>

<?php
if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $nim = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $prodi = mysqli_real_escape_string($koneksi, $_POST['prodi']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);

    mysqli_query($koneksi, "INSERT INTO anggota (nama, nim, prodi, no_hp) VALUES ('$nama', '$nim', '$prodi', '$no_hp')");
    echo "<script>alert('Data anggota berhasil ditambahkan'); window.location='anggota.php';</script>";
}
include 'footer.php';
?>
