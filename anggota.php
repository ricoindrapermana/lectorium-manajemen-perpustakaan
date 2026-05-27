<?php
include 'koneksi.php';
include 'header.php';

$keyword = "";
if (isset($_GET['cari'])) {
    $keyword = mysqli_real_escape_string($koneksi, $_GET['cari']);
    $data = mysqli_query($koneksi, "SELECT * FROM anggota WHERE nama LIKE '%$keyword%' OR nim LIKE '%$keyword%' OR prodi LIKE '%$keyword%' ORDER BY id_anggota DESC");
} else {
    $data = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY id_anggota DESC");
}
?>

<section class="card">
    <div class="card-header-row">
        <div>
            <h2 class="card-title">Data Anggota</h2>
            <p class="card-subtitle">Kelola data anggota perpustakaan.</p>
        </div>
        <a href="anggota_tambah.php" class="btn btn-primary"><i data-lucide="plus"></i> Tambah Anggota</a>
    </div>

    <form method="GET" class="form-search">
        <input type="text" name="cari" class="form-control" placeholder="Cari nama, NIM, atau prodi..." value="<?= htmlspecialchars($keyword) ?>">
        <button type="submit" class="btn btn-primary"><i data-lucide="search"></i> Cari</button>
        <a href="anggota.php" class="btn btn-secondary">Reset</a>
    </form>

    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>No</th><th>Nama</th><th>NIM</th><th>Prodi</th><th>No HP</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($data)) : ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><strong><?= htmlspecialchars($row['nama']) ?></strong></td>
                    <td><?= htmlspecialchars($row['nim']) ?></td>
                    <td><?= htmlspecialchars($row['prodi']) ?></td>
                    <td><?= htmlspecialchars($row['no_hp']) ?></td>
                    <td>
                        <div class="actions">
                            <a href="anggota_edit.php?id=<?= $row['id_anggota'] ?>" class="btn btn-warning btn-sm"><i data-lucide="pencil"></i> Edit</a>
                            <a href="anggota_hapus.php?id=<?= $row['id_anggota'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data anggota ini?')"><i data-lucide="trash-2"></i> Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php if (mysqli_num_rows($data) == 0) : ?>
                <tr><td colspan="6" class="empty-state">Data anggota tidak ditemukan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include 'footer.php'; ?>
