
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
    <title>Terima Kasih sudah Melaporkan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container sukses">

    <div class="ikon">✅</div>

    <h2>Terima Kasih!</h2>

    <p class="deskripsi">
        Terima kasih sudah melaporkan.
        <br><br>
        Pengaduan Anda telah diterima
        dan akan menjadi bahan evaluasi
        bagi pihak sekolah.
    </p>

    <a href="pilihan.php" class="tombol">
        Kembali ke Beranda
    </a>

</div>

</body>
</html>
