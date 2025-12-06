<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $pt = $_POST['pt'];
    $pppmi = $_POST['pppmi'];
    $prcpmi = $_POST['prcpmi'];
    $jabatan = $_POST['jabatan'];
    $nomor_surat_tugas = $_POST['nomor_surat_tugas'];
    $nomor_surat_kuasa = $_POST['nomor_surat_kuasa'];
    $tanggal_surat = $_POST['tanggal_surat'];
    $pemberi_tugas_kuasa = $_POST['pemberi_tugas_kuasa'];

    $query = "INSERT INTO petugas 
        (pt, pppmi, prcpmi, jabatan, nomor_surat_tugas, nomor_surat_kuasa, tanggal_surat, pemberi_tugas_kuasa) 
        VALUES 
        ('$pt', '$pppmi', '$prcpmi', '$jabatan', '$nomor_surat_tugas', '$nomor_surat_kuasa', '$tanggal_surat', '$pemberi_tugas_kuasa')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil disimpan!');window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Data Petugas</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="navbar">
        <div class="brand">
            <div class="logo">RP</div>
            <div>
                <h1>Rekap Data Petugas</h1>
                <div style="font-size:12px;color:#004d00;opacity:0.9;">Sistem Pendataan Petugas</div>
            </div>
        </div>
        <div class="nav-actions">
            <div style="display:flex;align-items:center;gap:8px;padding-right:6px;">
                <span class="user-label">Halo,</span>
                <span style="font-weight:700;color:#004d00"><?php echo htmlspecialchars(
                    isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest'
                ); ?></span>
            </div>
            <a class="btn btn-white" href="dashboard.php">Kembali</a>
            <a class="btn btn-primary" href="logout.php">Logout</a>
        </div>
    </header>

    <main class="container">
        <h2>Tambah Data Petugas Rekrut CPMI</h2>
        <div class="form-card">
            <form method="POST">
                <label>PT</label>
                <input type="text" name="pt" required>

                <label>PPPMI</label>
                <input type="text" name="pppmi" required>

                <label>PRCPMI</label>
                <input type="text" name="prcpmi" required>

                <label>Jabatan</label>
                <input type="text" name="jabatan" required>

                <label>Nomor Surat Tugas</label>
                <input type="text" name="nomor_surat_tugas" required>

                <label>Nomor Surat Kuasa</label>
                <input type="text" name="nomor_surat_kuasa">

                <label>Tanggal Surat</label>
                <input type="date" name="tanggal_surat" required>

                <label>Pemberi Tugas / Kuasa</label>
                <input type="text" name="pemberi_tugas_kuasa" required>

                <div class="form-actions">
                    <button class="btn btn-primary" type="submit" name="simpan">Simpan</button>
                    <a class="btn btn-white" href="dashboard.php">Batal</a>
                </div>
            </form>
        </div>
    </main>
    <script src="assets/app.js"></script>
</body>
</html>
