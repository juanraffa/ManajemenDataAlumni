<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $angkatan = $_POST['angkatan'];
    $jurusan = $_POST['jurusan'];

    mysqli_query($koneksi, "INSERT INTO alumni VALUES ('', '$nama', '$angkatan', '$jurusan')");

    header("Location: dashboard_" . $_SESSION['role'] . ".php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Alumni</title>
    <link rel="stylesheet" href="style/tambah.css">
</head>
<body>
    <div class="container">
        <h2>Tambah Data Alumni</h2>
        <form method="POST" class="form-box">
            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" placeholder="Masukkan nama alumni" required>
            </div>
            <div class="form-group">
                <label for="angkatan">Angkatan</label>
                <input type="text" id="angkatan" name="angkatan" placeholder="Contoh: 2020" required>
            </div>
            <div class="form-group">
                <label for="jurusan">Jurusan</label>
                <input type="text" id="jurusan" name="jurusan" placeholder="Masukkan jurusan" required>
            </div>
            <div class="buttons">
                <button type="submit" name="submit" class="btn-primary">Simpan</button>
                <a href="dashboard_<?= $_SESSION['role'] ?>.php" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
    <div class="footer">© 2026 Juan, All rights reserved, Copyright © 2026 Manajemen Data Alumni</div>
</body>
</html>