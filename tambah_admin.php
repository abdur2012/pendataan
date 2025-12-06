<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
include "koneksi.php";

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if ($username === '' || $password === '') {
        $error = 'Semua field wajib diisi.';
    } else {
        // NOTE: storing plain-text password as requested by user earlier. This is insecure.
        $stmt = mysqli_prepare($koneksi, "INSERT INTO admin (username, password) VALUES (?, ?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'ss', $username, $password);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            header('Location: admin_list.php');
            exit;
        } else {
            $error = 'Gagal membuat admin.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Admin</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; margin: 0; background: #f4f6f8; color: #222; }
        .container { max-width:600px; margin:56px auto; padding:22px; background:#fff; border-radius:10px; box-shadow:0 6px 20px rgba(15,15,15,0.04); }
        label { display:block; margin-bottom:6px; font-weight:600; }
        input[type="text"], input[type="password"] { width:100%; padding:10px 12px; border-radius:8px; border:1px solid #e0e6eb; margin-bottom:12px; }
        .btn-primary { background:#004d00; color:#fff; padding:10px 14px; border-radius:8px; border:0; font-weight:700; cursor:pointer; }
        .error { color:#c0392b; margin-bottom:10px; }
    </style>
</head>
<body>
    <main class="container">
        <h2>Tambah Admin</h2>
        <?php if ($error): ?><div class="error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <form method="post" action="">
            <label>Username</label>
            <input type="text" name="username" required>
            <label>Password</label>
            <input type="password" name="password" required>
            <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:8px;">
                <a href="admin_list.php" class="btn-white btn" style="text-decoration:none;padding:8px 12px;border:1px solid #ddd;color:#333;border-radius:8px;">Batal</a>
                <button class="btn-primary" type="submit">Simpan</button>
            </div>
        </form>
    </main>
</body>
</html>
