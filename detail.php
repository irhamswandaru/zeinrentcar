<?php
session_start();
include 'koneksi.php';


$id = $_GET['id'];


$query = mysqli_query($koneksi, "SELECT * FROM cars WHERE car_id='$id'");
$data  = mysqli_fetch_assoc($query);


if (!$data) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail <?= $data['model']; ?> | RentalMobilku</title>
    <link rel="icon" href="img/logo.jpg" type="image/jpg">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">RENTAL<span class="fw-light">MOBILKU</span></a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="bi bi-arrow-left"></i> Kembali ke Katalog
                        </a>
                    </li>
                    <?php if (isset($_SESSION['login'])): ?>
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-outline-light btn-sm px-3" href="logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item ms-lg-2">
                            <a class="nav-link fw-bold text-white" href="login.php">Login</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container main-content py-5">
        <div class="card dashboard-card shadow-sm overflow-hidden">
            <div class="row g-0">

                <div class="col-lg-7 bg-light d-flex align-items-center justify-content-center p-3">
                    <img src="uploads/cars/<?= $data['image']; ?>"
                        class="img-fluid rounded"
                        style="max-height: 500px; object-fit: contain;"
                        alt="<?= $data['brand']; ?>">
                </div>

                <div class="col-lg-5 border-start">
                    <div class="card-body p-4 p-lg-5 h-100 d-flex flex-column justify-content-center">

                        <small class="text-muted text-uppercase fw-bold mb-1"><?= $data['brand']; ?></small>
                        <h2 class="fw-bold display-6 mb-3"><?= $data['model']; ?></h2>

                        <div class="d-flex align-items-center mb-4">
                            <h3 class="fw-bold text-dark mb-0 me-2">Rp <?= number_format($data['price_per_day'], 0, ',', '.'); ?></h3>
                            <small class="text-muted">/ 24 Jam</small>
                        </div>

                        <hr class="my-4">

                        <h5 class="fw-bold mb-3">Spesifikasi Kendaraan</h5>
                        <ul class="list-group list-group-flush mb-4">
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 bg-transparent border-bottom">
                                <span class="text-muted">Tahun Produksi</span>
                                <span class="fw-bold text-dark"><?= $data['year']; ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 bg-transparent border-bottom">
                                <span class="text-muted">Warna</span>
                                <span class="fw-bold text-dark text-capitalize"><?= $data['color']; ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 bg-transparent border-bottom">
                                <span class="text-muted">Nomor Polisi</span>
                                <span class="fw-bold text-dark"><?= $data['plate_number']; ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 bg-transparent">
                                <span class="text-muted">Status Saat Ini</span>
                                <span>
                                    <?php
                                    if ($data['status'] == 'available') {
                                        echo '<span class="badge badge-available px-3">Tersedia</span>';
                                    } else {
                                        echo '<span class="badge badge-maintenance px-3">Tidak Tersedia</span>';
                                    }
                                    ?>
                                </span>
                            </li>
                        </ul>

                        <div class="d-grid gap-2 mt-auto">
                            <?php if ($data['status'] == 'available'): ?>

                                <?php if (isset($_SESSION['login']) && $_SESSION['role'] == 'customer'): ?>
                                    <a href="customer/book.php?car_id=<?= $data['car_id']; ?>" class="btn btn-dark btn-lg py-3 fw-bold">
                                        Sewa Mobil Ini Sekarang
                                    </a>

                                <?php elseif (isset($_SESSION['login']) && $_SESSION['role'] != 'customer'): ?>
                                    <button class="btn btn-outline-secondary btn-lg py-3" disabled>Admin Tidak Bisa Menyewa</button>

                                <?php else: ?>
                                    <a href="login.php" class="btn btn-dark btn-lg py-3 fw-bold">
                                        Login untuk Menyewa
                                    </a>

                                <?php endif; ?>

                            <?php else: ?>
                                <button class="btn btn-secondary btn-lg py-3" disabled>Maaf, Mobil Sedang Disewa</button>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-white text-center py-4 border-top mt-5">
        <div class="container">
            <small class="text-muted fw-bold ls-1 text-uppercase">
                &copy; <?= date('Y'); ?> ZeinRentCar by Swandaru
            </small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>