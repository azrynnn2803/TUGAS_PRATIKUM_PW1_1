<?php
require 'config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul   = trim($_POST['judul'] ?? '');
    $penulis = trim($_POST['penulis'] ?? '');
    $edisi   = trim($_POST['edisi'] ?? '');
    $stok    = (int)($_POST['stok'] ?? 0);

    if ($judul === '' || $penulis === '' || $edisi === '' || $stok < 0) {
        $error = "Lengkapi semua field dan pastikan stok tidak negatif.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO buku (judul, penulis, edisi, stok) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssi", $judul, $penulis, $edisi, $stok);
        mysqli_stmt_execute($stmt);
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 30px auto; padding: 0 16px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        button { margin-top: 16px; padding: 10px 16px; background: #2563eb; color: #fff; border: none; border-radius: 6px; cursor: pointer; }
        .err { color: #dc2626; margin-top: 10px; }
    </style>
</head>
<body>
    <h2>Tambah Buku Baru</h2>
    <?php if ($error): ?><p class="err"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="POST">
        <label>Judul Buku</label>
        <input type="text" name="judul" required>

        <label>Penulis</label>
        <input type="text" name="penulis" required>

        <label>Edisi Buku</label>
        <input type="text" name="edisi" placeholder="Contoh: Edisi 1" required>

        <label>Jumlah Stok</label>
        <input type="number" name="stok" min="0" value="1" required>

        <button type="submit">Simpan</button>
        <a href="index.php" style="margin-left:10px;">Kembali</a>
    </form>
</body>
</html>