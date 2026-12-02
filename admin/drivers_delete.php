<?php
session_start();
include '../koneksi.php';


if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $cek_rental = mysqli_query($koneksi, "SELECT * FROM rentals WHERE driver_id='$id' AND (status='pending' OR status='active')");

    if (mysqli_num_rows($cek_rental) > 0) {
        echo "<script>alert('Gagal! Supir ini masih terikat dengan transaksi penyewaan yang belum selesai.'); window.location='drivers.php';</script>";
    } else {
        $hapus = mysqli_query($koneksi, "DELETE FROM drivers WHERE driver_id='$id'");

        if ($hapus) {
            echo "<script>alert('Data supir berhasil dihapus!'); window.location='drivers.php';</script>";
        } else {
            echo "<script>alert('Gagal menghapus data. Ada error di sistem.'); window.location='drivers.php';</script>";
        }
    }
} else {
    header("Location: drivers.php");
}
