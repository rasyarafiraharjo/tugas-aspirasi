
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
    <title>Pilih Layanan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="ikon">📋</div>

    <h2>Pilih Layanan</h2>

    <p class="deskripsi">
        Halo, <?php echo htmlspecialchars($_SESSION['nama']); ?>!
        <br>
        Silakan pilih layanan yang ingin digunakan.
    </p>

    <a href="aspirasi.php" class="pilihan">
        <span>💡</span>
        <h3>Aspirasi</h3>
        <p>Sampaikan ide dan saran untuk sekolah.</p>
    </a>

    <a href="pengaduan.php" class="pilihan">
        <span>📢</span>
        <h3>Pengaduan</h3>
        <p>Laporkan masalah di lingkungan sekolah.</p>
    </a>

    <a href="index.php" class="tombol tombol-abu">
        Kembali
    </a>

</div>

</body>
</html>
