<?php
    require "session.php";
    require "../koneksi.php";

    $query = mysqli_query($con, "SELECT * FROM produk");
    $jumlahProduk = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk</title>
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
                    <li class="breadcrumb-item active" aria-current="page">
                        <a href="../adminpanel" class="no-decoration text-muted"><i class="fa-solid fa-house"></i> Home</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <i class="fa-solid fa-box"></i> Produk
                    </li>
                </ol>
            </nav>
        <h2>Daftar Produk</h2>

        <!-- Tombol Input Produk -->
        <div class="mb-3">
            <a href="input-produk.php" class="btn btn-primary">
                <i class="fa fa-plus"></i> Tambah Produk
            </a>
        </div>

        <div class="table-responsive mt-3">
            <table class="table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Karyawan</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Ketersediaan Stok</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($jumlahProduk == 0) {
                        echo "<tr><td colspan='6' class='text-center'>Data Produk Tidak Tersedia</td></tr>";
                    } else {
                        $jumlah = 1;
                        while ($data = mysqli_fetch_array($query)) {
                            ?>
                            <tr>
                                <td><?php echo $jumlah; ?></td>
                                <td><?php echo $data['karyawan_id']; ?></td>
                                <td><?php echo $data['nama']; ?></td>
                                <td><?php echo 'Rp ' . number_format($data['harga'], 0, ',', '.'); ?></td>
                                <td><?php echo $data['ketersediaan_stock']; ?></td>
                                <td>
                                    <a href="produk-detail.php?p=<?php echo $data['no_produk']; ?>" class="btn btn-info">
                                        <i class="fa fa-search"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php
                            $jumlah++;
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>    
    </div>

    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../fontawesome/js/all.min.js"></script>
</body>
</html>
