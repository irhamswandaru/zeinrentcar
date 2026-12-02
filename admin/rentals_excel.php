<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['login']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'staff')) {
    header("Location: ../login.php");
    exit;
}

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Transaksi_Rental_" . date('Ymd_His') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        .title { text-align: center; font-family: sans-serif; font-weight: bold; font-size: 14pt; margin-bottom: 5px; }
        .subtitle { text-align: center; font-family: sans-serif; font-size: 10pt; margin-bottom: 20px; color: #555; }
        table { border-collapse: collapse; width: 100%; font-family: sans-serif; font-size: 10pt; }
        th { background-color: #212529; color: white; font-weight: bold; padding: 8px; border: 1px solid #000; text-align: center; }
        td { padding: 8px; border: 1px solid #000; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
    </style>
</head>
<body>

    <div class="title">LAPORAN TRANSAKSI PENYEWAAAN MOBIL</div>
    <div class="title">ZEINRENTCAR (RENTALMOBILKU)</div>
    <div class="subtitle">Tanggal Ekspor: <?= date('d/m/Y H:i'); ?> | Oleh: <?= $_SESSION['full_name']; ?></div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Transaksi</th>
                <th>Nama Pelanggan</th>
                <th>Mobil</th>
                <th>No. Plat</th>
                <th>Metode Ambil</th>
                <th>Pengemudi</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Kembali Kontrak</th>
                <th>Tanggal Kembali Aktual</th>
                <th>Total Harga Sewa (Rp)</th>
                <th>Pengali Denda</th>
                <th>Total Denda (Rp)</th>
                <th>Status Transaksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Query mengambil seluruh data transaksi secara lengkap
            $query = "SELECT rentals.*, users.full_name, cars.brand, cars.model, cars.plate_number, drivers.name AS driver_name 
                      FROM rentals 
                      JOIN users ON rentals.user_id = users.user_id 
                      JOIN cars ON rentals.car_id = cars.car_id 
                      LEFT JOIN drivers ON rentals.driver_id = drivers.driver_id
                      ORDER BY rentals.rental_id DESC";

            $result = mysqli_query($koneksi, $query);
            $no = 1;

            $grand_total_sewa = 0;
            $grand_total_denda = 0;

            while ($row = mysqli_fetch_assoc($result)) :
                $grand_total_sewa += $row['total_price'];
                $grand_total_denda += $row['fine_amount'];
                
                $status_teks = '';
                if ($row['status'] == 'pending') $status_teks = 'Menunggu';
                elseif ($row['status'] == 'active') $status_teks = 'Berjalan';
                elseif ($row['status'] == 'completed') $status_teks = 'Selesai';
                else $status_teks = 'Dibatalkan';
            ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td class="text-center">#<?= $row['rental_id']; ?></td>
                    <td><?= $row['full_name']; ?></td>
                    <td><?= $row['brand']; ?> <?= $row['model']; ?></td>
                    <td class="text-center"><?= $row['plate_number']; ?></td>
                    <td class="text-center"><?= $row['pickup_method'] == 'diantar' ? 'Diantar' : 'Ambil Sendiri'; ?></td>
                    <td><?= !empty($row['driver_id']) ? $row['driver_name'] : 'Lepas Kunci'; ?></td>
                    <td class="text-center"><?= date('d/m/Y', strtotime($row['rent_date'])); ?></td>
                    <td class="text-center"><?= date('d/m/Y', strtotime($row['return_date'])); ?></td>
                    <td class="text-center"><?= $row['actual_return_date'] ? date('d/m/Y', strtotime($row['actual_return_date'])) : '-'; ?></td>
                    <td class="text-right"><?= $row['total_price']; ?></td>
                    <td class="text-center"><?= $row['fine_multiplier']; ?>x</td>
                    <td class="text-right"><?= $row['fine_amount']; ?></td>
                    <td class="text-center"><?= $status_teks; ?></td>
                </tr>
            <?php endwhile; ?>
            
            <tr class="fw-bold" style="background-color: #f2f2f2;">
                <td colspan="10" class="text-right">TOTAL AKUMULASI KESELURUHAN:</td>
                <td class="text-right"><?= $grand_total_sewa; ?></td>
                <td></td>
                <td class="text-right"><?= $grand_total_denda; ?></td>
                <td></td>
            </tr>
        </tbody>
    </table>

</body>
</html>