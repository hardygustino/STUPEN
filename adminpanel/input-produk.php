<?php
    require "session.php";
    require "../koneksi.php";

    if (isset($_POST['simpan_produk'])) {
        $nama = htmlspecialchars($_POST['nama']);
        $harga = htmlspecialchars($_POST['harga']);
        $karyawan_id = htmlspecialchars($_POST['karyawan_id']);

        // Periksa apakah nama produk sudah ada
        $queryExist = mysqli_query($con, "SELECT nama FROM produk WHERE nama = '$nama'");
        $jumlahDataProdukBaru = mysqli_num_rows($queryExist);

        if ($jumlahDataProdukBaru > 0) {
            $pesan = "Produk dengan nama ini sudah ada!";
        } else {
            // Validasi apakah karyawan_id ada di tabel karyawan
            $queryKaryawan = mysqli_query($con, "SELECT id FROM karyawan WHERE id = '$karyawan_id'");
            if (mysqli_num_rows($queryKaryawan) == 0) {
                $pesan = "ID Karyawan tidak valid!";
            } else {
                // Simpan data produk
                $querySimpan = mysqli_query($con, "INSERT INTO produk (nama, harga, karyawan_id) VALUES ('$nama', '$harga', '$karyawan_id')");

                if ($querySimpan) {
                    header("Location: produk.php");
                } else {
                    $pesan = "Gagal menyimpan data!";
                }
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Produk</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
</head>
<body>
    <?php require "navbar.php"; ?>

    <div class="container mt-5">
        <h3>Tambah Produk</h3>
        <?php if (isset($pesan)) { ?>
            <div class="alert alert-warning"><?php echo $pesan; ?></div>
        <?php } ?>

        <form action="" method="post">
            <div class="mb-3">
                <label for="nama">Nama Produk</label>
                <input type="text" id="nama" name="nama" placeholder="Masukkan nama produk" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="harga">Harga</label>
                <input type="number" id="harga" name="harga" placeholder="Masukkan harga produk" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="karyawan_id">ID Karyawan</label>
                <input type="number" id="karyawan_id" name="karyawan_id" placeholder="Masukkan ID Karyawan" class="form-control" required>
            </div>
            <div class="mt-3">
                <button class="btn btn-primary" type="submit" name="simpan_produk">Simpan</button>
                <a href="produk.php" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>

    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
