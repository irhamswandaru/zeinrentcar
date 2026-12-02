<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
        <div>
            <h3 class="fw-bold mb-0">Transaksi Penyewaan</h3>
            <small class="text-muted">Daftar seluruh transaksi rental mobil</small>
        </div>
        <a href="rentals_excel.php" class="btn btn-success btn-sm fw-bold px-3">
            <i class="bi bi-file-earmark-excel-fill me-1"></i> Ekspor ke Excel
        </a>
    </div>

    <div class="card dashboard-card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Pelanggan</th>
                            <th>Mobil & Opsi</th>
                            <th>Pengemudi</th>
                            <th>Jadwal</th>
                            <th>Total Harga</th>
                            <th>Denda</th>
                            <th>Status</th>
                            <th>Pembayaran</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Query mengambil data rentals dengan LEFT JOIN supir
                        $query = "SELECT rentals.*, users.full_name, cars.brand, cars.model, cars.plate_number, drivers.name AS driver_name 
                                  FROM rentals 
                                  JOIN users ON rentals.user_id = users.user_id 
                                  JOIN cars ON rentals.car_id = cars.car_id 
                                  LEFT JOIN drivers ON rentals.driver_id = drivers.driver_id
                                  ORDER BY rentals.rental_id DESC";

                        $result = mysqli_query($koneksi, $query);
                        $no = 1;

                        if (mysqli_num_rows($result) == 0) {
                            echo "<tr><td colspan='10' class='text-center py-4 text-muted'>Belum ada data transaksi masuk.</td></tr>";
                        }

                        while ($row = mysqli_fetch_assoc($result)) :
                        ?>
                            <tr>
                                <td class="ps-4"><?= $no++; ?></td>

                                <td><strong><?= $row['full_name']; ?></strong></td>

                                <td>
                                    <span class="text-dark fw-medium"><?= $row['brand']; ?> <?= $row['model']; ?></span><br>
                                    <small class="text-muted d-block mb-1"><?= $row['plate_number']; ?></small>
                                    <small class="fw-semibold text-primary">
                                        <?= $row['pickup_method'] == 'diantar' ? '🚚 Diantar' : '🏢 Ambil Sendiri'; ?>
                                    </small>
                                </td>

                                <td>
                                    <?php if (!empty($row['driver_id'])): ?>
                                        <span class="badge bg-info text-dark border border-info">Dengan Supir</span><br>
                                        <small class="text-muted" style="font-size: 0.8em;">(<?= $row['driver_name']; ?>)</small>
                                    <?php else: ?>
                                        <span class="badge bg-light text-secondary border">Lepas Kunci</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <small class="d-block text-muted">Mulai: <?= date('d/m/Y', strtotime($row['rent_date'])); ?></small>
                                    <small class="d-block text-muted">Kembali: <?= date('d/m/Y', strtotime($row['return_date'])); ?></small>
                                </td>

                                <td class="fw-bold text-dark">Rp <?= number_format($row['total_price'], 0, ',', '.'); ?></td>

                                <td class="text-danger fw-semibold">
                                    <?= ($row['fine_amount'] > 0) ? 'Rp ' . number_format($row['fine_amount'], 0, ',', '.') : '-' ?>
                                </td>

                                <td>
                                    <?php
                                    if ($row['status'] == 'pending') {
                                        echo '<span class="badge text-warning bg-warning bg-opacity-10 border border-warning">Menunggu</span>';
                                    } elseif ($row['status'] == 'active') {
                                        echo '<span class="badge text-primary bg-primary bg-opacity-10 border border-primary">Berjalan</span>';
                                    } elseif ($row['status'] == 'completed') {
                                        echo '<span class="badge text-success bg-success bg-opacity-10 border border-success">Selesai</span>';
                                    } else {
                                        echo '<span class="badge text-danger bg-danger bg-opacity-10 border border-danger">Dibatalkan</span>';
                                    }
                                    ?>
                                </td>

                                <td>
                                    <?php if (!empty($row['payment_proof'])): ?>
                                        <a href="../uploads/payments/<?= $row['payment_proof']; ?>" target="_blank" class="btn btn-outline-dark btn-sm py-1 px-2" style="font-size: 0.75rem;">
                                            <i class="bi bi-image me-1"></i> Lihat Bukti
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small fst-italic">Belum upload</span>
                                    <?php endif; ?>
                                </td>

                                <td class="text-end pe-4">
                                    <a href="rentals_edit.php?id=<?= $row['rental_id']; ?>" class="btn btn-dark btn-sm py-1 px-3" style="font-size: 0.8rem;">
                                        Proses
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>