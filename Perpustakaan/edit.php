<?php
require 'config.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($conn, "SELECT * FROM buku WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$buku = mysqli_fetch_assoc($res);

if (!$buku) {
    die("Data buku tidak ditemukan.");
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul   = trim($_POST['judul'] ?? '');
    $penulis = trim($_POST['penulis'] ?? '');
    $edisi   = trim($_POST['edisi'] ?? '');
    $stok    = (int)($_POST['stok'] ?? 0);

    if ($judul === '' || $penulis === '' || $edisi === '' || $stok < 0) {
        $error = "Data tidak valid.";
    } else {
        $upd = mysqli_prepare($conn, "UPDATE buku SET judul = ?, penulis = ?, edisi = ?, stok = ? WHERE id = ?");
        mysqli_stmt_bind_param($upd, "sssii", $judul, $penulis, $edisi, $stok, $id);
        mysqli_stmt_execute($upd);
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 30px auto; padding: 0 16px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        button { margin-top: 16px; padding: 10px 16px; background: #d97706; color: #fff; border: none; border-radius: 6px; cursor: pointer; }
        .err { color: #dc2626; margin-top: 10px; }
    </style>
</head>
<body>
    <h2>Update Buku (Stok / Edisi)</h2>
    <?php if ($error): ?><p class="err"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="POST">
        <label>Judul Buku</label>
        <input type="text" name="judul" value="<?= htmlspecialchars($buku['judul']) ?>" required>

        <label>Penulis</label>
        <input type="text" name="penulis" value="<?= htmlspecialchars($buku['penulis']) ?>" required>

        <label>Edisi Buku</label>
        <input type="text" name="edisi" value="<?= htmlspecialchars($buku['edisi']) ?>" required>

        <label>Jumlah Stok</label>
        <input type="number" name="stok" min="0" value="<?= (int)$buku['stok'] ?>" required>

        <button type="submit">Update Data</button>
        <a href="index.php" style="margin-left:10px;">Kembali</a>
    </form>
</body>
</html>