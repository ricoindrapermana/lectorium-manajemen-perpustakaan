<?php
include 'koneksi.php';
include 'header.php';

$buku = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY judul ASC");
$anggota = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY nama ASC");
?>

<section class="card">
    <div class="card-header-row">
        <div>
            <h2 class="card-title">Tambah Peminjaman</h2>
            <p class="card-subtitle">Pilih buku dan anggota untuk mencatat transaksi peminjaman perpustakaan.</p>
        </div>
        <a href="peminjaman.php" class="btn btn-secondary">Kembali</a>
    </div>

    <form method="POST">
        <div class="form-grid">
            <div class="form-group">
                <label>Judul Buku</label>
                <select name="id_buku" id="id_buku" class="form-control" required>
                    <option value="">-- Pilih Buku --</option>
                    <?php while ($b = mysqli_fetch_assoc($buku)) : ?>
                        <?php if ($b['stok'] <= 0) : ?>
                            <option value="<?= $b['id_buku'] ?>" disabled class="option-empty" data-stok="0">
                                <?= htmlspecialchars($b['judul']) ?> - Stok Habis
                            </option>
                        <?php else : ?>
                            <option value="<?= $b['id_buku'] ?>" data-stok="<?= $b['stok'] ?>">
                                <?= htmlspecialchars($b['judul']) ?> - Stok: <?= $b['stok'] ?>
                            </option>
                        <?php endif; ?>
                    <?php endwhile; ?>
                </select>
                <div id="stock_note" class="stock-note">Pilih buku untuk melihat informasi stok.</div>
            </div>

            <div class="form-group">
                <label>Nama Anggota</label>
                <select name="id_anggota" class="form-control" required>
                    <option value="">-- Pilih Anggota --</option>
                    <?php while ($a = mysqli_fetch_assoc($anggota)) : ?>
                        <option value="<?= $a['id_anggota'] ?>"><?= htmlspecialchars($a['nama']) ?> - <?= htmlspecialchars($a['nim']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group"><label>Tanggal Pinjam</label><input type="date" name="tanggal_pinjam" class="form-control" required></div>
            <div class="form-group"><label>Tanggal Kembali</label><input type="date" name="tanggal_kembali" class="form-control" required></div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="Dipinjam">Dipinjam</option>
                    <option value="Dikembalikan">Dikembalikan</option>
                </select>
            </div>
        </div>

        <button type="submit" name="simpan" class="btn btn-primary"><i data-lucide="save"></i> Simpan Data</button>
        <a href="peminjaman.php" class="btn btn-secondary">Batal</a>
    </form>
</section>

<script>
const selectBuku = document.getElementById('id_buku');
const stockNote = document.getElementById('stock_note');
selectBuku.addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    const stok = selected.getAttribute('data-stok');
    if (!this.value) {
        stockNote.innerHTML = 'Pilih buku untuk melihat informasi stok.';
        return;
    }
    stockNote.innerHTML = 'Stok tersedia: <strong>' + stok + '</strong> buku.';
});
</script>

<?php
if (isset($_POST['simpan'])) {
    $id_buku = $_POST['id_buku'];
    $id_anggota = $_POST['id_anggota'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'];
    $status = $_POST['status'];

    if ($tanggal_kembali < $tanggal_pinjam) {
        echo "<script>alert('Tanggal kembali tidak boleh lebih awal dari tanggal pinjam'); window.location='peminjaman_tambah.php';</script>";
        exit;
    }

    mysqli_begin_transaction($koneksi);

    try {
        $cek_buku = mysqli_query($koneksi, "SELECT stok FROM buku WHERE id_buku='$id_buku' FOR UPDATE");
        $data_buku = mysqli_fetch_assoc($cek_buku);

        if (!$data_buku) {
            throw new Exception("Buku tidak ditemukan");
        }

        if ($status == 'Dipinjam' && $data_buku['stok'] <= 0) {
            throw new Exception("Stok buku habis, peminjaman tidak dapat dilakukan");
        }

        mysqli_query($koneksi, "INSERT INTO peminjaman (id_buku, id_anggota, tanggal_pinjam, tanggal_kembali, status)
            VALUES ('$id_buku', '$id_anggota', '$tanggal_pinjam', '$tanggal_kembali', '$status')");

        if ($status == 'Dipinjam') {
            mysqli_query($koneksi, "UPDATE buku SET stok = stok - 1 WHERE id_buku='$id_buku' AND stok > 0");
        }

        mysqli_commit($koneksi);
        echo "<script>alert('Data peminjaman berhasil ditambahkan'); window.location='peminjaman.php';</script>";
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        $pesan = addslashes($e->getMessage());
        echo "<script>alert('$pesan'); window.location='peminjaman_tambah.php';</script>";
    }
}
include 'footer.php';
?>
