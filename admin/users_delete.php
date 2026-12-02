<?php
session_start();
include '../koneksi.php';

if ($_SESSION['role'] != 'admin') {
    echo "<script>alert('Akses Ditolak! Anda bukan Super Admin.'); window.location='index.php';</script>";
    exit; 
}

$id = $_GET['id'];

if ($id == $_SESSION['user_id']) {
    echo "<script>alert('You cannot delete your own account!'); window.location='users.php';</script>";
    exit;
}

$query = "DELETE FROM users WHERE user_id = '$id'";

if (mysqli_query($koneksi, $query)) {
    echo "<script>alert('User deleted successfully!'); window.location='users.php';</script>";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
