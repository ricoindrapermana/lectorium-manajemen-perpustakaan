<?php
include 'protect.php';
include 'koneksi.php';

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM buku WHERE id_buku='$id'");

echo "<script>alert('Data buku berhasil dihapus'); window.location='buku.php';</script>";
?>
