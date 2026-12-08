
<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nama == "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Nama atau email tidak valid.");
    }

    $_SESSION['nama'] = $nama;
    $_SESSION['email'] = $email;

    header("Location: pilihan.php");
    exit;
}

header("Location: index.php");
exit;
?>
