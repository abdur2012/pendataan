<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
include "koneksi.php";

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Admin</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; margin: 0; background: #f4f6f8; color: #222; }
        .navbar { display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; background: #39FF14; color: #fff; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .navbar .brand { display:flex; align-items:center; gap:12px; }
        .brand .logo { width:36px; height:36px; border-radius:6px; background: rgba(255,255,255,0.15); display:flex; align-items:center; justify-content:center; font-weight:700; color:#004d00; }
        .navbar h1 { font-size:18px; margin:0; color:#004d00; }
        .nav-actions { display:flex; gap:10px; align-items:center; }
        .btn { display:inline-block; padding:8px 12px; border-radius:6px; text-decoration:none; font-weight:600; border:0; cursor:pointer; }
        .btn-primary { background:#004d00; color:#fff; }
        .btn-white { background:#fff; color:#004d00; border:1px solid rgba(0,0,0,0.06); }
        .container { max-width:900px; margin:28px auto; padding:18px; background:#fff; border-radius:10px; box-shadow:0 6px 20px rgba(15,15,15,0.04); }
        table { width:100%; border-collapse:collapse; }
        th, td { padding:10px 12px; text-align:left; border-bottom:1px solid #eef2f6; }
        th { background:#28a745; color:#fff; font-weight:700; }
        a.action-link { color:#006633; text-decoration:none; font-weight:600; }
        a.action-link.delete { color:#c0392b; }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="brand">
            <div class="logo">RP</div>
            <div>
                <h1>Manajemen Admin</h1>
                <div style="font-size:12px;color:#004d00;opacity:0.9;">Kelola akun administrator</div>
            </div>
        </div>
        <div class="nav-actions">
            <div style="display:flex;align-items:center;gap:8px;padding-right:6px;">
                <span style="font-weight:700;color:#004d00"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
            </div>
            <a class="btn btn-white" href="dashboard.php">Kembali</a>
            <a class="btn btn-primary" href="logout.php">Logout</a>
        </div>
    </header>

    <main class="container">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
            <h2 style="margin:0;">Daftar Admin</h2>
            <a class="btn btn-primary" href="tambah_admin.php">+ Tambah Admin</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;
            $q = mysqli_query($koneksi, "SELECT id, username FROM admin ORDER BY id DESC");
            while ($row = mysqli_fetch_assoc($q)) {
                $id = (int)$row['id'];
                $user = htmlspecialchars($row['username']);
                echo "<tr>\n";
                echo "<td>{$no}</td>\n";
                echo "<td>{$user}</td>\n";
                echo "<td><a class='action-link' href='edit_admin.php?id={$id}'>Edit</a> | <a class='action-link delete' href='hapus_admin.php?id={$id}' onclick=\"return confirm('Yakin ingin menghapus admin ini?')\">Hapus</a></td>\n";
                echo "</tr>\n";
                $no++;
            }
            ?>
            </tbody>
        </table>
    </main>
</body>
</html>
