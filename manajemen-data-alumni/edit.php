<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: dashboard_user.php");
    exit;
}

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM alumni WHERE id_alumni='$id'");
$d = mysqli_fetch_array($data);

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $angkatan = $_POST['angkatan'];
    $jurusan = $_POST['jurusan'];

    mysqli_query($koneksi, "UPDATE alumni SET 
        nama='$nama',
        angkatan='$angkatan',
        jurusan='$jurusan'
        WHERE id_alumni='$id'
    ");

    header("Location: dashboard_admin.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Alumni</title>
    <link rel="stylesheet" href="style/edit.css">
</head>
<body>
    <div class="container">
        <h2>Edit Data Alumni</h2>
        <form method="POST" class="form-box">
            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($d['nama']) ?>" required>
            </div>
            <div class="form-group">
                <label for="angkatan">Angkatan</label>
                <input type="text" id="angkatan" name="angkatan" value="<?= htmlspecialchars($d['angkatan']) ?>" required>
            </div>
            <div class="form-group">
                <label for="jurusan">Jurusan</label>
                <input type="text" id="jurusan" name="jurusan" value="<?= htmlspecialchars($d['jurusan']) ?>" required>
            </div>
            <div class="buttons">
                <button type="submit" name="submit" class="btn-primary">Update</button>
                <a href="dashboard_admin.php" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
    <div class="footer">© 2026 Juan, All rights reserved, Copyright © 2026 Manajemen Data Alumni</div>
</body>
</html>