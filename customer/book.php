<?php
include 'header.php';
include '../koneksi.php';

$id_mobil = $_GET['car_id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM cars WHERE car_id='$id_mobil'"));

if (isset($_POST['submit'])) {
    $tgl_mulai = $_POST['rent_date'];
    $tgl_selesai = $_POST['return_date'];
    $pakai_supir = $_POST['pakai_supir']; 
    $pickup_method = $_POST['pickup_method']; // TAMBAHAN: Mengambil metode pengambilan

    if ($tgl_selesai < $tgl_mulai) {
        echo "<script>alert('Tanggal pengembalian tidak boleh lebih awal!');</script>";
    } else {
        $start = new DateTime($tgl_mulai);
        $end = new DateTime($tgl_selesai);
        $diff = $start->diff($end);
        $hari = max(1, $diff->days);

        // Hitung harga dasar mobil
        $biaya_mobil = $hari * $data['price_per_day'];
        $biaya_supir = 0;
        $driver_id_val = "NULL"; // Default jika tidak pakai supir

        // Logika pencarian supir otomatis
        if ($pakai_supir == '1') {
            // Cari 1 supir yang statusnya tersedia
            $get_driver = mysqli_query($koneksi, "SELECT * FROM drivers WHERE status='available' LIMIT 1");

            if (mysqli_num_rows($get_driver) > 0) {
                $data_driver = mysqli_fetch_assoc($get_driver);
                $driver_id_val = "'" . $data_driver['driver_id'] . "'";
                $biaya_supir = $hari * $data_driver['price_per_day'];
            } else {
                // Jika semua supir sedang dirental
                echo "<script>alert('Maaf, saat ini semua supir sedang bertugas! Silakan pilih Lepas Kunci atau coba jadwal lain.'); window.history.back();</script>";
                exit; // Hentikan proses eksekusi
            }
        }

        // Total keseluruhan
        $total = $biaya_mobil + $biaya_supir;

        // PERBAIKAN QUERY: Menambahkan kolom dan value pickup_method
        mysqli_query($koneksi, "INSERT INTO rentals (user_id, car_id, driver_id, pickup_method, rent_date, return_date, total_price, status) 
                                VALUES ('$_SESSION[user_id]', '$id_mobil', $driver_id_val, '$pickup_method', '$tgl_mulai', '$tgl_selesai', '$total', 'pending')");

        // Update status mobil menjadi disewa
        mysqli_query($koneksi, "UPDATE cars SET status='rented' WHERE car_id='$id_mobil'");

        // Update status supir menjadi disewa (jika menggunakan supir)
        if ($pakai_supir == '1') {
            mysqli_query($koneksi, "UPDATE drivers SET status='rented' WHERE driver_id=" . $driver_id_val);
        }

        echo "<script>alert('Pemesanan berhasil! Silakan upload bukti pembayaran.'); window.location='index.php';</script>";
    }
}
?>

<div class="row justify-content-center pt-4">
    <div class="col-md-6">

        <div class="text-center mb-4">
            <h3 class="fw-bold">Form Booking</h3>
            <p class="text-muted">Lengkapi detail durasi penyewaan mobil Anda</p>
        </div>

        <div class="card dashboard-card shadow-sm">
            <div class="card-body p-4">

                <div class="d-flex align-items-center mb-4 p-3 border rounded bg-light">
                    <div class="flex-shrink-0">
                        <img src="../uploads/cars/<?= $data['image']; ?>"
                            alt="Mobil"
                            style="width: 100px; height: 65px; object-fit: cover; border-radius: 6px; border: 1px solid #ddd;">
                    </div>

                    <div class="flex-grow-1 ms-3">
                        <h5 class="fw-bold mb-0"><?= $data['brand']; ?> <?= $data['model']; ?></h5>
                        <small class="text-muted d-block mb-1"><?= $data['plate_number']; ?></small>
                        <span class="badge bg-dark">Rp <?= number_format($data['price_per_day'], 0, ',', '.'); ?> / hari</span>
                    </div>
                </div>

                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tanggal Mulai</label>
                            <input type="date" name="rent_date" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tanggal Kembali</label>
                            <input type="date" name="return_date" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Metode Pengambilan Mobil</label>
                        <select name="pickup_method" class="form-select" required>
                            <option value="ambil_sendiri">Ambil Sendiri di Showroom</option>
                            <option value="diantar">Antar ke Alamat Saya (Gratis)</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Opsi Pengemudi</label>
                        <select name="pakai_supir" class="form-select" required>
                            <option value="0">Lepas Kunci (Tanpa Supir)</option>
                            <option value="1">Gunakan Supir (+ Rp 150.000/hari)</option>
                        </select>
                    </div>

                    <div class="alert alert-light border text-center text-muted small py-2 mb-4">
                        <i class="bi bi-info-circle"></i> Total harga akan dihitung otomatis oleh sistem.
                    </div>

                    <div class="d-grid gap-2">
                        <button class="btn btn-primary py-2 fw-bold" name="submit">
                            Konfirmasi Booking
                        </button>

                        <a href="../index.php" class="btn btn-outline-secondary py-2">
                            Batal
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>