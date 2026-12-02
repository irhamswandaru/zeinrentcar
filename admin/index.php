<?php
include 'header.php';
include '../koneksi.php';

// 1. Hitung Keuangan (Pendapatan Sewa & Denda dari Transaksi Selesai)
$query_income = mysqli_query($koneksi, "SELECT SUM(total_price) AS total FROM rentals WHERE status='completed'");
$data_income  = mysqli_fetch_assoc($query_query_income = $query_income);
$total_pendapatan = $data_income['total'] ? $data_income['total'] : 0;

$query_fine = mysqli_query($koneksi, "SELECT SUM(fine_amount) AS total FROM rentals WHERE status='completed'");
$data_fine  = mysqli_fetch_assoc($query_fine);
$total_denda = $data_fine['total'] ? $data_fine['total'] : 0;

// 2. Hitung Statistik Armada Mobil
$total_mobil = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM cars"))['total'];
$mobil_tersedia = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM cars WHERE status='available'"))['total'];
$mobil_disewa = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM cars WHERE status='rented'"))['total'];

// 3. Hitung Statistik Transaksi
$transaksi_pending = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM rentals WHERE status='pending'"))['total'];
$transaksi_aktif = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM rentals WHERE status='active'"))['total'];

// 4. Hitung Entitas Pendukung (Pelanggan & Supir)
$total_pelanggan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM users WHERE role='customer'"))['total'];
$total_supir = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM drivers"))['total'];
?>

<div class="container mt-4">

    <div class="row mb-4">
        <div class="col-12">
            <div class="alert alert-dark border-0 shadow-sm p-4 bg-dark text-white rounded-3 d-flex align-items-center justify-content-between">
                <div>
                    <h4 class="fw-bold text-white mb-1">Selamat Datang, <?= $_SESSION['full_name']; ?>!</h4>
                    <p class="mb-0 text-white-50 small text-uppercase tracking-wider">
                        Hak Akses Sistem: <span class="badge bg-warning text-dark fw-bold"><?= $_SESSION['role']; ?></span>
                    </p>
                </div>
                <div class="d-none d-md-block fs-3">
                    <i class="bi bi-speedometer2 text-white-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="badge bg-success bg-opacity-10 text-success p-3 rounded-3 me-3 fs-4">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div>
                        <h6 class="text-uppercase text-muted mb-1 small fw-bold">Pendapatan Bersih</h6>
                        <h4 class="fw-bold text-dark mb-0">Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="badge bg-warning bg-opacity-10 text-warning p-3 rounded-3 me-3 fs-4">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div>
                        <h6 class="text-uppercase text-muted mb-1 small fw-bold">Perlu Diproses</h6>
                        <h4 class="fw-bold text-dark mb-0"><?= $transaksi_pending; ?> <span class="fs-6 text-muted fw-normal">Pesanan</span></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="badge bg-primary bg-opacity-10 text-primary p-3 rounded-3 me-3 fs-4">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>
                    <div>
                        <h6 class="text-uppercase text-muted mb-1 small fw-bold">Sedang Dirental</h6>
                        <h4 class="fw-bold text-dark mb-0"><?= $transaksi_aktif; ?> <span class="fs-6 text-muted fw-normal">Unit Jalan</span></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="badge bg-info bg-opacity-10 text-info p-3 rounded-3 me-3 fs-4">
                        <i class="bi bi-car-front-fill"></i>
                    </div>
                    <div>
                        <h6 class="text-uppercase text-muted mb-1 small fw-bold">Armada Ready</h6>
                        <h4 class="fw-bold text-dark mb-0"><?= $mobil_tersedia; ?> <span class="fs-6 text-muted fw-normal">dari <?= $total_mobil; ?> unit</span></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card bg-white border-0 shadow-sm p-3 rounded-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small d-block mb-1">Denda Terkumpul</span>
                        <span class="fs-5 fw-bold text-danger">Rp <?= number_format($total_denda, 0, ',', '.'); ?></span>
                    </div>
                    <i class="bi bi-exclamation-octagon text-danger opacity-50 fs-2"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-white border-0 shadow-sm p-3 rounded-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small d-block mb-1">Pelanggan Terdaftar</span>
                        <span class="fs-5 fw-bold text-dark"><?= $total_pelanggan; ?> Akun</span>
                    </div>
                    <i class="bi bi-people-fill text-secondary opacity-50 fs-2"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-white border-0 shadow-sm p-3 rounded-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small d-block mb-1">Manajemen Supir</span>
                        <span class="fs-5 fw-bold text-dark"><?= $total_supir; ?> Orang</span>
                    </div>
                    <i class="bi bi-person-badge-fill text-secondary opacity-50 fs-2"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-list-stars me-2"></i>Aktivitas Transaksi Terbaru</h5>
                    <a href="rentals.php" class="btn btn-dark btn-sm rounded-pill px-3">Lihat Semua Transaksi</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-nowrap">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Pelanggan</th>
                                    <th>Mobil</th>
                                    <th>Opsi Ambil</th>
                                    <th>Total Biaya</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Mengambil 5 transaksi teratas yang paling baru masuk
                                $recent_query = mysqli_query($koneksi, "SELECT rentals.*, users.full_name, cars.brand, cars.model 
                                                                        FROM rentals 
                                                                        JOIN users ON rentals.user_id = users.user_id 
                                                                        JOIN cars ON rentals.car_id = cars.car_id 
                                                                        ORDER BY rentals.rental_id DESC LIMIT 5");

                                if (mysqli_num_rows($recent_query) == 0):
                                ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted small">Belum ada aktivitas pesanan baru masuk.</td>
                                    </tr>
                                <?php
                                endif;

                                while ($recent = mysqli_fetch_assoc($recent_query)):
                                ?>
                                    <tr>
                                        <td class="ps-4">
                                            <span class="fw-semibold text-dark"><?= $recent['full_name']; ?></span>
                                        </td>
                                        <td><?= $recent['brand']; ?> <?= $recent['model']; ?></td>
                                        <td>
                                            <span class="small fw-medium text-secondary">
                                                <?= $recent['pickup_method'] == 'diantar' ? '🚚 Diantar' : '🏢 Ambil Sendiri'; ?>
                                            </span>
                                        </td>
                                        <td class="fw-bold text-dark">Rp <?= number_format($recent['total_price'], 0, ',', '.'); ?></td>
                                        <td>
                                            <?php
                                            if ($recent['status'] == 'pending') {
                                                echo '<span class="badge text-warning bg-warning bg-opacity-10 border border-warning">Menunggu</span>';
                                            } elseif ($recent['status'] == 'active') {
                                                echo '<span class="badge text-primary bg-primary bg-opacity-10 border border-primary">Berjalan</span>';
                                            } elseif ($recent['status'] == 'completed') {
                                                echo '<span class="badge text-success bg-success bg-opacity-10 border border-success">Selesai</span>';
                                            } else {
                                                echo '<span class="badge text-danger bg-danger bg-opacity-10 border border-danger">Batal</span>';
                                            }
                                            ?>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="rentals_edit.php?id=<?= $recent['rental_id']; ?>" class="btn btn-sm btn-outline-dark px-3 rounded-pill" style="font-size: 0.75rem;">Proses</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>