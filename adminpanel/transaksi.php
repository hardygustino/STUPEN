<?php
require "session.php";
require "../koneksi.php";

$query = mysqli_query($con, "SELECT t.id, k.nama AS nama_karyawan, p.nama AS nama_produk, t.jumlah, t.total_harga, t.tanggal_transaksi 
                            FROM transaksi t 
                            JOIN karyawan k ON t.karyawan_id = k.id         
                            JOIN produk p ON t.produk_id = p.no_produk");

$jumlahTransaksi = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../fontawesome/css/all.min.css">
</head>

<style>
    .no-decoration {
        text-decoration: none;
    }
</style>

<body>
    <?php require "navbar.php"; ?>
    <div class="container mt-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="../adminpanel" class="no-decoration text-muted"><i class="fa-solid fa-house"></i> Home</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    <i class="fa-solid fa-file"></i> Transaksi
                </li>
            </ol>
        </nav>

        <div class="my-5 col-12 col-md-6">
            <h3>Tambah Transaksi</h3>
            <form action="tambah_transaksi.php" method="get">
                <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Transaksi</button>
            </form>


            <?php
            if (isset($_POST['simpan_transaksi'])) {
                $karyawan_id = htmlspecialchars($_POST['karyawan_id']);
                $produk_id = htmlspecialchars($_POST['produk_id']);
                $jumlah = htmlspecialchars($_POST['jumlah']);

                // Validasi data karyawan dan produk
                $cekKaryawan = mysqli_query($con, "SELECT id FROM karyawan WHERE id = '$karyawan_id'");
                $cekProduk = mysqli_query($con, "SELECT harga FROM produk WHERE id = '$produk_id'");

                if (mysqli_num_rows($cekKaryawan) == 0) {
                    echo "<div class='alert alert-warning mt-3'>ID Karyawan tidak valid!</div>";
                } elseif (mysqli_num_rows($cekProduk) == 0) {
                    echo "<div class='alert alert-warning mt-3'>ID Produk tidak valid!</div>";
                } else {
                    $dataProduk = mysqli_fetch_assoc($cekProduk);
                    $total_harga = $dataProduk['harga'] * $jumlah;

                    // Simpan transaksi ke database
                    $querySimpan = mysqli_query($con, "INSERT INTO transaksi (karyawan_id, produk_id, jumlah, total_harga) 
                                                        VALUES ('$karyawan_id', '$produk_id', '$jumlah', '$total_harga')");

                    if ($querySimpan) {
                        echo "<div class='alert alert-success mt-3'>Transaksi Berhasil Tersimpan!</div>";
                        echo "<meta http-equiv='refresh' content='1; url=transaksi.php'>";
                    } else {
                        echo mysqli_error($con);
                    }
                }
            }
            ?>
        </div>

        <div class="mt-3">
            <h2>List Transaksi</h2>
            <div class="table-responsive mt-3">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Karyawan</th>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Total Harga</th>
                            <th>Tanggal Transaksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($jumlahTransaksi == 0) {
                            echo "<tr><td colspan='6' class='text-center'>Data Transaksi Tidak Tersedia</td></tr>";
                        } else {
                            $no = 1;
                            while ($data = mysqli_fetch_array($query)) {
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo $data['nama_karyawan']; ?></td>
                                    <td><?php echo $data['nama_produk']; ?></td>
                                    <td><?php echo $data['jumlah']; ?></td>
                                    <td><?php echo 'Rp ' . number_format($data['total_harga'], 0, ',', '.'); ?></td>
                                    <td><?php echo $data['tanggal_transaksi']; ?></td>
                                </tr>
                                <?php
                            }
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
