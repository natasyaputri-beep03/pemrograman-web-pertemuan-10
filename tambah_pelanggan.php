<?php
require 'koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $alamat = trim($_POST['alamat']);
    $noHp = trim($_POST['no_hp']);
    $idJenis = (int) $_POST['id_jenis'];

    if ($nama === '') {
        $error = 'Nama pelanggan wajib diisi.';
    } else {
        $sql = 'INSERT INTO pelanggan (id_jenis, nama, alamat, no_hp)
                VALUES (?, ?, ?, ?)';

        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, 'isss', $idJenis, $nama, $alamat, $noHp);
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
    <title>Tambah Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Tambah Pelanggan</h1>

<?php if ($error !== ''): ?>
    <p><?= e($error) ?></p>
<?php endif; ?>

<form method="post">
    <p>
        <label>Nama Pelanggan</label><br>
        <input type="text" name="nama" required>
    </p>

    <p>
        <label>Alamat</label><br>
        <textarea name="alamat"></textarea>
    </p>

    <p>
        <label>Nomor HP</label><br>
        <input type="text" name="no_hp">
    </p>

    <p>
        <label>Jenis Pelanggan</label><br>
        <select name="id_jenis" required>
            <?php while ($jenis = mysqli_fetch_assoc($hasilJenis)): ?>
                <option value="<?= e($jenis['id_jenis']) ?>">
                    <?= e($jenis['jenis']) ?>
                </option>
            <?php endwhile; ?>
        </select>
    </p>

    <button type="submit">Simpan Pelanggan</button>
    <a href="pelanggan.php">Batal</a>
</form>

</body>
</html>
