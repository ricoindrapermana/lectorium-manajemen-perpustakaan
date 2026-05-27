<?php
include 'protect.php';
include 'koneksi.php';

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM anggota WHERE id_anggota='$id'");

echo "<script>alert('Data anggota berhasil dihapus'); window.location='anggota.php';</script>";
?>
