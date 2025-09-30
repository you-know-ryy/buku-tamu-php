<?php
include "config.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM tamu WHERE id=$id");
    $data = mysqli_fetch_assoc($result);
}

if (isset($_POST['hapus'])) {
    $delete = mysqli_query($conn, "DELETE FROM tamu WHERE id=$id");
    if ($delete) {
        header("Location: lihat.php");
        exit;
    } else {
        echo "Gagal hapus data!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Hapus Data</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h2>Konfirmasi Hapus</h2>
  <p>Anda yakin ingin menghapus data tamu <b><?= $data['nama']; ?></b> ?</p>
  <form method="POST" class="actions">
      <button type="submit" name="hapus" class="btn-delete">Hapus</button>
      <a href="lihat.php" class="btn-cancel">Batal</a>
  </form>
</div>
</body>
</html>
