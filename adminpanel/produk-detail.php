<?php
    require "session.php";
    require "../koneksi.php";

    $id = $_GET['p'];

    $query = mysqli_query($con, "SELECT * FROM produk WHERE id = '$id'");
    $data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
</head>
<body>
    <?php require "navbar.php"; ?>
    <div class="container mt-5">
        <h2>Detail Produk</h2>

        <div  class="col-12 col-md-6">
            <form action="" method="post">
                <div>
                    <label for="produk">Produk</label>
                    <input type="text" name="nama" id="nama" class="form-control" value="<?php echo $data['nama']; ?>">
                    <input type="text" name="harga" id="harga" class="form-control" value="<?php echo $data['harga']; ?>">
                </div>

                <div class="mt-5 d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary" name="editBtn">Edit</button>
                    <button type="submit" class="btn btn-danger" name="deleteBtn">Delete</button>
                </div>
            </form>

            <?php
                if (isset($_POST['editBtn'])) {
                    $nama = htmlspecialchars($_POST['nama']); // Nama produk baru
                    $harga = htmlspecialchars($_POST['harga']); // Harga produk baru

                    // Query untuk mengambil data produk berdasarkan ID
                    $queryProduk = mysqli_query($con, "SELECT * FROM produk WHERE id = '$id'");
                    $data = mysqli_fetch_array($queryProduk);

                    // Cek apakah data produk ditemukan
                    if ($data) {
                        // Cek apakah nama dan harga tetap sama (tidak ada perubahan)
                        if ($data['nama'] == $nama && $data['harga'] == $harga) {
                            ?>
                            <meta http-equiv="refresh" content="0; url=produk.php" />
                            <?php
                        } else {
                            // Cek apakah nama produk sudah ada di produk lain
                            $queryCekDuplikat = mysqli_query($con, "SELECT * FROM produk WHERE nama = '$nama' AND id != '$id'");
                            $jumlahData = mysqli_num_rows($queryCekDuplikat);

                            if ($jumlahData > 0) {
                                ?>
                                <div class="alert alert-warning mt-3" role="alert">
                                    Nama produk sudah ada! Gunakan nama yang berbeda.
                                </div>
                                <?php
                            } else {
                                // Update data produk
                                $queryUpdate = mysqli_query($con, "UPDATE produk SET nama = '$nama', harga = '$harga' WHERE id = '$id'");

                                if ($queryUpdate) {
                                    ?>
                                    <div class="alert alert-primary mt-3" role="alert">
                                        Data produk berhasil diperbarui!
                                    </div>
                                    <meta http-equiv="refresh" content="1; url=produk.php" />
                                    <?php
                                } else {
                                    // Jika query gagal, tampilkan error
                                    echo "Error: " . mysqli_error($con);
                                }
                            }
                        }
                    } else {
                        ?>
                        <div class="alert alert-danger mt-3" role="alert">
                            Data produk tidak ditemukan.
                        </div>
                        <?php
                    }
                }
            ?>
            <?php
                if(isset($_POST['deleteBtn'])){
                    $queryDelete = mysqli_query($con, "DELETE FROM produk WHERE id = '$id'");

                    if($queryDelete) {
                        ?>
                            <div class="alert alert-primary mt-3" role="alert">
                                Produk Berhasil Dihapus!
                            </div>

                            <meta http-equiv="refresh" content="1; url=produk.php" />
                            <?php
                    }
                    else{
                        echo mysqli_error($con);
                    }
                }
            ?>
        </div>
    </div>
    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>