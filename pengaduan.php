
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
    <title>Pengaduan Sekolah</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="ikon">📢</div>

    <h2>Pengaduan Sekolah</h2>

    <p class="deskripsi">
        Laporkan masalah sarana atau prasarana sekolah.
    </p>

    <form action="proses_pengaduan.php" method="POST">

        <label>Nama Pengirim</label>
        <input type="text"
               value="<?php echo htmlspecialchars($_SESSION['nama']); ?>"
               readonly>

        <label>Email</label>
        <input type="email"
               value="<?php echo htmlspecialchars($_SESSION['email']); ?>"
               readonly>

        <label>Jenis Pengaduan</label>
        <select name="jenis" required>
            <option value="">Pilih jenis pengaduan</option>
            <option value="Sarana Sekolah">Sarana Sekolah</option>
            <option value="Prasarana Sekolah">Prasarana Sekolah</option>
        </select>

        <label>Bagian yang Diadukan</label>
        <input type="text" name="bagian"
               placeholder="Contoh: meja, kursi, toilet"
               required>

        <label>Isi Pengaduan</label>
        <textarea name="isi"
                  placeholder="Jelaskan masalah yang dilaporkan..."
                  required></textarea>

        <button type="submit">Kirim Pengaduan</button>

    </form>

    <a href="pilihan.php" class="tombol tombol-abu">
        Kembali
    </a>

</div>

</body>
</html>
