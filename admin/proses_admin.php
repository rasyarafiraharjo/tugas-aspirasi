
<?php
session_start();

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// Akun admin untuk proyek sekolah
$user_admin = "admin";
$pass_admin = "admin1234";

if ($username === $user_admin && $password === $pass_admin) {

    session_regenerate_id(true);
    $_SESSION['admin'] = true;

    header("Location: dashboard.php");
    exit;

} else {
    echo "<script>
        alert('Username atau password salah!');
        window.location='login_admin.php';
    </script>";
}
?>
