<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['role'] != 'admin') {
    header("Location: dashboard_user.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="style/dashboard.css">
</head>

<body class="admin-dashboard">
    <div class="navbar">
        <div class="navbar-title">Dashboard Admin Alumni</div>
        <div class="navbar-actions">
            <a href="tambah.php" class="add-btn">Tambah Data</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <div class="content">
        <div class="table-header">
            <h2>Data Alumni</h2>
        </div>

        <?php
        $data = mysqli_query($koneksi, "SELECT * FROM alumni");
        $total = mysqli_num_rows($data);
        ?>

        <?php if ($total > 0): ?>
            <table class="alumni-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Angkatan</th>
                        <th>Jurusan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $data = mysqli_query($koneksi, "SELECT * FROM alumni");
                    while ($d = mysqli_fetch_array($data)) {
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($d['nama']) ?></td>
                            <td><?= htmlspecialchars($d['angkatan']) ?></td>
                            <td><?= htmlspecialchars($d['jurusan']) ?></td>
                            <td>
                                <div class="action-links">
                                    <a href="edit.php?id=<?= htmlspecialchars($d['id_alumni']) ?>" class="edit-btn">Edit</a>
                                    <a href="delete.php?id=<?= htmlspecialchars($d['id_alumni']) ?>" class="delete-btn" onclick="return confirm('Hapus?')">Hapus</a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state">
                <p>📭 Belum ada data alumni</p>
                <a href="tambah.php" class="add-btn">+ Tambah Data Pertama</a>
            </div>
        <?php endif; ?>
        <div class="footer">© 2026 Juan, All rights reserved, Copyright © 2026 Manajemen Data Alumni</div>
    </div>
</body>

</html>