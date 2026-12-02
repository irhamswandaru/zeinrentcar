<?php
include 'header.php';
include '../koneksi.php';

$user_id = $_SESSION['user_id'];
?>

<div class="d-flex justify-content-between align-items-center mb-4 pt-2">
    <div>
        <h3 class="fw-bold mb-0">Riwayat Transaksi</h3>
        <p class="text-muted mb-0">Pantau status penyewaan mobil Anda di sini</p>
    </div>
</div>

<div class="card dashboard-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Mobil</th>
                        <th>Jadwal</th>
                        <th>Pengemudi</th>
                        <th>Total Biaya</th>
                        <th>Denda</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Ambil data transaksi beserta detail mobil dan supir
                    $query = mysqli_query($koneksi, "SELECT rentals.*, cars.brand, cars.model, cars.plate_number, drivers.name AS driver_name 
                                                     FROM rentals 
                                                     JOIN cars ON rentals.car_id = cars.car_id 
                                                     LEFT JOIN drivers ON rentals.driver_id = drivers.driver_id
                                                     WHERE rentals.user_id='$user_id'
                                                     ORDER BY rental_id DESC");
                    $no = 1;

                    if (mysqli_num_rows($query) == 0):
                    ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                Belum ada riwayat transaksi.<br>
                                <a href="../index.php" class="btn btn-sm btn-dark mt-2">Sewa Mobil Sekarang</a>
                            </td>
                        </tr>
                    <?php
                    endif;

                    while ($row = mysqli_fetch_assoc($query)):
                    ?>
                        <tr>
                            <td class="ps-4"><?= $no++; ?></td>

                            <td>
                                <strong><?= $row['brand']; ?> <?= $row['model']; ?></strong><br>
                                <small class="text-muted" style="font-size: 0.85em;"><?= $row['plate_number']; ?></small><br>
                                <small class="text-secondary fw-medium" style="font-size: 0.8em;">
                                    <?php if ($row['pickup_method'] == 'diantar'): ?>
                                        <i class="bi bi-truck me-1 text-primary"></i> Minta Diantar
                                    <?php else: ?>
                                        <i class="bi bi-shop me-1 text-success"></i> Ambil Sendiri
                                    <?php endif; ?>
                                </small>
                            </td>

                            <td>
                                <small class="d-block text-muted">Ambil: <?= date('d/m/Y', strtotime($row['rent_date'])); ?></small>
                                <small class="d-block text-muted">Kembali: <?= date('d/m/Y', strtotime($row['return_date'])); ?></small>
                            </td>

                            <td>
                                <?php if (!empty($row['driver_id'])): ?>
                                    <span class="badge bg-info text-dark border border-info">Dengan Supir</span><br>
                                    <small class="text-muted" style="font-size: 0.80em;">(<?= $row['driver_name']; ?>)</small>
                                <?php else: ?>
                                    <span class="badge bg-light text-secondary border">Lepas Kunci</span>
                                <?php endif; ?>
                            </td>

                            <td class="fw-bold">
                                Rp <?= number_format($row['total_price'], 0, ',', '.'); ?>
                            </td>

                            <td class="text-danger fw-semibold">
                                <?= ($row['fine_amount'] > 0) ? 'Rp ' . number_format($row['fine_amount'], 0, ',', '.') : '-' ?>
                            </td>

                            <td>
                                <?php
                                if ($row['status'] == 'pending') {
                                    echo '<span class="badge text-warning bg-warning bg-opacity-10 border border-warning">Menunggu Proses</span>';
                                } elseif ($row['status'] == 'active') {
                                    echo '<span class="badge text-primary bg-primary bg-opacity-10 border border-primary">Sedang Dipakai</span>';
                                } elseif ($row['status'] == 'completed') {
                                    echo '<span class="badge text-success bg-success bg-opacity-10 border border-success">Selesai</span>';
                                } else {
                                    echo '<span class="badge bg-danger">Dibatalkan</span>';
                                }
                                ?>
                            </td>

                            <td class="text-end pe-4">
                                <?php if ($row['status'] == 'pending'): ?>

                                    <?php if (empty($row['payment_proof'])): ?>
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="payment.php?id=<?= $row['rental_id']; ?>" class="btn btn-sm btn-dark">
                                                Bayar
                                            </a>
                                            <a href="cancel.php?id=<?= $row['rental_id']; ?>" class="btn btn-sm btn-outline-secondary" onclick="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                                Batal
                                            </a>
                                        </div>
                                    <?php else: ?>
                                        <span class="badge bg-light text-dark border">Bukti Terkirim</span>
                                        <small class="d-block text-muted mt-1 fst-italic" style="font-size: 0.75rem;">
                                            Silakan datang ke showroom
                                        </small>
                                    <?php endif; ?>

                                <?php elseif ($row['status'] == 'active'): ?>
                                    <span class="text-muted small fst-italic">Mobil sedang digunakan</span>
                                <?php elseif ($row['status'] == 'cancelled'): ?>
                                    <span class="text-muted small">Dibatalkan</span>
                                <?php else: ?>
                                    <span class="text-muted text-center">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>