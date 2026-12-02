<?php
session_start();
include '../koneksi.php';
include 'header.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Kelola Rekening Bank</h3>
            <p class="text-muted mb-0">Manajemen metode pembayaran transfer</p>
        </div>
        <a href="banks_add.php" class="btn btn-dark">
            <i class="bi bi-plus-circle me-1"></i> Tambah Rekening
        </a>
    </div>

    <div class="card dashboard-card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Nama Bank</th>
                            <th>Nomor Rekening</th>
                            <th>Atas Nama</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = mysqli_query($koneksi, "SELECT * FROM payment_methods ORDER BY id DESC");
                        $no = 1;
                        if (mysqli_num_rows($query) == 0):
                        ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada data rekening.</td>
                            </tr>
                        <?php endif; ?>

                        <?php while ($row = mysqli_fetch_assoc($query)): ?>
                            <tr>
                                <td class="ps-4"><?= $no++; ?></td>
                                <td><strong class="text-dark"><?= $row['bank_name']; ?></strong></td>
                                <td><?= $row['account_number']; ?></td>
                                <td><?= $row['account_name']; ?></td>
                                <td>
                                    <?php if ($row['status'] == 'active'): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">Tidak Aktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="banks_edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <a href="banks_delete.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus?');">Hapus</a>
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