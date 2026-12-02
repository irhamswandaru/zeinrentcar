<?php
include '../koneksi.php';

$id = $_GET['id'];

// Ambil data foto lama untuk dihapus filenya dari folder (opsional, biar bersih)
$data = mysqli_query($koneksi, "SELECT image FROM cars WHERE car_id = '$id'");
$row = mysqli_fetch_assoc($data);
$foto = $row['image'];

if (file_exists("../uploads/cars/$foto") && $foto != 'no-image.jpg') {
    unlink("../uploads/cars/$foto"); // Hapus file fisik
}

// Hapus data dari database
$query = "DELETE FROM cars WHERE car_id = '$id'";

if (mysqli_query($koneksi, $query)) {
    echo "<script>alert('Car deleted successfully!'); window.location='cars.php';</script>";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>