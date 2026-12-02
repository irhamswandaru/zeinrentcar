<?php
include 'header.php';
include '../koneksi.php';

$id = $_GET['id'];

// Ambil info total_price beserta fine_multiplier dinamis dari database rentals
$query_info = mysqli_query($koneksi, "SELECT rentals.total_price, rentals.fine_multiplier, cars.price_per_day, cars.brand, cars.model 
                                     FROM rentals 
                                     JOIN cars ON rentals.car_id = cars.car_id 
                                     WHERE rentals.rental_id='$id'");
$data_info  = mysqli_fetch_assoc($query_info);

$total_bayar = $data_info['total_price'];
$harga_mobil_harian = $data_info['price_per_day'];
$pengali_denda = $data_info['fine_multiplier'];

// Hitung besaran tarif denda harian secara dinamis berdasarkan kolom multiplier
$tarif_denda_per_hari = $harga_mobil_harian * $pengali_denda;

if (isset($_POST['upload'])) {
    $nama = date('YmdHis') . '_' . $_FILES['payment_proof']['name'];
    $tmp  = $_FILES['payment_proof']['tmp_name'];

    if (move_uploaded_file($tmp, "../uploads/payments/" . $nama)) {
        mysqli_query($koneksi, "UPDATE rentals SET payment_proof='$nama' WHERE rental_id='$id'");
        echo "<script>alert('Bukti pembayaran berhasil dikirim. Tunggu verifikasi admin.'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal mengupload gambar.');</script>";
    }
}
?>

<div class="row justify-content-center pt-4">
    <div class="col-md-5">

        <div class="text-center mb-4">
            <h3 class="fw-bold">Pembayaran</h3>
            <p class="text-muted">Selesaikan pesanan Anda dengan melakukan transfer</p>
        </div>

        <div class="alert alert-warning border-warning d-flex align-items-start p-3 mb-4 small text-dark" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2 fs-5 text-warning mt-0"></i>
            <div>
                <strong>Ketentuan Keterlambatan:</strong><br>
                Pengembalian unit armada <strong><?= $data_info['brand']; ?> <?= $data_info['model']; ?></strong> yang melewati batas waktu pemesanan akan dikenakan biaya denda keterlambatan baku sebesar <strong><?= $pengali_denda; ?>x lipat</strong> dari harga sewa normal, yaitu: <span class="text-danger fw-bold">Rp <?= number_format($tarif_denda_per_hari, 0, ',', '.'); ?> / hari</span>.
            </div>
        </div>

        <div class="card dashboard-card shadow-sm">
            <div class="card-body p-4">

                <div class="text-center border rounded p-3 mb-4 bg-light">
                    <small class="text-muted text-uppercase fw-bold ls-1">Total Tagihan</small>
                    <h2 class="fw-bold my-2">Rp <?= number_format($total_bayar, 0, ',', '.'); ?></h2>
                    <hr class="my-3 w-50 mx-auto">
                    <p class="mb-3 text-muted">Silakan transfer ke salah satu rekening resmi berikut:</p>

                    <?php
                    $banks = mysqli_query($koneksi, "SELECT * FROM payment_methods WHERE status = 'active'");

                    if (mysqli_num_rows($banks) > 0) {
                        while ($b = mysqli_fetch_assoc($banks)) {
                    ?>
                            <div class="mb-3">
                                <h5 class="fw-bold mb-0"><?= $b['bank_name']; ?> <?= $b['account_number']; ?></h5>
                                <small class="text-muted">a.n <?= $b['account_name']; ?></small>
                            </div>
                    <?php
                        }
                    } else {
                        echo "<div class='alert alert-danger py-2 mx-3 small'>Metode transfer bank sedang tidak tersedia. Hubungi CS.</div>";
                    }
                    ?>
                </div>

                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Upload Bukti Transfer</label>
                        <input type="file" name="payment_proof" class="form-control" required accept="image/*">
                        <div class="form-text text-muted">Format berkas didukung: JPG, PNG, JPEG.</div>
                    </div>

                    <div class="d-grid gap-2">
                        <button class="btn btn-primary py-2 fw-bold" name="upload">
                            Kirim Bukti Pembayaran
                        </button>

                        <a href="index.php" class="btn btn-outline-secondary py-2">
                            Batal / Kembali
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>