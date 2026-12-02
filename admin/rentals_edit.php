<?php
include 'header.php';
include '../koneksi.php';

$id = $_GET['id'];

// Ambil data lengkap transaksi termasuk data mobil dan kolom fine_multiplier baru
$query = "SELECT rentals.*, users.full_name, cars.brand, cars.model, cars.price_per_day 
          FROM rentals 
          JOIN users ON rentals.user_id = users.user_id 
          JOIN cars ON rentals.car_id = cars.car_id 
          WHERE rentals.rental_id = '$id'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $status = $_POST['status'];
    $fine   = $_POST['fine_amount'];
    $multiplier = $_POST['fine_multiplier']; // Ambil nilai pengali pilihan admin
    $actual_return_date = $_POST['actual_return_date'];

    $car_id = $data['car_id'];
    $driver_id = $data['driver_id'];

    if ($status == 'completed') {
        mysqli_query($koneksi, "UPDATE cars SET status='available' WHERE car_id='$car_id'");
        if (!empty($driver_id)) {
            mysqli_query($koneksi, "UPDATE drivers SET status='available' WHERE driver_id='$driver_id'");
        }
        // Simpan fine_multiplier dan fine_amount ke database
        $sql = "UPDATE rentals SET status='$status', fine_amount='$fine', fine_multiplier='$multiplier', actual_return_date='$actual_return_date' WHERE rental_id='$id'";
    } else if ($status == 'active') {
        mysqli_query($koneksi, "UPDATE cars SET status='rented' WHERE car_id='$car_id'");
        if (!empty($driver_id)) {
            mysqli_query($koneksi, "UPDATE drivers SET status='rented' WHERE driver_id='$driver_id'");
        }
        $sql = "UPDATE rentals SET status='$status', fine_amount='$fine', fine_multiplier='$multiplier', actual_return_date=NULL WHERE rental_id='$id'";
    } else if ($status == 'cancelled') {
        mysqli_query($koneksi, "UPDATE cars SET status='available' WHERE car_id='$car_id'");
        if (!empty($driver_id)) {
            mysqli_query($koneksi, "UPDATE drivers SET status='available' WHERE driver_id='$driver_id'");
        }
        $sql = "UPDATE rentals SET status='$status', fine_amount='$fine', fine_multiplier='$multiplier', actual_return_date=NULL WHERE rental_id='$id'";
    } else {
        $sql = "UPDATE rentals SET status='$status', fine_amount='$fine', fine_multiplier='$multiplier' WHERE rental_id='$id'";
    }

    if (mysqli_query($koneksi, $sql)) {
        echo "<script>alert('Transaction updated!'); window.location='rentals.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card dashboard-card mb-4 shadow-sm border-0">
                <div class="card-header bg-dark text-white fw-semibold py-3">
                    <i class="bi bi-gear-fill me-2"></i>Proses Transaksi #<?= $data['rental_id']; ?>
                </div>

                <div class="card-body p-4">

                    <div class="card bg-light border-0 mb-4">
                        <div class="card-body p-3">
                            <h6 class="fw-bold text-dark mb-3 pb-2 border-bottom"><i class="bi bi-info-circle-fill me-2"></i>Informasi Penyewaan</h6>
                            <div class="row g-2 small">
                                <div class="col-sm-4 text-muted">Nama Pelanggan</div>
                                <div class="col-sm-8 text-dark fw-semibold">: <?= $data['full_name']; ?></div>

                                <div class="col-sm-4 text-muted">Armada Mobil</div>
                                <div class="col-sm-8 text-dark fw-semibold">: <?= $data['brand']; ?> <?= $data['model']; ?></div>

                                <div class="col-sm-4 text-muted">Metode Pengambilan</div>
                                <div class="col-sm-8 fw-bold text-primary">: <?= $data['pickup_method'] == 'diantar' ? '🚚 Diantar ke Alamat' : '🏢 Ambil Sendiri'; ?></div>

                                <div class="col-sm-4 text-muted">Periode Kontrak</div>
                                <div class="col-sm-8 text-dark fw-semibold">: <?= date('d/m/Y', strtotime($data['rent_date'])); ?> s/d <?= date('d/m/Y', strtotime($data['return_date'])); ?></div>

                                <div class="col-sm-4 text-muted">Total Harga Sewa</div>
                                <div class="col-sm-8 text-dark fw-bold">: Rp <?= number_format($data['total_price'], 0, ',', '.'); ?></div>
                            </div>
                        </div>
                    </div>

                    <?php if (!empty($data['payment_proof'])): ?>
                        <div class="mb-4 text-center bg-light p-3 rounded border">
                            <label class="fw-semibold mb-2 d-block text-muted small text-uppercase">Bukti Transfer Pelanggan</label>
                            <a href="../uploads/payments/<?= $data['payment_proof']; ?>" target="_blank">
                                <img src="../uploads/payments/<?= $data['payment_proof']; ?>" class="img-thumbnail shadow-sm" style="max-height: 250px; object-fit: contain;">
                            </a>
                            <small class="d-block text-muted mt-2"><i class="bi bi-zoom-in"></i> Klik gambar untuk memperbesar</small>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-secondary text-center py-3 mb-4 small">
                            <i class="bi bi-clock-history d-block fs-3 mb-1"></i> Bukti pembayaran belum diunggah oleh pelanggan.
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST">

                        <input type="hidden" id="price_per_day" value="<?= $data['price_per_day']; ?>">
                        <input type="hidden" id="return_date" value="<?= $data['return_date']; ?>">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status Transaksi</label>
                            <select name="status" id="status_transaksi" class="form-select" required>
                                <option value="pending" <?= $data['status'] == 'pending' ? 'selected' : ''; ?>>Menunggu Pembayaran</option>
                                <option value="active" <?= $data['status'] == 'active' ? 'selected' : ''; ?>>Berjalan (Mobil Disewa)</option>
                                <option value="completed" <?= $data['status'] == 'completed' ? 'selected' : ''; ?>>Selesai (Mobil Dikembalikan)</option>
                                <option value="cancelled" <?= $data['status'] == 'cancelled' ? 'selected' : ''; ?>>Dibatalkan</option>
                            </select>
                            <div class="form-text text-muted small mt-1">
                                • Pilih <strong>Berjalan</strong> jika kendaraan resmi diserahterimakan.<br>
                                • Pilih <strong>Selesai</strong> jika unit armada telah dikembalikan ke showroom.
                            </div>
                        </div>

                        <div id="panel_keterlambatan" style="display: none;" class="p-3 bg-light border rounded mb-3">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Tanggal Dikembalikan (Aktual)</label>
                                <input type="date" name="actual_return_date" id="actual_return_date" class="form-control"
                                    value="<?= $data['actual_return_date'] ? $data['actual_return_date'] : date('Y-m-d'); ?>">
                            </div>

                            <div class="mb-0">
                                <label class="form-label fw-semibold">Multiplier / Pengali Denda</label>
                                <select name="fine_multiplier" id="fine_multiplier" class="form-select">
                                    <option value="0" <?= $data['fine_multiplier'] == 0 ? 'selected' : ''; ?>>Tidak Terlambat (0x)</option>
                                    <option value="2" <?= $data['fine_multiplier'] == 2 ? 'selected' : ''; ?>>2x Harga Sewa Mobil / Hari</option>
                                    <option value="3" <?= $data['fine_multiplier'] == 3 ? 'selected' : ''; ?>>3x Harga Sewa Mobil / Hari</option>
                                    <option value="4" <?= $data['fine_multiplier'] == 4 ? 'selected' : ''; ?>>4x Harga Sewa Mobil / Hari</option>
                                    <option value="5" <?= $data['fine_multiplier'] == 5 ? 'selected' : ''; ?>>5x Harga Sewa Mobil / Hari</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Total Denda Bersih (Rp)</label>
                            <input type="number" name="fine_amount" id="fine_amount" class="form-control fw-bold text-danger"
                                value="<?= (int) $data['fine_amount']; ?>" readonly style="background-color: #e9ecef;">
                            <small class="text-primary fw-medium d-block mt-2" id="late_info">
                                Tidak ada keterlambatan.
                            </small>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-between">
                            <a href="rentals.php" class="btn btn-light border btn-sm px-3"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
                            <button type="submit" name="update" class="btn btn-dark btn-sm px-4"><i class="bi bi-check2-circle me-1"></i> Simpan Perubahan</button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const statusTransaksi = document.getElementById('status_transaksi');
        const panelKeterlambatan = document.getElementById('panel_keterlambatan');
        const returnDateInput = document.getElementById('return_date');
        const actualReturnInput = document.getElementById('actual_return_date');
        const multiplierSelect = document.getElementById('fine_multiplier');
        const fineAmountInput = document.getElementById('fine_amount');
        const lateInfo = document.getElementById('late_info');
        const pricePerDay = parseInt(document.getElementById('price_per_day').value);

        function togglePanel() {
            if (statusTransaksi.value === 'completed') {
                panelKeterlambatan.style.display = 'block';
                calculateFine();
            } else {
                panelKeterlambatan.style.display = 'none';
                fineAmountInput.value = 0;
                lateInfo.innerHTML = "Tidak ada keterlambatan.";
                lateInfo.className = "text-muted small d-block mt-2";
            }
        }

        function calculateFine() {
            if (statusTransaksi.value !== 'completed') return;

            const d1 = new Date(returnDateInput.value);
            const d2 = new Date(actualReturnInput.value);

            // Set ke jam 00:00:00 untuk menghindari bug selisih jam murni objek Date
            d1.setHours(0, 0, 0, 0);
            d2.setHours(0, 0, 0, 0);

            const timeDiff = d2.getTime() - d1.getTime();
            const daysLate = Math.ceil(timeDiff / (1000 * 3600 * 24));

            if (daysLate > 0) {
                const multiplier = parseInt(multiplierSelect.value);
                const totalFine = daysLate * (multiplier * pricePerDay);

                fineAmountInput.value = totalFine;
                lateInfo.innerHTML = `<i class="bi bi-exclamation-circle-fill me-1"></i> Terlambat: <strong>${daysLate} Hari</strong>. (Kalkulasi: ${daysLate} hari &times; [${multiplier}x Rp ${pricePerDay.toLocaleString('id-ID')}])`;
                lateInfo.className = "text-danger fw-medium d-block mt-2";
            } else {
                fineAmountInput.value = 0;
                lateInfo.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i> Aman. Dikembalikan tepat waktu atau lebih awal.`;
                lateInfo.className = "text-success fw-medium d-block mt-2";
            }
        }

        statusTransaksi.addEventListener('change', togglePanel);
        actualReturnInput.addEventListener('change', calculateFine);
        multiplierSelect.addEventListener('change', calculateFine);

        // Render awal halaman membaca status bawaan database saat halaman dibuka
        togglePanel();
    });
</script>

<?php include 'footer.php'; ?>