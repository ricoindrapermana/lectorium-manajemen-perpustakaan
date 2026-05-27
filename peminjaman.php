<?php
include 'koneksi.php';
include 'header.php';

$keyword = "";
if (isset($_GET['cari'])) {
    $keyword = mysqli_real_escape_string($koneksi, $_GET['cari']);
    $query = "SELECT peminjaman.*, buku.judul, anggota.nama
        FROM peminjaman
        JOIN buku ON peminjaman.id_buku = buku.id_buku
        JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota
        WHERE buku.judul LIKE '%$keyword%' OR anggota.nama LIKE '%$keyword%' OR peminjaman.status LIKE '%$keyword%'
        ORDER BY peminjaman.id_peminjaman DESC";
} else {
    $query = "SELECT peminjaman.*, buku.judul, anggota.nama
        FROM peminjaman
        JOIN buku ON peminjaman.id_buku = buku.id_buku
        JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota
        ORDER BY peminjaman.id_peminjaman DESC";
}
$data = mysqli_query($koneksi, $query);
?>

<section class="card">
    <div class="card-header-row">
        <div>
            <h2 class="card-title">Data Peminjaman</h2>
            <p class="card-subtitle">Kelola transaksi peminjaman dan pengembalian buku.</p>
        </div>
        <a href="peminjaman_tambah.php" class="btn btn-primary"><i data-lucide="plus"></i> Tambah Peminjaman</a>
    </div>

    <form method="GET" class="form-search">
        <input type="text" name="cari" class="form-control" placeholder="Cari buku, anggota, atau status..." value="<?= htmlspecialchars($keyword) ?>">
        <button type="submit" class="btn btn-primary"><i data-lucide="search"></i> Cari</button>
        <a href="peminjaman.php" class="btn btn-secondary">Reset</a>
    </form>

    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>No</th><th>Judul Buku</th><th>Anggota</th><th>Tanggal Pinjam</th><th>Tanggal Kembali</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($data)) : ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><strong><?= htmlspecialchars($row['judul']) ?></strong></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= $row['tanggal_pinjam'] ?></td>
                    <td><?= $row['tanggal_kembali'] ?></td>
                    <td><?= badgeStatus($row['status']) ?></td>
                    <td>
                        <div class="actions">
                            <a href="peminjaman_edit.php?id=<?= $row['id_peminjaman'] ?>" class="btn btn-warning btn-sm"><i data-lucide="pencil"></i> Edit</a>
                            <a href="peminjaman_hapus.php?id=<?= $row['id_peminjaman'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data peminjaman ini?')"><i data-lucide="trash-2"></i> Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php if (mysqli_num_rows($data) == 0) : ?>
                <tr><td colspan="7" class="empty-state">Data peminjaman tidak ditemukan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include 'footer.php'; ?>
