<?php
$level_akses = "user"; // tentukan level
include "cek.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman User</title>
</head>
<body>
<h2>Dashboard Halaman User</h2>
<p>Selamat datang, <?php echo $_SESSION['username']; ?></p>
<i>ISI MENU DAN KONTEN HALAMAN USER DISINI</i><br>
<a href="logout.php">Logout</a>
</body>
</html>