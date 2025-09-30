<?php
include "config.php";

if (isset($_POST['reset'])) {
    $username = $_POST['username'];
    $new_pass = $_POST['new_password'];

    // hash password baru
    $hashed = password_hash($new_pass, PASSWORD_DEFAULT);

    $sql = "UPDATE users SET password='$hashed' WHERE username='$username'";
    if (mysqli_query($conn, $sql)) {
        $success = "Password berhasil direset. <a href='login.php'>Login lagi</a>";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lupa Password</title>
    <link rel="stylesheet" href="style.css"> <!-- css umum -->
    <link rel="stylesheet" href="auth.css">   <!-- css untuk login/register/forgot -->
</head>
<body>
    <div class="container">
        <h2>🔑 Lupa Password</h2>

        <?php if (!empty($success)) echo "<p style='color:green'>$success</p>"; ?>
        <?php if (!empty($error)) echo "<p style='color:red'>$error</p>"; ?>

        <form method="post">
            <label>Username:</label><br>
            <input type="text" name="username" required><br><br>

            <label>Password baru:</label><br>
            <input type="password" name="new_password" required><br><br>

            <button type="submit" name="reset">Reset Password</button>
        </form>

        <br>
        <a href="login.php">⬅ Kembali ke Login</a>
    </div>
</body>
</html>
