<?php
require "session.php";
require "../koneksi.php";

// Query untuk Gaji Karyawan Tertinggi
$queryGajiTertinggi = mysqli_query($con, "SELECT nama, gaji FROM karyawan ORDER BY gaji DESC LIMIT 1");
$gajiTertinggi = mysqli_fetch_assoc($queryGajiTertinggi);

// Query Total Penjualan Bulan Tertentu
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('Y-m'); // Default bulan ini
$queryPenjualan = mysqli_query($con, "
    SELECT SUM(total_harga) as total_penjualan 
    FROM transaksi 
    WHERE DATE_FORMAT(tanggal_transaksi, '%Y-%m') = '$bulan'
");
$dataPenjualan = mysqli_fetch_assoc($queryPenjualan);
$totalPenjualan = $dataPenjualan['total_penjualan'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../fontawesome/css/fontawesome.min.css">
</head>
<body>
<?php require "navbar.php"; ?>

<div class="container mt-5">
    <h2>Laporan Bulanan</h2>
    
    <!-- Gaji Karyawan Tertinggi -->
    <div class="card mb-4">
        <div class="card-header">
            Gaji Karyawan Tertinggi
        </div>
        <div class="card-body">
            <?php if ($gajiTertinggi) { ?>
                <p>Nama Karyawan: <strong><?= $gajiTertinggi['nama']; ?></strong></p>
                <p>Gaji: <strong>Rp<?= number_format($gajiTertinggi['gaji'], 2, ',', '.'); ?></strong></p>
            <?php } else { ?>
                <p class="text-muted">Data karyawan tidak tersedia.</p>
            <?php } ?>
        </div>
    </div>

    <!-- Total Penjualan Bulan Tertentu -->
    <div class="card mb-4">
        <div class="card-header">
            Total Penjualan Bulan
        </div>
        <div class="card-body">
            <form method="get" action="">
                <label for="bulan">Pilih Bulan</label>
                <input type="month" name="bulan" id="bulan" value="<?= $bulan; ?>" class="form-control mb-3" required>
                <button type="submit" class="btn btn-primary">Lihat Penjualan</button>
            </form>
            <hr>
            <p>Total Penjualan: <strong>Rp<?= number_format($totalPenjualan, 2, ',', '.'); ?></strong></p>
        </div>
    </div>

    <!-- Tambahan: Daftar Transaksi Bulanan -->
    <div class="card">
        <div class="card-header">
            Daftar Transaksi Bulan <?= date('F Y', strtotime($bulan)); ?>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Karyawan</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
                        <th>Tanggal Transaksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $queryTransaksi = mysqli_query($con, "
                    SELECT t.*, k.nama as nama_karyawan, p.nama as nama_produk 
                    FROM transaksi t
                    JOIN karyawan k ON t.karyawan_id = k.id
                    JOIN produk p ON t.produk_id = p.no_produk
                    WHERE DATE_FORMAT(t.tanggal_transaksi, '%Y-%m') = '$bulan'
                ");
                if (mysqli_num_rows($queryTransaksi) > 0) {
                    $no = 1;
                    while ($data = mysqli_fetch_assoc($queryTransaksi)) {
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $data['nama_karyawan']; ?></td>
                            <td><?= $data['nama_produk']; ?></td>
                            <td><?= $data['jumlah']; ?></td>
                            <td>Rp<?= number_format($data['total_harga'], 2, ',', '.'); ?></td>
                            <td><?= $data['tanggal_transaksi']; ?></td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center'>Data transaksi tidak ditemukan untuk bulan ini.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../fontawesome/js/all.min.js"></script>
</body>
</html>
