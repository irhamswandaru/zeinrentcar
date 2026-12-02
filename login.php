<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['login'])) {
    if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'staff') {
        header("Location: admin/index.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {

            $_SESSION['login']     = true;
            $_SESSION['user_id']   = $row['user_id'];
            $_SESSION['username']  = $row['username'];
            $_SESSION['role']      = $row['role'];
            $_SESSION['full_name'] = $row['full_name'];

            if ($row['role'] == 'admin' || $row['role'] == 'staff') {
                header("Location: admin/index.php");
            } else {
                header("Location: index.php");
            }
            exit;
        }
    }

    $error = true;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | RentalMobilku</title>
    <link rel="icon" href="img/logo.jpg" type="image/jpg">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/style.css">

    <style>
        body {
            background-color: #f4f6f9;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            border: 1px solid #eee;
            border-radius: 12px;
        }

        .form-control:focus {
            border-color: #212529;
            box-shadow: 0 0 0 0.25rem rgba(33, 37, 41, 0.25);
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">

                <div class="text-center mb-4">
                    <h2 class="fw-bold text-dark mb-1">Zein<span class="fw-light">RentCar</span></h2>
                    <p class="text-muted small">Silakan login untuk melanjutkan</p>
                </div>

                <div class="card dashboard-card login-card shadow-sm mx-auto">
                    <div class="card-body p-4 p-md-5">

                        <h4 class="fw-bold text-center mb-4">Login System</h4>

                        <?php if (isset($error)) : ?>
                            <div class="alert alert-danger py-2 text-center small" role="alert">
                                <i class="bi bi-exclamation-circle me-1"></i> Username atau Password salah!
                            </div>
                        <?php endif; ?>

                        <form action="" method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-muted text-uppercase ls-1">Username</label>
                                <input type="text" name="username" class="form-control form-control-lg fs-6" placeholder="Masukkan username" required autofocus>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold small text-muted text-uppercase ls-1">Password</label>
                                <input type="password" name="password" class="form-control form-control-lg fs-6" placeholder="Masukkan password" required>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="login" class="btn btn-dark btn-lg fw-bold fs-6 py-2">
                                    Masuk Sekarang
                                </button>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <small class="text-muted">Belum punya akun?</small>
                            <a href="register.php" class="text-dark fw-bold text-decoration-none">Daftar disini</a>
                        </div>

                    </div>
                </div>

                <div class="text-center mt-4 text-muted small">
                    &copy; <?= date('Y'); ?> ZeinRentCar by Swandaru
                </div>

            </div>
        </div>
    </div>

</body>

</html>