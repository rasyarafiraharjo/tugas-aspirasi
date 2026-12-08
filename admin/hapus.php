
<?php
session_start();
require "../koneksi.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$jenis = $_POST['jenis'] ?? '';

if ($id <= 0 || !in_array($jenis, ['aspirasi', 'pengaduan'], true)) {
    die("Permintaan tidak valid.");
}

$sql = "DELETE FROM $jenis WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) > 0) {
    header("Location: data_" . $jenis . ".php?status=hapus");
} else {
    header("Location: data_" . $jenis . ".php?status=gagal");
}
exit;
?>
