 <?php
session_start();
include "config.php";

// cek session login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$result = mysqli_query($conn, "SELECT * FROM tamu ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Buku Tamu</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <span class="nav-brand">Buku Tamu</span> 
        <div class="nav-links">
          <a href="index.php" class="nav-button">Isi Buku Tamu</a>
          <a href="logout.php" class="nav-button logout-button">Logout</a>
        </div>
    </nav>

    <div class="table-container">
    <h2>Daftar Buku Tamu</h2>
    <div class="table-responsive"> 
      <table>
        <thead>
          <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Pesan</th>
            <th>Tanggal</th>
            <th>Opsi</th>
          </tr>
        </thead>
        <tbody>
          <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
              <tr>
                <td><?= htmlspecialchars($row['nama']); ?></td>
                <td><?= htmlspecialchars($row['email']); ?></td>
                <td><?= htmlspecialchars($row['pesan']); ?></td>
                <td><?= htmlspecialchars($row['tanggal']); ?></td>
                <td>
                  <a href="edit.php?id=<?= $row['id']; ?>" class="btn-edit">Edit</a> | 
                  <a href="delete.php?id=<?= $row['id']; ?>" class="btn-delete" onclick="return confirm('Yakin ingin hapus data ini?');">Hapus</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="5" style="text-align:center; padding: 20px;">Belum ada tamu yang tercatat</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>