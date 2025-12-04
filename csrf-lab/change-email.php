<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    die("Kamu harus login.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $new_email = $_POST['email'] ?? "";

    if ($new_email) {
        $_SESSION['email'] = $new_email;

        $flag = file_get_contents("flag.txt");
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <link rel="stylesheet" href="assets/style.css">
            <title>Flag</title>
        </head>
        <body>

        <div class="container">
            <h2>✅ Email Berhasil Diubah!</h2>
            <p>Email baru: <b style="color:#7afcff"><?= $new_email ?></b></p>

            <div class="flag-box">
                <h3>🎉 FLAG</h3>
                <p><?= $flag ?></p>
            </div>

            <br>
            <a href="account.php">Kembali</a>
        </div>

        </body>
        </html>
        <?php
        exit;
    } else {
        echo "Email tidak valid";
    }

} else {
    echo "Metode tidak valid!";
}
?>
