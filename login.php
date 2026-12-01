
<?php
session_start();

require_once 'classes/Authentication.php';

$auth = new Authentication();

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $user = $auth->login($email, $password);

    if ($user) {

        $_SESSION['id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        header("Location: index.php");
        exit;

    } else {
        $pesan = "Email atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-container">

    <div class="login-card">

        <h1>Perpustakaan</h1>
        <p class="login-subtitle">Silakan login untuk masuk ke aplikasi</p>

        <?php if (isset($pesan)) : ?>
            <p class="error-message">
                <?= htmlspecialchars($pesan); ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <label>Email</label>
            <input type="email" name="email"
                   placeholder="Masukkan email"
                   required>

            <label>Password</label>
            <input type="password" name="password"
                   placeholder="Masukkan password"
                   required>

            <button type="submit" name="login">
                Login
            </button>

        </form>

    </div>

</div>

</body>
</html>
