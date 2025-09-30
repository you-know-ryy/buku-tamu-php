<?php
include "config.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM tamu WHERE id=$id");
    $data = mysqli_fetch_assoc($result);
}

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $pesan = $_POST['pesan'];

    $update = mysqli_query($conn, "UPDATE tamu SET nama='$nama', email='$email', pesan='$pesan' WHERE id=$id");

    if ($update) {
        header("Location: lihat.php");
        exit;
    } else {
        echo "Gagal update data!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Edit Data Tamu</h2>
<form method="POST">
    <label>Nama</label><br>
    <input type="text" name="nama" value="<?= $data['nama']; ?>"><br>

    <label>Email</label><br>
    <input type="email" name="email" value="<?= $data['email']; ?>"><br>

    <label>Pesan</label><br>
    <textarea name="pesan"><?= $data['pesan']; ?></textarea><br>
    <button type="submit" name="update">Update</button>
</form>
</div>

    
</body>
</html>
