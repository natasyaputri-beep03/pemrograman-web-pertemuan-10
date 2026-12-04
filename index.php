<?php
require 'auth.php';
require 'koneksi.php';

$batas = 10;

$halaman = isset($_GET['page']) ? (int) $_GET['page'] : 1;

if ($halaman < 1) {
    $halaman = 1;
}

$sqlJumlah = 'SELECT COUNT(*) AS total FROM produk';
$hasilJumlah = mysqli_query($koneksi, $sqlJumlah);
$dataJumlah = mysqli_fetch_assoc($hasilJumlah);

$totalProduk = (int) $dataJumlah['total'];

$totalHalaman = (int) ceil($totalProduk / $batas);

if ($totalHalaman < 1) {
    $totalHalaman = 1;
}

if ($halaman > $totalHalaman) {
    $halaman = $totalHalaman;
}

$offset = ($halaman - 1) * $batas;

$sql = 'SELECT p.id_produk, p.nama_produk, p.merek, p.harga, p.stok,
               k.nama_kategori
        FROM produk AS p
        INNER JOIN kategori AS k ON k.id_kategori = p.id_kategori
        ORDER BY p.id_produk
        LIMIT ' . $batas . ' OFFSET ' . $offset;

$hasil = mysqli_query($koneksi, $sql);
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Daftar Produk</h1>

<p>
    <a href="tambah.php">Tambah produk</a>
    <a href="pelanggan.php">Pelanggan</a>
</p>

<p>
    <a href="logout.php" class="btn-logout">Logout</a>
</p>

<table border="1" cellpadding="8">
    <tr>
        <th>Nama</th>
        <th>Merek</th>
        <th>Kategori</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    <?php while ($baris = mysqli_fetch_assoc($hasil)): ?>
    <tr>
        <td><?= e($baris['nama_produk']) ?></td>
        <td><?= e($baris['merek']) ?></td>
        <td><?= e($baris['nama_kategori']) ?></td>
        <td>Rp <?= e(number_format((float) $baris['harga'], 0, ',', '.')) ?></td>
        <td><?= e($baris['stok']) ?></td>
        <td>
            <a href="edit.php?id=<?= e($baris['id_produk']) ?>">Edit</a>

            <form method="post" action="hapus.php">
                <input type="hidden" name="id" value="<?= e($baris['id_produk']) ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

<?php if ($totalProduk === 0): ?>
    <p>Belum ada produk.</p>
<?php endif; ?>

<p>
    Halaman <?= $halaman ?> dari <?= $totalHalaman ?>
    (Total produk: <?= $totalProduk ?>)
</p>

<div class="pagination">

    <?php if ($halaman > 1): ?>
        <a href="?page=<?= $halaman - 1 ?>">Previous</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $totalHalaman; $i++): ?>

        <?php if ($i === $halaman): ?>
            <strong><?= $i ?></strong>
        <?php else: ?>
            <a href="?page=<?= $i ?>"><?= $i ?></a>
        <?php endif; ?>

    <?php endfor; ?>

    <?php if ($halaman < $totalHalaman): ?>
        <a href="?page=<?= $halaman + 1 ?>">Next</a>
    <?php endif; ?>

</div>

</body>
</html>