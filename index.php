<?php
session_start();
include "koneksi.php";

// Process login on any POST (use prepared statement comparing plain password)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? $_POST['username'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    $stmt = mysqli_prepare($koneksi, "SELECT username FROM admin WHERE username = ? AND password = ? LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'ss', $username, $password);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            // login success
            $_SESSION['username'] = $username;
            mysqli_stmt_close($stmt);
            header("Location: dashboard.php");
            exit;
        }
        mysqli_stmt_close($stmt);
    }

    // failure message
    echo "<script>alert('Username atau password salah!');</script>";
    echo "<div style='text-align:center;color:#c0392b;font-weight:700;margin-top:12px;'>Username atau password salah!</div>";
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Petugas</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <main class="login-hero">  
        <div class="login-card">
            <h2>USER LOGIN</h2>
            <form method="POST">
                <div class="pill">
                    <div class="icon">👤</div>
                    <input id="username" type="text" name="username" placeholder="Username" required>
                </div>

                <div class="pill">
                    <div class="icon">🔒</div>
                    <input id="password" type="password" name="password" placeholder="Password" required>
                </div>

                <button class="login-btn" type="submit" name="login">LOGIN</button>
                <div class="login-sub">Masuk untuk mengelola data petugas</div>
                <div style="margin-top:12px;font-size:14px;color:#004d00;">
                    Belum punya akun? <a href="register.php" style="font-weight:700;color:#004d00;text-decoration:underline;">Daftar di sini</a>
                </div>
            </form>
        </div>
    </main>
    <script src="assets/app.js"></script>
</body>
</html>
