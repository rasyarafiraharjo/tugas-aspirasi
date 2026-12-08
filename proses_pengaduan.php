
<?php
session_start();
require "koneksi.php";

// Pastikan pengguna sudah login
if (!isset($_SESSION['nama']) || !isset($_SESSION['email'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = $_SESSION['nama'];
    $email = $_SESSION['email'];
    $jenis = trim($_POST['jenis'] ?? '');
    $bagian = trim($_POST['bagian'] ?? '');
    $isi = trim($_POST['isi'] ?? '');

    // Validasi kategori pengaduan
    $jenisValid = [
        "Sarana Sekolah",
        "Prasarana Sekolah"
    ];

    if (
        !in_array($jenis, $jenisValid, true) ||
        $bagian == "" ||
        $isi == ""
    ) {
        die("Data pengaduan tidak valid.");
    }

    // Simpan pengaduan ke database
    $sql = "INSERT INTO pengaduan
            (nama, email, jenis, bagian, isi)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Query gagal: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $nama,
        $email,
        $jenis,
        $bagian,
        $isi
    );

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);

        header("Location: terima_pengaduan.php");
        exit;
    } else {
        echo "Gagal menyimpan pengaduan: " .
             mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);

} else {
    header("Location: pengaduan.php");
    exit;
}
?>
