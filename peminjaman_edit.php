<?php
include 'koneksi.php';
include 'header.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman='$id'");
$row = mysqli_fetch_assoc($data);

$buku = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY judul ASC");
$anggota = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY nama ASC");
?>

<section class="card">
    <div class="card-header-row">
        <div>
            <h2 class="card-title">Edit Peminjaman</h2>
            <p class="card-subtitle">Perubahan status akan menyesuaikan stok buku secara otomatis.</p>
        </div>
        <a href="peminjaman.php" class="btn btn-secondary">Kembali</a>
    </div>

    <form method="POST">
        <div class="form-grid">
            <div class="form-group">
                <label>Judul Buku</label>
                <select name="id_buku" class="form-control" required>
                    <?php while ($b = mysqli_fetch_assoc($buku)) : ?>
                        <?php
                            $selected = $b['id_buku'] == $row['id_buku'] ? 'selected' : '';
                            $isCurrentBook = $b['id_buku'] == $row['id_buku'];
                            $isEmptyAndNotCurrent = ($b['stok'] <= 0 && !$isCurrentBook);
                            $disabled = $isEmptyAndNotCurrent ? 'disabled' : '';
                            $class = $isEmptyAndNotCurrent ? 'class="option-empty"' : '';
                            $labelStok = $isEmptyAndNotCurrent ? 'Stok Habis' : 'Stok: ' . $b['stok'];
                        ?>
                        <option value="<?= $b['id_buku'] ?>" <?= $selected ?> <?= $disabled ?> <?= $class ?>>
                            <?= htmlspecialchars($b['judul']) ?> - <?= $labelStok ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Nama Anggota</label>
                <select name="id_anggota" class="form-control" required>
                    <?php while ($a = mysqli_fetch_assoc($anggota)) : ?>
                        <option value="<?= $a['id_anggota'] ?>" <?= $a['id_anggota'] == $row['id_anggota'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($a['nama']) ?> - <?= htmlspecialchars($a['nim']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group"><label>Tanggal Pinjam</label><input type="date" name="tanggal_pinjam" class="form-control" value="<?= $row['tanggal_pinjam'] ?>" required></div>
            <div class="form-group"><label>Tanggal Kembali</label><input type="date" name="tanggal_kembali" class="form-control" value="<?= $row['tanggal_kembali'] ?>" required></div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="Dipinjam" <?= $row['status'] == 'Dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
                    <option value="Dikembalikan" <?= $row['status'] == 'Dikembalikan' ? 'selected' : '' ?>>Dikembalikan</option>
                </select>
            </div>
        </div>

        <button type="submit" name="update" class="btn btn-primary"><i data-lucide="save"></i> Update Data</button>
        <a href="peminjaman.php" class="btn btn-secondary">Batal</a>
    </form>
</section>

<?php
if (isset($_POST['update'])) {
    $id_buku_baru = $_POST['id_buku'];
    $id_anggota = $_POST['id_anggota'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'];
    $status_baru = $_POST['status'];

    if ($tanggal_kembali < $tanggal_pinjam) {
        echo "<script>alert('Tanggal kembali tidak boleh lebih awal dari tanggal pinjam'); window.location='peminjaman_edit.php?id=$id';</script>";
        exit;
    }

    mysqli_begin_transaction($koneksi);

    try {
        $cek_lama = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman='$id' FOR UPDATE");
        $data_lama = mysqli_fetch_assoc($cek_lama);

        if (!$data_lama) {
            throw new Exception("Data peminjaman tidak ditemukan");
        }

        $id_buku_lama = $data_lama['id_buku'];
        $status_lama = $data_lama['status'];

        if ($status_lama == 'Dipinjam') {
            mysqli_query($koneksi, "UPDATE buku SET stok = stok + 1 WHERE id_buku='$id_buku_lama'");
        }

        if ($status_baru == 'Dipinjam') {
            $cek_buku_baru = mysqli_query($koneksi, "SELECT stok FROM buku WHERE id_buku='$id_buku_baru' FOR UPDATE");
            $data_buku_baru = mysqli_fetch_assoc($cek_buku_baru);

            if (!$data_buku_baru) {
                throw new Exception("Buku tidak ditemukan");
            }

            if ($data_buku_baru['stok'] <= 0) {
                throw new Exception("Stok buku habis, perubahan tidak dapat disimpan");
            }

            mysqli_query($koneksi, "UPDATE buku SET stok = stok - 1 WHERE id_buku='$id_buku_baru' AND stok > 0");
        }

        mysqli_query($koneksi, "UPDATE peminjaman SET
            id_buku='$id_buku_baru',
            id_anggota='$id_anggota',
            tanggal_pinjam='$tanggal_pinjam',
            tanggal_kembali='$tanggal_kembali',
            status='$status_baru'
            WHERE id_peminjaman='$id'");

        mysqli_commit($koneksi);
        echo "<script>alert('Data peminjaman berhasil diupdate'); window.location='peminjaman.php';</script>";
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        $pesan = addslashes($e->getMessage());
        echo "<script>alert('$pesan'); window.location='peminjaman_edit.php?id=$id';</script>";
    }
}
include 'footer.php';
?>
