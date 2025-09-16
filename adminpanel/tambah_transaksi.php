<?php
require "session.php";
require "../koneksi.php";

// Set timezone ke Asia/Jakarta
date_default_timezone_set('Asia/Jakarta');

// Query untuk mengambil data karyawan
$queryKaryawan = mysqli_query($con, "SELECT id, nama FROM karyawan");

// Query untuk mengambil data produk
$queryProduk = mysqli_query($con, "SELECT no_produk, nama, harga FROM produk");

// Proses penyimpanan data transaksi jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $karyawan_id = $_POST['karyawan_id'];
    $produk_id = $_POST['produk_id'];
    $jumlah = $_POST['jumlah'];
    // Gabungkan tanggal dari input dan waktu saat ini
    $tanggal_transaksi = $_POST['tanggal_transaksi'] . ' ' . date('H:i:s');

    // Query untuk mendapatkan harga produk
    $queryHarga = mysqli_query($con, "SELECT harga FROM produk WHERE no_produk = '$produk_id'");
    $dataHarga = mysqli_fetch_assoc($queryHarga);

    if ($dataHarga) {
        $harga = $dataHarga['harga'];
        $total_harga = $jumlah * $harga;

        // Query untuk insert transaksi ke database
        $insert = mysqli_query($con, "
            INSERT INTO transaksi (karyawan_id, produk_id, jumlah, total_harga, tanggal_transaksi) 
            VALUES ('$karyawan_id', '$produk_id', '$jumlah', '$total_harga', '$tanggal_transaksi')
        ");

        if ($insert) {
            echo "<script>
                alert('Transaksi berhasil ditambahkan!');
                window.location.href = 'transaksi.php';
            </script>";
        } else {
            echo "<script>alert('Gagal menambahkan transaksi.');</script>";
        }
    } else {
        echo "<script>alert('Produk tidak ditemukan!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
</head>
<body>
<?php require "navbar.php"; ?>

<div class="container mt-5">
    <h2>Tambah Transaksi</h2>
    <form method="post" action="">
        <!-- Dropdown untuk Karyawan -->
        <!-- Dropdown untuk Karyawan -->
<div class="mb-3">
    <label for="karyawan_id">Pilih Karyawan</label>
    <select name="karyawan_id" id="karyawan_id" class="form-control" required>
        <option value="">-- Pilih Karyawan --</option>
        <?php while ($karyawan = mysqli_fetch_assoc($queryKaryawan)) { ?>
            <option value="<?= $karyawan['id']; ?>"><?= $karyawan['nama']; ?></option>
        <?php } ?>
    </select>
</div>

<!-- Dropdown untuk Produk -->
<div class="mb-3">
    <label for="produk_id">Pilih Produk</label>
    <select name="produk_id" id="produk_id" class="form-control" required>
        <option value="">-- Pilih Produk --</option>
        <?php while ($produk = mysqli_fetch_assoc($queryProduk)) { ?>
            <option value="<?= $produk['no_produk']; ?>"><?= $produk['nama']; ?> - Rp<?= number_format($produk['harga'], 0, ',', '.'); ?></option>
        <?php } ?>
    </select>
</div>

<!-- Input untuk Jumlah -->
<div class="mb-3">
    <label for="jumlah">Jumlah</label>
    <input type="number" name="jumlah" id="jumlah" class="form-control" placeholder="Masukkan Jumlah" required>
</div>

<!-- Input untuk Tanggal Transaksi -->
<div class="mb-3">
    <label for="tanggal_transaksi">Tanggal Transaksi</label>
    <input type="date" name="tanggal_transaksi" id="tanggal_transaksi" class="form-control" required>
</div>

<!-- Tombol Simpan -->
<div class="mt-3">
    <button class="btn btn-primary" type="submit" name="simpan_produk">Simpan Transaksi</button>
</div>

<script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
