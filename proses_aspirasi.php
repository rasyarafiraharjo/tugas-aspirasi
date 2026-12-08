
<?php
session_start();
require "koneksi.php";

if (!isset($_SESSION['nama']) || !isset($_SESSION['email'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = $_SESSION['nama'];
    $email = $_SESSION['email'];
    $kategori = trim($_POST['kategori'] ?? '');
    $isi = trim($_POST['isi'] ?? '');

    if ($kategori == "" || $isi == "") {
        die("Semua data harus diisi.");
    }

    $sql = "INSERT INTO aspirasi
            (nama, email, kategori, isi)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Query gagal: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $nama,
        $email,
        $kategori,
        $isi
    );

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: terima_aspirasi.php");
        exit;
    } else {
        echo "Gagal menyimpan aspirasi: " .
             mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);

} else {
    header("Location: aspirasi.php");
    exit;
}
?>
