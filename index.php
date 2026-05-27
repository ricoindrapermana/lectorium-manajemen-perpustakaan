<?php
include 'koneksi.php';
include 'header.php';

$total_buku = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM buku"))['total'];
$total_anggota = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM anggota"))['total'];
$total_peminjaman = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM peminjaman"))['total'];
$total_dipinjam = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM peminjaman WHERE status='Dipinjam'"))['total'];

$terbaru = mysqli_query($koneksi, "SELECT peminjaman.*, buku.judul, anggota.nama
    FROM peminjaman
    JOIN buku ON peminjaman.id_buku = buku.id_buku
    JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota
    ORDER BY peminjaman.id_peminjaman DESC
    LIMIT 5");
?>

<section class="hero">
    <h1>Selamat Datang di Lectorium</h1>
    <p>Kelola data buku, anggota, dan transaksi peminjaman perpustakaan dalam satu sistem web sederhana.</p>
</section>

<section class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon"><i data-lucide="book-open"></i></div>
        <div class="stat-title">Total Buku</div>
        <div class="stat-number"><?= $total_buku ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i data-lucide="users"></i></div>
        <div class="stat-title">Total Anggota</div>
        <div class="stat-number"><?= $total_anggota ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i data-lucide="file-text"></i></div>
        <div class="stat-title">Total Peminjaman</div>
        <div class="stat-number"><?= $total_peminjaman ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i data-lucide="clock-3"></i></div>
        <div class="stat-title">Sedang Dipinjam</div>
        <div class="stat-number"><?= $total_dipinjam ?></div>
    </div>
</section>

<section class="card">
    <div class="card-header-row">
        <div>
            <h2 class="card-title">Peminjaman Terbaru</h2>
            <p class="card-subtitle">Ringkasan transaksi peminjaman buku terakhir.</p>
        </div>
        <a href="peminjaman_tambah.php" class="btn btn-primary"><i data-lucide="plus"></i> Tambah Peminjaman</a>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Judul Buku</th>
                    <th>Anggota</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($terbaru)) : ?>
                <tr>
                    <td><strong><?= htmlspecialchars($row['judul']) ?></strong></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= $row['tanggal_pinjam'] ?></td>
                    <td><?= $row['tanggal_kembali'] ?></td>
                    <td><?= badgeStatus($row['status']) ?></td>
                </tr>
                <?php endwhile; ?>

                <?php if (mysqli_num_rows($terbaru) == 0) : ?>
                <tr>
                    <td colspan="5" class="empty-state">Belum ada data peminjaman.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include 'footer.php'; ?>
