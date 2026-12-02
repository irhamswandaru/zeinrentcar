<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit;
}

$id_transaksi = $_GET['id'];
$user_id = $_SESSION['user_id'];

$query = mysqli_query($koneksi, "SELECT * FROM rentals WHERE rental_id='$id_transaksi' AND user_id='$user_id'");
$data = mysqli_fetch_assoc($query);


if ($data && $data['status'] == 'pending') {
    
    $id_mobil = $data['car_id'];

    $update_transaksi = mysqli_query($koneksi, "UPDATE rentals SET status='cancelled' WHERE rental_id='$id_transaksi'");

    $update_mobil = mysqli_query($koneksi, "UPDATE cars SET status='available' WHERE car_id='$id_mobil'");

    if ($update_transaksi && $update_mobil) {
        echo "<script>alert('Pesanan berhasil dibatalkan.'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal membatalkan pesanan.'); window.location='index.php';</script>";
    }

} else {
    echo "<script>alert('Pesanan tidak dapat dibatalkan (Mungkin sudah diproses atau bukan milik Anda).'); window.location='index.php';</script>";
}
?>