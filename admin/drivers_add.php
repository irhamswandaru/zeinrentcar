<?php
session_start();
include '../koneksi.php';
include 'header.php';

if (isset($_POST['submit'])) {
    $name = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['name']));
    $price = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['price_per_day']));
    $status = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['status']));

    $query = "INSERT INTO drivers (name, price_per_day, status) VALUES ('$name', '$price', '$status')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data supir berhasil ditambahkan!'); window.location='drivers.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data!');</script>";
    }
}
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white pt-3 pb-2">
                    <h5 class="fw-bold mb-0">Tambah Data Supir</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" required placeholder="Masukkan nama supir">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tarif per Hari (Rp)</label>
                            <input type="number" name="price_per_day" class="form-control" required value="150000">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Status Awal</label>
                            <select name="status" class="form-select" required>
                                <option value="available">Tersedia (Available)</option>
                                <option value="rented">Sedang Bertugas (Rented)</option>
                            </select>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" name="submit" class="btn btn-dark w-100">Simpan Data</button>
                            <a href="drivers.php" class="btn btn-outline-secondary w-100">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>