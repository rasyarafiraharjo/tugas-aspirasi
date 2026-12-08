
<?php
session_start();

if (!isset($_SESSION['nama'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Terima Kasih atas Aspirasi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container sukses">

    <div class="ikon">✅</div>

    <h2>Terima Kasih!</h2>

    <p class="deskripsi">
        Terima kasih atas aspirasinya.
        <br><br>
        Aspirasi Anda sangat berarti
        untuk kemajuan dan perkembangan sekolah.
    </p>

    <a href="pilihan.php" class="tombol">
        Kembali ke Beranda
    </a>

</div>

</body>
</html>
