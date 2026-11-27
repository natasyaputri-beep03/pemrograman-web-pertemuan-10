<?php
require 'koneksi.php';

$sql = 'SELECT
            p.id_pelanggan,
            p.nama,
            p.alamat,
            p.no_hp,
            j.jenis
        FROM pelanggan AS p
        INNER JOIN jenis_pelanggan AS j
        ON j.id_jenis = p.id_jenis
        ORDER BY p.id_pelanggan';

$hasil = mysqli_query($koneksi, $sql);
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Daftar Pelanggan</h1>

<p>
    <a href="index.php">Kembali ke Produk</a> |
    <a href="tambah_pelanggan.php">Tambah Pelanggan</a>
</p>

<table border="1" cellpadding="8">
    <tr>
        <th>ID Pelanggan</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>No. HP</th>
        <th>Jenis Pelanggan</th>
        <th>Aksi</th>
    </tr>

    <?php while ($baris = mysqli_fetch_assoc($hasil)): ?>
    <tr>
        <td><?= e($baris['id_pelanggan']) ?></td>
        <td><?= e($baris['nama']) ?></td>
        <td><?= e($baris['alamat']) ?></td>
        <td><?= e($baris['no_hp']) ?></td>
        <td><?= e($baris['jenis']) ?></td>
        <td>
            <a href="edit_pelanggan.php?id=<?= e($baris['id_pelanggan']) ?>">
                Edit
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php if (mysqli_num_rows($hasil) === 0): ?>
    <p>Belum ada pelanggan.</p>
<?php endif; ?>

</body>
</html>