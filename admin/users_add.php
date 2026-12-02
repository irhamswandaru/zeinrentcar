<?php
include 'header.php';
include '../koneksi.php';

if ($_SESSION['role'] != 'admin') {
    echo "<script>alert('Akses Ditolak! Anda bukan Super Admin.'); window.location='index.php';</script>";
    exit;
}

if (isset($_POST['submit'])) {
    $username  = $_POST['username'];
    $password  = $_POST['password'];
    $fullname  = $_POST['full_name'];
    $phone     = $_POST['phone_number'];
    $address   = $_POST['address'];
    $role      = $_POST['role'];

    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Username already exists!');</script>";
    } else {
        $pass_hash = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users (username, password, full_name, phone_number, address, role) 
                  VALUES ('$username', '$pass_hash', '$fullname', '$phone', '$address', '$role')";

        if (mysqli_query($koneksi, $query)) {
            echo "<script>alert('New staff added!'); window.location='users.php';</script>";
        } else {
            echo "Error: " . mysqli_error($koneksi);
        }
    }
}
?>

<div class="container mt-4">

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card dashboard-card">
                <div class="card-header bg-light fw-semibold">
                    Tambah Staff Baru
                </div>

                <div class="card-body">
                    <form action="" method="POST">

                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="full_name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-select">
                                <option value="staff">Staff</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No. HP</label>
                            <input type="text" name="phone_number" class="form-control" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Alamat</label>
                            <textarea name="address" class="form-control" rows="3" required></textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="users.php" class="btn btn-outline-secondary btn-sm">
                                Kembali
                            </a>
                            <button type="submit" name="submit" class="btn btn-outline-dark btn-sm">
                                Simpan User
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>

</div>

<?php include 'footer.php'; ?>