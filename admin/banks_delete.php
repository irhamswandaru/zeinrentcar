<?php
session_start();
include '../koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM payment_methods WHERE id='$id'");
    echo "<script>alert('Rekening berhasil dihapus!'); window.location='banks.php';</script>";
}
