<?php
    require "session.php";
    require "../koneksi.php";

    $queryKaryawan = mysqli_query($con, "SELECT * FROM karyawan");
    $jumlahKaryawan = mysqli_num_rows($queryKaryawan);

    $queryProduk = mysqli_query($con, "SELECT * FROM produk");
    $jumlahProduk = mysqli_num_rows($queryProduk);

    $queryTransaksi = mysqli_query($con, "SELECT * FROM transaksi");
    $jumlahTransaksi = mysqli_num_rows($queryTransaksi);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../fontawesome/css/fontawesome.min.css">
</head>

<style>
    .kotak{
        border: solid;
    }

    .summary-karyawan{
        background-color: #154c79;
        border-radius: 15px;
    }

    .summary-produk{
        background-color: #145110;
        border-radius: 15px;
    }

    .summary-transaksi{
        background-color: #511c0a;
        border-radius: 15px;
    }

    .no-decoration{
        text-decoration: none;
    }

</style>

<body>
    <?php require "navbar.php"; ?>
    <div class="container mt-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item active" aria-current="page">
                    <i class="fa-solid fa-house"></i> Home
                </li>
            </ol>
        </nav>
        <h2>Halo <?php echo $_SESSION['username']; ?></h2>

        <div class="container mt-5">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-3">
                <div class="summary-karyawan p-3">
                    <div class="row">
                            <div class="col-6">
                                <i class="fa-solid fa-user fa-7x text-black-50"></i>
                            </div>
                            <div class="col-6 text-white">
                                <h3 class="fs-3">Karyawan</h3>
                                <p class="fs-5"><?php echo $jumlahKaryawan; ?> Karyawan</p>
                                <p><a href="karyawan.php" class="text-white no-decoration">Lihat Detail</a></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-3">
                    <div class="summary-produk p-3">
                        <div class="row">
                            <div class="col-6">
                                <i class="fa-solid fa-box fa-7x text-black-50"></i>
                            </div>
                            <div class="col-6 text-white">
                                <h3 class="fs-3">Produk</h3>
                                <p class="fs-5"><?php echo $jumlahProduk; ?> Produk</p>
                                <p><a href="produk.php" class="text-white no-decoration">Lihat Detail</a></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-3">
                    <div class="summary-transaksi p-3">
                        <div class="row">
                            <div class="col-6">
                                <i class="fa-solid fa-file fa-7x text-black-50"></i>
                            </div>
                            <div class="col-6 text-white">
                                <h3 class="fs-3">Transaksi</h3>
                                <p class="fs-5"><?php echo $jumlahTransaksi; ?> Transaksi</p>
                                <p><a href="transaksi.php" class="text-white no-decoration">Lihat Detail</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../fontawesome/js/all.min.js"></script>
</body>
</html>