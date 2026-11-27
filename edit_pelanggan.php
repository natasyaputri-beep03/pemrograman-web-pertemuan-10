<?php
require 'koneksi.php';

$error = '';

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    exit('ID pelanggan tidak valid.');
}

$sql = 'SELECT * FROM pelanggan WHERE id_pelanggan = ?';
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$pelanggan = mysqli_fetch_assoc($hasil);

if (!$pelanggan) {
    exit('Pelanggan tidak ditemukan.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $alamat = trim($_POST['alamat']);
    $noHp = trim($_POST['no_hp']);
    $idJenis = (int) $_POST['id_jenis'];

    if ($nama === '') {
        $error = 'Nama pelanggan wajib diisi.';
    } else {
        $sql = 'UPDATE pelanggan
                SET id_jenis = ?, nama = ?, alamat = ?, no_hp = ?
                WHERE id_pelanggan = ?';

        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param(
            $stmt,
            'isssi',
            $idJenis,
            $nama,
            $alamat,
            $noHp,
            $id
        );

        mysqli_stmt_execute($stmt);

        header('Location: pelanggan.php');
        exit;
    }
}

$sqlJenis = 'SELECT id_jenis, jenis FROM jenis_pelanggan ORDER BY id_jenis';
$hasilJenis = mysqli_query($koneksi, $sqlJenis);
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Edit Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Edit Pelanggan</h1>

<?php if ($error !== ''): ?>
    <p><?= e($error) ?></p>
<?php endif; ?>

<form method="post">
    <p>
        <label>Nama Pelanggan</label><br>
        <input type="text" name="nama"
               value="<?= e($pelanggan['nama']) ?>" required>
    </p>

    <p>
        <label>Alamat</label><br>
        <textarea name="alamat"><?= e($pelanggan['alamat']) ?></textarea>
    </p>

    <p>
        <label>Nomor HP</label><br>
        <input type="text" name="no_hp"
               value="<?= e($pelanggan['no_hp']) ?>">
    </p>

    <p>
        <label>Jenis Pelanggan</label><br>
        <select name="id_jenis" required>
            <?php while ($jenis = mysqli_fetch_assoc($hasilJenis)): ?>
                <option
                    value="<?= e($jenis['id_jenis']) ?>"
                    <?= $jenis['id_jenis'] == $pelanggan['id_jenis'] ? 'selected' : '' ?>>
                    <?= e($jenis['jenis']) ?>
                </option>
            <?php endwhile; ?>
        </select>
    </p>

    <button type="submit">Simpan Perubahan</button>
    <a href="pelanggan.php">Batal</a>
</form>

</body>
</html>