<?php
session_start();
include "config.php";
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$nama  = $_POST['nama'];
$email = $_POST['email'];
$pesan = $_POST['pesan'];
$tanggal = str_replace('T', ' ', $_POST['tanggal']) . ':00';

$sql = "INSERT INTO tamu (nama, email, pesan, tanggal) VALUES ('$nama', '$email', '$pesan', '$tanggal')";
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Hasil Simpan</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <?php if (mysqli_query($conn, $sql)): ?>
      <h2>Sukses!</h2>
      <p class="success">Pesan berhasil disimpan.</p>
      <a href="lihat.php" class="btn">Lihat Buku Tamu</a>
  <?php else: ?>
      <h2>Terjadi Kesalahan</h2>
      <p class="error">Error: <?= mysqli_error($conn); ?></p>
      <a href="index.php" class="btn">Kembali Isi Buku Tamu</a>
  <?php endif; ?>
</div>
</body>
</html>
