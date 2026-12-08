 
<?php
session_start();

if (isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<div class="login-box">
    <h2>ADMIN LOGIN</h2>
    <p>Pengelolaan Aspirasi dan Pengaduan Sekolah</p>

    <form action="proses_admin.php" method="POST">
        <label>username</label>
        <input type="text" name="username"
               placeholder="Masukkan username" required>

        <label>password</label>
        <input type="password" name="password"
               placeholder="Masukkan password" required>

        <button type="submit">Masuk Dashboard</button>
    </form>
</div>

</body>
</html>
