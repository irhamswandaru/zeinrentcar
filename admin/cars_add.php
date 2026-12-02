<?php
include 'header.php';
include '../koneksi.php';

// Proses simpan data saat tombol ditekan
if (isset($_POST['submit'])) {
    $brand       = $_POST['brand'];
    $model       = $_POST['model'];
    $plate       = $_POST['plate_number'];
    $color       = $_POST['color'];
    $year        = $_POST['year'];
    $price       = $_POST['price_per_day'];
    $status      = $_POST['status'];

    // Upload Gambar
    $foto_nama = $_FILES['image']['name'];
    $foto_tmp  = $_FILES['image']['tmp_name'];

    // Jika ada gambar diupload
    if ($foto_nama != "") {
        $upload_path = '../uploads/cars/' . $foto_nama;
        move_uploaded_file($foto_tmp, $upload_path);
    } else {
        $foto_nama = 'no-image.jpg'; // Default jika tidak ada foto
    }

    $query = "INSERT INTO cars (brand, model, plate_number, color, year, price_per_day, status, image) 
              VALUES ('$brand', '$model', '$plate', '$color', '$year', '$price', '$status', '$foto_nama')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Mobil berhasil ditambahkan!'); window.location='cars.php';</script>";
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
                    Tambah Data Mobil
                </div>

                <div class="card-body">
                    <form action="" method="POST" enctype="multipart/form-data">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Brand</label>
                                <input type="text" name="brand" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Model</label>
                                <input type="text" name="model" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Plat Nomor</label>
                                <input type="text" name="plate_number" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Warna</label>
                                <input type="text" name="color" class="form-control">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Tahun</label>
                                <input type="number" name="year" class="form-control" value="2024">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Harga / Hari</label>
                                <input type="number" name="price_per_day" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="available">Tersedia</option>
                                    <option value="maintenance">Maintenance</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Foto Mobil</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <small class="text-muted">JPG, PNG, JPEG</small>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="cars.php" class="btn btn-outline-secondary btn-sm">
                                Kembali
                            </a>
                            <button type="submit" name="submit" class="btn btn-outline-dark btn-sm">
                                Simpan Data
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>

</div>


<?php include 'footer.php'; ?>