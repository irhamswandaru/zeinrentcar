<?php
session_start();
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZeinRentCar - Sewa Mobil Terpercaya</title>
    <link rel="icon" href="img/logo.jpg" type="image/jpg">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="assets/style.css">

    <style>
        .hero-section {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-top: -70px;
            padding-top: 70px;
        }

        .hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('img/background.jpg') no-repeat center center;
            background-size: cover;
            filter: blur(5px);
            transform: scale(1.1);
            z-index: 1;
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.65);
            z-index: 2;
        }

        .hero-content {
            position: relative;
            z-index: 3;
            color: #ffffff !important;
            text-align: center;
            padding: 20px;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 800;
            text-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
            margin-bottom: 1rem;
        }

        .hero-content p {
            font-size: 1.25rem;
            color: #f8f9fa !important;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.5);
            margin-bottom: 2.5rem;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-hero {
            padding: 12px 35px;
            font-size: 1.1rem;
            border-radius: 50px;
            transition: all 0.3s;
        }

        .btn-hero:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        }

        .img-card-custom {
            height: 220px;
            object-fit: cover;
            border-bottom: 1px solid #eee;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background-color: #212529;">
        <div class="container">
            <a class="navbar-brand" href="index.php">Zein<span class="fw-light">RentCar</span></a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Beranda</a></li>

                    <li class="nav-item"><a class="nav-link" href="#katalog">Armada</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Kontak</a></li>

                    <?php if (isset($_SESSION['login'])): ?>
                        <?php if ($_SESSION['role'] == 'customer'): ?>
                            <li class="nav-item ms-lg-3"><a class="nav-link" href="customer/index.php">Dashboard Saya</a></li>
                        <?php else: ?>
                            <li class="nav-item ms-lg-3"><a class="nav-link" href="admin/index.php">Panel Admin</a></li>
                        <?php endif; ?>

                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-outline-light btn-sm px-3" href="logout.php">Logout</a>
                        </li>

                    <?php else: ?>
                        <li class="nav-item ms-lg-3">
                            <a class="nav-link fw-bold text-white" href="login.php">Login</a>
                        </li>
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-light btn-sm px-3 fw-bold" href="register.php">Daftar Sekarang</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section">
        <div class="hero-bg"></div>

        <div class="hero-overlay"></div>

        <div class="container hero-content">
            <h1 class="display-4 fw-bold text-white">Selamat Datang di Website Kami</h1>
            <p class="fs-5 mb-4">
                Nikmati pengalaman berkendara terbaik dengan armada mobil pilihan yang terawat, bersih, dan siap
                menemani perjalanan Anda.
            </p>
            <?php if (!isset($_SESSION['login'])): ?>
                <a href="register.php" class="btn btn-light fw-bold shadow btn-hero">Mulai Sewa Sekarang</a>
            <?php else: ?>
                <a href="#katalog" class="btn btn-outline-light fw-bold btn-hero">Lihat Daftar Mobil</a>
            <?php endif; ?>
        </div>
    </header>

    <div class="container my-5 pt-5" id="katalog">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Armada Tersedia</h2>
            <p class="text-muted">Pilih mobil yang sesuai dengan kebutuhan Anda</p>
        </div>

        <div class="row">
            <?php
            $query = mysqli_query($koneksi, "SELECT * FROM cars WHERE status='available' ORDER BY car_id DESC");

            if (mysqli_num_rows($query) > 0):
                while ($row = mysqli_fetch_assoc($query)):
                    ?>
                    <div class="col-md-4 mb-4">
                        <div class="card dashboard-card h-100 border-0 shadow-sm">
                            <img src="uploads/cars/<?= $row['image']; ?>" class="card-img-top img-card-custom"
                                alt="<?= $row['brand']; ?>">

                            <div class="card-body">
                                <h5 class="fw-bold mb-1"><?= $row['brand']; ?>         <?= $row['model']; ?></h5>
                                <p class="text-muted small mb-3">
                                    <?= $row['year']; ?> &bull; <?= $row['color']; ?>
                                </p>

                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted d-block" style="font-size: 0.75rem;">HARGA SEWA</small>
                                        <span class="fw-bold text-dark fs-5">Rp
                                            <?= number_format($row['price_per_day'], 0, ',', '.'); ?></span>
                                        <small class="text-muted">/hari</small>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer bg-white border-top-0 p-3 pt-0">
                                <a href="detail.php?id=<?= $row['car_id']; ?>" class="btn btn-dark w-100 py-2">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php
                endwhile;
            else:
                ?>
                <div class="col-12 text-center py-5">
                    <div class="text-muted">
                        <h4 class="fw-bold">Belum Ada Unit Tersedia</h4>
                        <p>Mohon maaf, semua armada kami sedang disewa atau dalam perawatan.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="container my-5 py-5 border-top" id="about">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="img/background.jpg" alt="Tentang Kami Zeinrentcar" class="img-fluid rounded shadow-sm w-100"
                    style="object-fit: cover; max-height: 400px;">
            </div>
            <div class="col-lg-6 ps-lg-5">
                <h2 class="fw-bold mb-3">Tentang Kami</h2>
                <h5 class="text-secondary mb-4">Spesialis Jasa Sewa Mobil Terbaik di Lampung</h5>

                <p class="text-muted" style="text-align: justify; line-height: 1.7;">
                    <strong>ZeinRentCar</strong> adalah spesialis jasa sewa mobil terbaik yang ada di Lampung dengan
                    mobil terbaru dan supir yang berpengalaman. Kami melayani sewa mobil perusahaan untuk menunjang
                    operasional bisnis dengan skema pembayaran sewa harian maupun kontrak bulanan, dengan atau tanpa
                    supir. Harga negotiable untuk seluruh wilayah yang ada di Lampung.
                </p>
                <p class="text-muted" style="text-align: justify; line-height: 1.7;">
                    Kami juga menyediakan layanan sewa mobil lepas kunci untuk pribadi. Syarat mudah, sewa murah, dengan
                    pilihan mobil beragam mulai dari matic hingga manual. Semua unit dijamin dalam performa prima dan
                    siap untuk melakukan perjalanan baik di dalam maupun ke luar kota.
                </p>
            </div>
        </div>
    </div>

    <div class="bg-light py-5" id="contact">
        <div class="container my-4">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Hubungi Kami</h2>
                <p class="text-muted">Layanan pelanggan kami buka 24 jam penuh untuk membantu kebutuhan perjalanan Anda.
                </p>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm h-100 text-center py-4">
                        <div class="card-body">
                            <i class="bi bi-geo-alt-fill text-dark fs-1 mb-3 d-block"></i>
                            <h5 class="fw-bold">Lokasi Kami</h5>
                            <p class="text-muted mb-0">Wilayah Lampung</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm h-100 text-center py-4">
                        <div class="card-body">
                            <i class="bi bi-envelope-fill text-dark fs-1 mb-3 d-block"></i>
                            <h5 class="fw-bold">Email</h5>
                            <p class="text-muted mb-0">
                                <a href="mailto:info@zeinrencar.com"
                                    class="text-decoration-none text-muted">info@zeinrencar.com</a>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm h-100 text-center py-4">
                        <div class="card-body">
                            <i class="bi bi-globe text-dark fs-1 mb-3 d-block"></i>
                            <h5 class="fw-bold">Website Utama</h5>
                            <p class="text-muted mb-0">
                                <a href="https://www.zeinrentcar.com" target="_blank"
                                    class="text-decoration-none text-muted">www.zeinrentcar.com</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-white text-center py-4 border-top">
        <div class="container">
            <small class="text-muted fw-bold ls-1 text-uppercase">
                &copy; <?= date('Y'); ?> ZeinRentCar by Swandaru
            </small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>