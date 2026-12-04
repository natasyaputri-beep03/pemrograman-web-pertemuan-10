<?php
session_start();

require 'koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($koneksi,
        'SELECT id_login, username, password_hash
         FROM login WHERE username = ? LIMIT 1'
    );

    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);

    $akun = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($akun && password_verify($password, $akun['password_hash'])) {

        session_regenerate_id(true);

        $_SESSION['id_login'] = (int) $akun['id_login'];
        $_SESSION['username'] = $akun['username'];

        header('Location: index.php');
        exit;

    } else {
        $error = 'Username atau password salah.';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-container">
    <div class="login-box">

        <h2>Login</h2>

        <?php if ($error !== ''): ?>
            <p class="error"><?= e($error) ?></p>
        <?php endif; ?>

        <form method="post">

            <label for="username">Username</label>
            <input id="username" name="username" required>

            <label for="password">Password</label>
            <input id="password" name="password"
                   type="password" required>

            <button type="submit">Masuk</button>

        </form>

    </div>
</div>

</body>
</html>