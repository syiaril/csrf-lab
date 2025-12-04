<?php
session_start();

if (isset($_SESSION['logged_in'])) {
    header("Location: account.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['username'] === "admin" && $_POST['password'] === "admin") {
        $_SESSION['logged_in'] = true;
        $_SESSION['email'] = "admin@example.com";
        header("Location: account.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="assets/style.css">
    <title>Login - CSRF Lab</title>
</head>
<body>

<div class="container">
    <h2>🔐 LOGIN</h2>

    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <label>Username</label><br>
        <input name="username" required>

        <label>Password</label><br>
        <input name="password" type="password" required>

        <button type="submit">Masuk</button>
    </form>
</div>

</body>
</html>
