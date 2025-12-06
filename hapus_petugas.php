<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}
include "koneksi.php";

$id = $_GET['id'];

if (isset($id)) {
    $hapus = mysqli_query($koneksi, "DELETE FROM petugas WHERE id='$id'");

    if ($hapus) {
        echo "<script>alert('Data berhasil dihapus!');window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data: " . mysqli_error($koneksi) . "');window.location='dashboard.php';</script>";
    }
} else {
    header("Location: dashboard.php");
}
?>
