<?php
    require "session.php";
    require "../koneksi.php";

    $id = $_GET['p'];

    $query = mysqli_query($con, "SELECT * FROM karyawan WHERE id = '$id'");
    $data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Karyawan</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
</head>
<body>
    <?php require "navbar.php"; ?>
    <div class="container mt-5">
        <h2>Detail Karyawan</h2>

        <div  class="col-12 col-md-6">
            <form action="" method="post">
                <div>
                    <label for="karyawan">Karyawan</label>
                    <input type="text" name="karyawan" id="karyawan" class="form-control" value="<?php echo $data['nama']; ?>">
                    <input type="text" name="gaji" id="gaji" class="form-control" value="<?php echo $data['gaji']; ?>">
                </div>

                <div class="mt-5 d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary" name="editBtn">Edit</button>
                    <button type="submit" class="btn btn-danger" name="deleteBtn">Delete</button>
                </div>
            </form>

            <?php
                if(isset($_POST['editBtn'])) {
                    $karyawan = htmlspecialchars($_POST['karyawan']);
                    $gaji = htmlspecialchars($_POST['gaji']);
                
                    // Cek apakah nama dan gaji sudah sama
                    if($data['nama'] == $karyawan && $data['gaji'] == $gaji) {
                        ?>
                        <meta http-equiv="refresh" content="0; url=karyawan.php" />
                        <?php
                    } else {
                        // Cek apakah nama karyawan sudah ada (tidak boleh duplikat)
                        $query = mysqli_query($con, "SELECT * FROM karyawan WHERE nama = '$karyawan' AND id != '$id'");
                        $jumlahData = mysqli_num_rows($query);
                
                        if($jumlahData > 0) {
                            ?>
                            <div class="alert alert-warning mt-3" role="alert">
                                Nama karyawan sudah ada!
                            </div>
                            <?php
                        } else {
                            // Update nama dan gaji
                            $querySimpan = mysqli_query($con, "UPDATE karyawan SET nama = '$karyawan', gaji = '$gaji' WHERE id = '$id'"); 
                            if($querySimpan) {
                                ?>
                                <div class="alert alert-primary mt-3" role="alert">
                                    Data Karyawan Berhasil Diupdate!
                                </div>
                                <meta http-equiv="refresh" content="1; url=karyawan.php" />
                                <?php
                            } else {
                                echo mysqli_error($con);
                            }
                        }
                    }
                }

                if(isset($_POST['deleteBtn'])){
                    $queryDelete = mysqli_query($con, "DELETE FROM karyawan WHERE id = '$id'");

                    if($queryDelete) {
                        ?>
                            <div class="alert alert-primary mt-3" role="alert">
                                Karyawan Berhasil Dihapus!
                            </div>

                            <meta http-equiv="refresh" content="1; url=karyawan.php" />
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