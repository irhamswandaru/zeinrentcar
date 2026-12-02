<?php
session_start();
include '../koneksi.php';
include 'header.php'; // Pastikan Anda sudah punya header.php untuk admin

// Cek sesi login admin jika ada (sesuaikan dengan logika login admin Anda)
// if (!isset($_SESSION['admin'])) { header("Location: ../login.php"); exit; }
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Kelola Pengemudi (Supir)</h3>
            <p class="text-muted mb-0">Manajemen data supir RentalMobilku</p>
        </div>
        <a href="drivers_add.php" class="btn btn-dark">
            <i class="bi bi-plus-circle me-1"></i> Tambah Supir
        </a>
    </div>

    <div class="card dashboard-card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Nama Lengkap</th>
                            <th>Tarif (per hari)</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = mysqli_query($koneksi, "SELECT * FROM drivers ORDER BY driver_id DESC");
                        $no = 1;

                        if (mysqli_num_rows($query) == 0):
                        ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada data supir.</td>
                            </tr>
                        <?php
                        endif;

                        while ($row = mysqli_fetch_assoc($query)):
                        ?>
                            <tr>
                                <td class="ps-4"><?= $no++; ?></td>
                                <td><strong class="text-dark"><?= $row['name']; ?></strong></td>
                                <td>Rp <?= number_format($row['price_per_day'], 0, ',', '.'); ?></td>
                                <td>
                                    <?php if ($row['status'] == 'available'): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success">Tersedia</span>
                                    <?php else: ?>
                                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">Sedang Bertugas</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="drivers_edit.php?id=<?= $row['driver_id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <a href="drivers_delete.php?id=<?= $row['driver_id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus data supir ini?');">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>