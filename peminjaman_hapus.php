<?php
include 'protect.php';
include 'koneksi.php';

$id = $_GET['id'];

mysqli_begin_transaction($koneksi);

try {
    $data = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman='$id' FOR UPDATE");
    $row = mysqli_fetch_assoc($data);

    if ($row && $row['status'] == 'Dipinjam') {
        $id_buku = $row['id_buku'];
        mysqli_query($koneksi, "UPDATE buku SET stok = stok + 1 WHERE id_buku='$id_buku'");
    }

    mysqli_query($koneksi, "DELETE FROM peminjaman WHERE id_peminjaman='$id'");

    mysqli_commit($koneksi);
    echo "<script>alert('Data peminjaman berhasil dihapus'); window.location='peminjaman.php';</script>";
} catch (Exception $e) {
    mysqli_rollback($koneksi);
    echo "<script>alert('Data gagal dihapus'); window.location='peminjaman.php';</script>";
}
?>
