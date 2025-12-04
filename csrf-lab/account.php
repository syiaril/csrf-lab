<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

$csrf = bin2hex(random_bytes(16));
$_SESSION['fake_csrf'] = $csrf;
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="assets/style.css">
    <title>Akun Admin</title>
</head>
<body>

<div class="container">
    <h2>👤 DASHBOARD ADMIN</h2>

    <p>Email saat ini:<br>
    <b style="color:#7afcff"><?= $_SESSION['email']; ?></b></p>

    <h3>Ubah Email</h3>
    <form action="change-email.php" method="POST">
        <input type="hidden" name="csrf" value="<?= $csrf ?>">
        <input name="email" placeholder="email baru..." required>
        <button>Ubah Email</button>
    </form>

    <br>
    <a href="logout.php">Logout</a>
</div>

</body>
</html>
