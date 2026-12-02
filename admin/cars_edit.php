<?php
include 'header.php';
include '../koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM cars WHERE car_id = '$id'");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $brand       = $_POST['brand'];
    $model       = $_POST['model'];
    $plate       = $_POST['plate_number'];
    $color       = $_POST['color'];
    $year        = $_POST['year'];
    $price       = $_POST['price_per_day'];
    $status      = $_POST['status'];

    $foto_nama = $_FILES['image']['name'];
    $foto_tmp  = $_FILES['image']['tmp_name'];

    // Jika ganti foto
    if ($foto_nama != "") {
        $nama_file_baru = rand(100, 999) . '_' . $foto_nama;
        move_uploaded_file($foto_tmp, '../uploads/cars/' . $nama_file_baru);

        // Update dengan foto baru
        $query = "UPDATE cars SET brand='$brand', model='$model', plate_number='$plate', 
                  color='$color', year='$year', price_per_day='$price', status='$status', image='$nama_file_baru' 
                  WHERE car_id='$id'";
    } else {
        // Update tanpa ganti foto
        $query = "UPDATE cars SET brand='$brand', model='$model', plate_number='$plate', 
                  color='$color', year='$year', price_per_day='$price', status='$status' 
                  WHERE car_id='$id'";
    }

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Car data updated!'); window.location='cars.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<div class="container mt-4">

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card dashboard-card">
                <div class="card-header bg-light fw-semibold">
                    Edit Data Mobil
                </div>

                <div class="card-body">
                    <form action="" method="POST" enctype="multipart/form-data">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Brand</label>
                                <input type="text" name="brand" class="form-control" value="<?= $row['brand']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Model</label>
                                <input type="text" name="model" class="form-control" value="<?= $row['model']; ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Plat Nomor</label>
                                <input type="text" name="plate_number" class="form-control" value="<?= $row['plate_number']; ?>" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Warna</label>
                                <input type="text" name="color" class="form-control" value="<?= $row['color']; ?>">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Tahun</label>
                                <input type="number" name="year" class="form-control" value="<?= $row['year']; ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Harga / Hari</label>
                                <input type="number" name="price_per_day" class="form-control" value="<?= $row['price_per_day']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="available" <?= $row['status'] == 'available' ? 'selected' : ''; ?>>Tersedia</option>
                                    <option value="maintenance" <?= $row['status'] == 'maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                                    <option value="rented" <?= $row['status'] == 'rented' ? 'selected' : ''; ?>>Disewa</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Foto Mobil</label><br>
                            <img src="../uploads/cars/<?= $row['image']; ?>" class="img-preview mb-2">
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="cars.php" class="btn btn-outline-secondary btn-sm">
                                Kembali
                            </a>
                            <button type="submit" name="update" class="btn btn-outline-dark btn-sm">
                                Update Data
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>

</div>

<?php include 'footer.php'; ?>