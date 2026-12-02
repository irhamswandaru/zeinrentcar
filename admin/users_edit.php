<?php
include 'header.php';
include '../koneksi.php';

if ($_SESSION['role'] != 'admin') {
    echo "<script>alert('Akses Ditolak! Anda bukan Super Admin.'); window.location='index.php';</script>";
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE user_id='$id'");
$row = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $fullname  = $_POST['full_name'];
    $phone     = $_POST['phone_number'];
    $address   = $_POST['address'];
    $role      = $_POST['role'];

    $password_baru = $_POST['password'];

    if (!empty($password_baru)) {
        $pass_hash = password_hash($password_baru, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET full_name='$fullname', phone_number='$phone', address='$address', role='$role', password='$pass_hash' WHERE user_id='$id'";
    } else {
        $sql = "UPDATE users SET full_name='$fullname', phone_number='$phone', address='$address', role='$role' WHERE user_id='$id'";
    }

    if (mysqli_query($koneksi, $sql)) {
        echo "<script>alert('User data updated!'); window.location='users.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<div class="container mt-4">

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card dashboard-card">
                <div class="card-header bg-light fw-semibold">
                    Edit User
                </div>

                <div class="card-body">
                    <form action="" method="POST">

                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" value="<?= $row['username']; ?>" disabled>
                            <small class="text-muted">Username tidak dapat diubah</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="full_name" class="form-control" value="<?= $row['full_name']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-select">
                                <option value="staff" <?= $row['role'] == 'staff' ? 'selected' : ''; ?>>Staff</option>
                                <option value="admin" <?= $row['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No. HP</label>
                            <input type="text" name="phone_number" class="form-control" value="<?= $row['phone_number']; ?>" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Alamat</label>
                            <textarea name="address" class="form-control" rows="3" required><?= $row['address']; ?></textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="users.php" class="btn btn-outline-secondary btn-sm">
                                Kembali
                            </a>
                            <button type="submit" name="update" class="btn btn-outline-dark btn-sm">
                                Update User
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>

</div>

<?php include 'footer.php'; ?>