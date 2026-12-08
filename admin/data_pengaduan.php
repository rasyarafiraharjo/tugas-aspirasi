
<?php
session_start();
require "../koneksi.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

function aman($data) {
    return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
}

$result = mysqli_query($conn, "SELECT * FROM pengaduan ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pengaduan</title>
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
    <h1>Data Pengaduan Siswa</h1>

    <div class="table-box">
        <table>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Jenis</th>
                <th>Bagian</th>
                <th>Isi Pengaduan</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>

            <?php $no = 1; ?>

            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= aman($row['nama']) ?></td>
                <td><?= aman($row['email']) ?></td>
                <td><?= aman($row['jenis']) ?></td>
                <td><?= aman($row['bagian']) ?></td>
                <td><?= nl2br(aman($row['isi'])) ?></td>
                <td><?= aman($row['tanggal']) ?></td>
                <td>
                    <form action="hapus.php" method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus pengaduan ini?')">
                        <input type="hidden" name="id"
                               value="<?= (int)$row['id'] ?>">
                        <input type="hidden" name="jenis"
                               value="pengaduan">
                        <button class="hapus" type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>

        </table>
    </div>
</div>

</body>
</html>
