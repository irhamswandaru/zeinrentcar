<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container mt-4">

    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h3 class="fw-bold mb-0">Daftar Mobil</h3>
            <small class="text-muted">Manajemen data kendaraan</small>
        </div>
        <div class="col-md-6 text-end">
            <a href="cars_add.php" class="btn btn-outline-dark btn-sm">
                + Tambah Mobil
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th width="100">Foto</th>
                    <th>Mobil</th>
                    <th>Plat Nomor</th>
                    <th>Harga / Hari</th>
                    <th>Status</th>
                    <th width="130">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = mysqli_query($koneksi, "SELECT * FROM cars ORDER BY car_id DESC");
                $no = 1;
                while ($row = mysqli_fetch_assoc($query)) :
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>
                            <img src="../uploads/cars/<?= $row['image']; ?>"
                                class="img-car">
                        </td>
                        <td>
                            <strong><?= $row['brand']; ?></strong><br>
                            <span class="text-muted">
                                <?= $row['model']; ?> (<?= $row['year']; ?>)
                            </span>
                        </td>
                        <td><?= $row['plate_number']; ?></td>
                        <td>
                            Rp <?= number_format($row['price_per_day'], 0, ',', '.'); ?>
                        </td>
                        <td>
                            <?php if ($row['status'] == 'available'): ?>
                                <span class="badge badge-available">Tersedia</span>
                            <?php elseif ($row['status'] == 'rented'): ?>
                                <span class="badge badge-rented">Disewa</span>
                            <?php else: ?>
                                <span class="badge badge-maintenance">Bengkel</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-2">

                                <a href="cars_edit.php?id=<?= $row['car_id']; ?>"
                                    class="btn btn-sm btn-outline-secondary"
                                    title="Edit Data">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <a href="cars_delete.php?id=<?= $row['car_id']; ?>"
                                    class="btn btn-sm btn-dark"
                                    onclick="return confirm('Yakin ingin menghapus data mobil ini?');"
                                    title="Hapus Data">
                                    <i class="bi bi-trash"></i>
                                </a>

                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>
<?php include 'footer.php'; ?>