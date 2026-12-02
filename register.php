<?php
session_start();
include 'koneksi.php';

// Jika sudah login, tendang ke index
if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['register'])) {
    // Ambil data teks
    $username = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['username']));
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    $full_name = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['full_name']));
    $phone_number = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['phone_number']));
    $address = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['address']));

    // Cek apakah username sudah ada
    $cek_user = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");

    if (mysqli_num_rows($cek_user) > 0) {
        $error = "Username sudah terpakai! Silakan pilih yang lain.";
    } else {
        // Inisialisasi variabel nama file
        $nama_file_ktp = "";
        $nama_file_kk = "";
        $upload_sukses = true;

        // Folder tujuan upload
        $target_dir = "uploads/register/";

        // Cek dan proses upload KTP
        if (isset($_FILES['foto_ktp']) && $_FILES['foto_ktp']['error'] == 0) {
            $file_extension = pathinfo($_FILES["foto_ktp"]["name"], PATHINFO_EXTENSION);
            $nama_file_ktp = $username . '_ktp_' . time() . '.' . $file_extension;
            $target_file = $target_dir . $nama_file_ktp;

            if (!move_uploaded_file($_FILES["foto_ktp"]["tmp_name"], $target_file)) {
                $error = "Gagal mengupload foto KTP.";
                $upload_sukses = false;
            }
        } else {
            $error = "Foto KTP wajib diupload.";
            $upload_sukses = false;
        }

        // Cek dan proses upload KK (hanya jika KTP sukses/ada)
        if ($upload_sukses && isset($_FILES['foto_kk']) && $_FILES['foto_kk']['error'] == 0) {
            $file_extension = pathinfo($_FILES["foto_kk"]["name"], PATHINFO_EXTENSION);
            $nama_file_kk = $username . '_kk_' . time() . '.' . $file_extension;
            $target_file = $target_dir . $nama_file_kk;

            if (!move_uploaded_file($_FILES["foto_kk"]["tmp_name"], $target_file)) {
                $error = "Gagal mengupload foto KK.";
                $upload_sukses = false;
            }
        } else if ($upload_sukses) {
            $error = "Foto KK wajib diupload.";
            $upload_sukses = false;
        }


        // Lanjut simpan ke database JIKA upload sukses semua
        if ($upload_sukses) {
            // Hash password
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // Query INSERT baru, menyertakan foto_ktp dan foto_kk
            $query = "INSERT INTO users (username, password, full_name, phone_number, address, role, foto_ktp, foto_kk) 
                      VALUES ('$username', '$password_hash', '$full_name', '$phone_number', '$address', 'customer', '$nama_file_ktp', '$nama_file_kk')";

            if (mysqli_query($koneksi, $query)) {
                echo "<script>alert('Registrasi Berhasil! Silahkan Login.'); window.location='login.php';</script>";
                exit; // Hentikan eksekusi script setelah redirect
            } else {
                $error = "Terjadi kesalahan sistem database: " . mysqli_error($koneksi);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | RentalMobilku</title>
    <link rel="icon" href="img/logo.jpg" type="image/jpg">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">

    <style>
        /* PERBAIKAN: Menghapus Flexbox Center Vertikal agar tidak terpotong */
        body {
            background-color: #f4f6f9;
            min-height: 100vh;
            padding-top: 50px;
            padding-bottom: 100px;
        }

        .register-card {
            width: 100%;
            border: 1px solid #dee2e6;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .ls-1 {
            letter-spacing: 1px;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">

                <div class="text-center mb-5">
                    <h2 class="fw-bold text-dark mb-1" style="letter-spacing: -1px;">Zein<span
                            class="fw-light">RentCar</span></h2>
                    <p class="text-muted small text-uppercase ls-1">Registrasi Pelanggan Baru</p>
                </div>

                <div class="card dashboard-card register-card bg-white">
                    <div class="card-body p-4 p-md-5">

                        <h4 class="fw-bold text-center mb-4">Buat Akun</h4>

                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger py-2 text-center small mb-4" role="alert">
                                <i class="bi bi-exclamation-circle me-1"></i> <?= $error; ?>
                            </div>
                        <?php endif; ?>

                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label
                                        class="form-label fw-semibold small text-muted text-uppercase ls-1">Username</label>
                                    <input type="text" name="username" class="form-control" required
                                        placeholder="User ID"
                                        value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label
                                        class="form-label fw-semibold small text-muted text-uppercase ls-1">Password</label>
                                    <input type="password" name="password" class="form-control" required
                                        placeholder="Kata Sandi">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-muted text-uppercase ls-1">Nama
                                    Lengkap</label>
                                <input type="text" name="full_name" class="form-control" required
                                    placeholder="Sesuai Identitas"
                                    value="<?= isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : '' ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-muted text-uppercase ls-1">No.
                                    WhatsApp</label>
                                <input type="number" name="phone_number" class="form-control" required
                                    placeholder="08xxxxxxxxxx"
                                    value="<?= isset($_POST['phone_number']) ? htmlspecialchars($_POST['phone_number']) : '' ?>">
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold small text-muted text-uppercase ls-1">Alamat
                                    Lengkap</label>
                                <textarea name="address" class="form-control" rows="3" required
                                    placeholder="Jalan, RT/RW, Kecamatan, Kota..."><?= isset($_POST['address']) ? htmlspecialchars($_POST['address']) : '' ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-muted text-uppercase ls-1">Foto
                                    KTP</label>
                                <input type="file" name="foto_ktp" class="form-control" accept="image/*" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-muted text-uppercase ls-1">Foto Kartu
                                    Keluarga (KK)</label>
                                <input type="file" name="foto_kk" class="form-control" accept="image/*" required>
                            </div>

                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" name="register" class="btn btn-dark btn-lg fw-bold fs-6 py-2">
                                    Daftar Sekarang
                                </button>
                            </div>
                        </form>

                        <div class="text-center mt-4 pt-2 border-top">
                            <small class="text-muted d-block mb-1">Sudah memiliki akun?</small>
                            <a href="login.php"
                                class="text-dark fw-bold text-decoration-none px-3 py-1 border rounded bg-light">Login
                                Disini</a>
                        </div>

                    </div>
                </div>

                <div class="text-center mt-5 mb-5 text-muted small">
                    &copy; <?= date('Y'); ?> ZeinRentCar by Swandaru
                </div>

            </div>
        </div>
    </div>

</body>

</html>