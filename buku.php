<?php
include 'koneksi.php';
include 'header.php';

$keyword = "";
if (isset($_GET['cari'])) {
    $keyword = mysqli_real_escape_string($koneksi, $_GET['cari']);
    $data = mysqli_query($koneksi, "SELECT * FROM buku WHERE judul LIKE '%$keyword%' OR penulis LIKE '%$keyword%' OR penerbit LIKE '%$keyword%' ORDER BY id_buku DESC");
} else {
    $data = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY id_buku DESC");
}
?>

<section class="card">
    <div class="card-header-row">
        <div>
            <h2 class="card-title">Data Buku</h2>
            <p class="card-subtitle">Kelola koleksi buku perpustakaan Lectorium.</p>
        </div>
        <a href="buku_tambah.php" class="btn btn-primary"><i data-lucide="plus"></i> Tambah Buku</a>
    </div>

    <form method="GET" class="form-search">
        <input type="text" name="cari" class="form-control" placeholder="Cari judul, penulis, atau penerbit..." value="<?= htmlspecialchars($keyword) ?>">
        <button type="submit" class="btn btn-primary"><i data-lucide="search"></i> Cari</button>
        <a href="buku.php" class="btn btn-secondary">Reset</a>
    </form>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr><th>No</th><th>Judul</th><th>Penulis</th><th>Penerbit</th><th>Tahun</th><th>Stok</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($data)) : ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><strong><?= htmlspecialchars($row['judul']) ?></strong></td>
                    <td><?= htmlspecialchars($row['penulis']) ?></td>
                    <td><?= htmlspecialchars($row['penerbit']) ?></td>
                    <td><?= $row['tahun_terbit'] ?></td>
                    <td><?= $row['stok'] ?></td>
                    <td>
                        <div class="actions">
                            <a href="buku_edit.php?id=<?= $row['id_buku'] ?>" class="btn btn-warning btn-sm"><i data-lucide="pencil"></i> Edit</a>
                            <a href="buku_hapus.php?id=<?= $row['id_buku'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data buku ini?')"><i data-lucide="trash-2"></i> Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php if (mysqli_num_rows($data) == 0) : ?>
                <tr><td colspan="7" class="empty-state">Data buku tidak ditemukan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include 'footer.php'; ?>
