
<?php
session_start();
require "../koneksi.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

$jumlah_aspirasi = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM aspirasi")
)['total'];

$jumlah_pengaduan = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM pengaduan")
)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<div class="sidebar">
    <h2>ADMIN PANEL</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="data_aspirasi.php">Data Aspirasi</a>
    <a href="data_pengaduan.php">Data Pengaduan</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <h1>Dashboard Admin</h1>
    <p>Selamat datang di halaman pengelolaan sekolah.</p>

    <div class="cards">
        <div class="card">
            <h3>Total Aspirasi</h3>
            <h1><?= $jumlah_aspirasi ?></h1>
        </div>

        <div class="card">
            <h3>Total Pengaduan</h3>
            <h1><?= $jumlah_pengaduan ?></h1>
        </div>
    </div>

    <h2>Kelola Data Pengguna</h2>
    <p>Pilih menu di sebelah kiri untuk melihat pesan yang masuk.</p>
</div>

</body>
</html>
