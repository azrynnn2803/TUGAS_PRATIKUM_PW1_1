<?php
require 'config.php';

$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($keyword !== '') {
    $stmt = mysqli_prepare($conn, "SELECT * FROM buku WHERE judul LIKE ? OR penulis LIKE ? OR edisi LIKE ? ORDER BY id DESC");
    $like = "%{$keyword}%";
    mysqli_stmt_bind_param($stmt, "sss", $like, $like, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conn, "SELECT * FROM buku ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan - CRUD Buku</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 30px auto; padding: 0 16px; background: #f5f7fa; }
        .top { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
        .btn { display: inline-block; padding: 8px 14px; text-decoration: none; border-radius: 6px; color: #fff; background: #2563eb; border: none; cursor: pointer; }
        .btn-edit { background: #d97706; padding: 6px 10px; font-size: 14px; }
        .btn-del { background: #dc2626; padding: 6px 10px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; }
        th, td { padding: 10px 12px; border-bottom: 1px solid #e5e7eb; text-align: left; }
        th { background: #1e293b; color: #fff; }
        input[type="text"] { padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; }
    </style>
</head>
<body>
    <h2>Sistem Manajemen Perpustakaan (CRUD)</h2>

    <div class="top">
        <a href="tambah.php" class="btn">+ Tambah Buku</a>
        <form method="GET">
            <input type="text" name="q" placeholder="Cari judul / penulis / edisi..." value="<?= htmlspecialchars($keyword) ?>">
            <button type="submit" class="btn">Cari</button>
            <?php if ($keyword !== ''): ?>
                <a href="index.php">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Edisi</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['judul']) ?></td>
                        <td><?= htmlspecialchars($row['penulis']) ?></td>
                        <td><?= htmlspecialchars($row['edisi']) ?></td>
                        <td><?= (int)$row['stok'] ?></td>
                        <td>
                            <a href="edit.php?id=<?= (int)$row['id'] ?>" class="btn btn-edit">Edit Stok/Edisi</a>
                            <a href="hapus.php?id=<?= (int)$row['id'] ?>" class="btn btn-del" onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6" style="text-align:center;">Belum ada data buku.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>