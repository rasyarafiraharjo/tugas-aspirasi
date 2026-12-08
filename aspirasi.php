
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
    <title>Aspirasi Sekolah</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="ikon">💡</div>

    <h2>Aspirasi untuk Sekolah</h2>

    <p class="deskripsi">
        Berikan ide dan saran terbaik Anda
        untuk kemajuan sekolah.
    </p>

    <form action="proses_aspirasi.php" method="POST">

        <label>Nama Pengirim</label>
        <input type="text"
               value="<?php echo htmlspecialchars($_SESSION['nama']); ?>"
               readonly>

        <label>Email</label>
        <input type="email"
               value="<?php echo htmlspecialchars($_SESSION['email']); ?>"
               readonly>

        <label>Kategori Aspirasi</label>
        <select name="kategori" required>
            <option value="">Pilih kategori</option>
            <option value="Kebersihan Sekolah">Kebersihan Sekolah</option>
            <option value="Fasilitas Sekolah">Fasilitas Sekolah</option>
            <option value="Kegiatan Sekolah">Kegiatan Sekolah</option>
            <option value="Pembelajaran">Pembelajaran</option>
            <option value="Lingkungan Sekolah">Lingkungan Sekolah</option>
            <option value="Lainnya">Lainnya</option>
        </select>

        <label>Isi Aspirasi</label>
        <textarea name="isi"
                  placeholder="Tuliskan aspirasi Anda..."
                  required></textarea>

        <button type="submit">Kirim Aspirasi</button>

    </form>

    <a href="pilihan.php" class="tombol tombol-abu">
        Kembali
    </a>

</div>

</body>
</html>
