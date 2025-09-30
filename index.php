<?php
include "config.php";
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buku Tamu</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    <div class="container">
    <!-- navbar-->
    <h2>Halo, <?= $_SESSION['username']; ?>!</h2>
    <a href="logout.php">Logout</a> | <a href="lihat.php">Lihat Buku Tamu</a>
    <hr>
    <h3>Isi Buku Tamu</h3>
    <form method="POST" action="simpan.php">
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>
        <label>tanggal:</label><br>
        <input name="tanggal" type="date" required></input><br><br>
        <label>Pesan:</label><br>
        <textarea name="pesan" rows="5" required></textarea><br><br>

        <button type="submit">Kirim</button>
    </form>
    </div>
</body>
</html>
