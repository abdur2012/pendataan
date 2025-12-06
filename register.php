<?php
session_start();
include 'koneksi.php';

$errors = [];
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $password2 = isset($_POST['password2']) ? $_POST['password2'] : '';

    if ($username === '' || $password === '' ) {
        $errors[] = 'Username dan password wajib diisi.';
    }
    if ($password !== $password2) {
        $errors[] = 'Password dan konfirmasi tidak cocok.';
    }

    if (empty($errors)) {
        // check if username exists
        $stmt = mysqli_prepare($koneksi, "SELECT id FROM admin WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = 'Username sudah terdaftar.';
            mysqli_stmt_close($stmt);
        } else {
            mysqli_stmt_close($stmt);
            // store plain password (per request). Note: storing plain passwords is insecure.
            $ins = mysqli_prepare($koneksi, "INSERT INTO admin (username, password) VALUES (?, ?)");
            mysqli_stmt_bind_param($ins, 'ss', $username, $password);
            if (mysqli_stmt_execute($ins)) {
                $success = true;
            } else {
                $errors[] = 'Gagal menyimpan akun: ' . mysqli_error($koneksi);
            }
            mysqli_stmt_close($ins);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register Admin</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <main class="login-hero">
        <div class="login-card">
            <h2>Daftar Admin</h2>

            <?php if ($success): ?>
                <div style="color:green;font-weight:700;margin-bottom:12px;">Akun berhasil dibuat. <a href="index.php">Login sekarang</a></div>
            <?php else: ?>

                <?php if (!empty($errors)): ?>
                    <div style="color:#c0392b;font-weight:700;margin-bottom:12px;">
                        <?php foreach ($errors as $err) { echo htmlspecialchars($err) . '<br>'; } ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="pill">
                        <div class="icon">👤</div>
                        <input type="text" name="username" placeholder="Username" required value="<?php echo isset($username)?htmlspecialchars($username):''; ?>">
                    </div>
                    <div class="pill">
                        <div class="icon">🔒</div>
                        <input type="password" name="password" placeholder="Password" required>
                    </div>
                    <div class="pill">
                        <div class="icon">🔒</div>
                        <input type="password" name="password2" placeholder="Konfirmasi Password" required>
                    </div>

                    <button class="login-btn" type="submit">DAFTAR</button>
                    <div class="login-sub">Sudah punya akun? <a href="index.php">Login di sini</a></div>
                </form>

            <?php endif; ?>
        </div>
    </main>
    <script src="assets/app.js"></script>
</body>
</html>
