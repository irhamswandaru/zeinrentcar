<?php
session_start();
include '../koneksi.php';
include 'header.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM payment_methods WHERE id = '$id'"));

if (isset($_POST['submit'])) {
    $bank_name = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['bank_name']));
    $account_number = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['account_number']));
    $account_name = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['account_name']));
    $status = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['status']));

    $query = "UPDATE payment_methods SET bank_name='$bank_name', account_number='$account_number', account_name='$account_name', status='$status' WHERE id='$id'";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Rekening berhasil diupdate!'); window.location='banks.php';</script>";
    }
}
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white pt-3 pb-2">
                    <h5 class="fw-bold mb-0">Edit Rekening</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Bank</label>
                            <input type="text" name="bank_name" class="form-control" value="<?= $data['bank_name']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nomor Rekening</label>
                            <input type="text" name="account_number" class="form-control" value="<?= $data['account_number']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Atas Nama</label>
                            <input type="text" name="account_name" class="form-control" value="<?= $data['account_name']; ?>" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="active" <?= ($data['status'] == 'active') ? 'selected' : ''; ?>>Aktif</option>
                                <option value="inactive" <?= ($data['status'] == 'inactive') ? 'selected' : ''; ?>>Tidak Aktif (Maintenance)</option>
                            </select>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" name="submit" class="btn btn-dark w-100">Update</button>
                            <a href="banks.php" class="btn btn-outline-secondary w-100">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>