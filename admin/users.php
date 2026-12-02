<?php
include 'header.php';
include '../koneksi.php';

if ($_SESSION['role'] != 'admin') {
    echo "<script>alert('Akses Ditolak! Anda bukan Super Admin.'); window.location='index.php';</script>";
    exit;
}
?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
        <div>
            <h3 class="fw-bold mb-0">Management Staff</h3>
            <small class="text-muted">Kelola akun admin dan staff</small>
        </div>
        <a href="users_add.php" class="btn btn-outline-dark btn-sm">
            + Tambah Staff
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle dashboard-table">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>No. HP</th>
                    <th width="130">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = mysqli_query($koneksi, "SELECT * FROM users WHERE role IN ('admin','staff') ORDER BY user_id DESC");
                $no = 1;
                while ($row = mysqli_fetch_assoc($query)) :
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['full_name']; ?></td>
                        <td><?= $row['username']; ?></td>
                        <td>
                            <?php if ($row['role'] == 'admin'): ?>
                                <span class="badge badge-admin">Super Admin</span>
                            <?php else: ?>
                                <span class="badge badge-rented">Staff</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $row['phone_number']; ?></td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-2">

                                <a href="users_edit.php?id=<?= $row['user_id']; ?>"
                                    class="btn btn-sm btn-outline-secondary"
                                    title="Edit User">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <?php if ($_SESSION['user_id'] != $row['user_id']): ?>
                                    <a href="users_delete.php?id=<?= $row['user_id']; ?>"
                                        class="btn btn-sm btn-dark"
                                        onclick="return confirm('Yakin ingin menghapus user ini?');"
                                        title="Hapus User">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                <?php endif; ?>

                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>
<?php include 'footer.php'; ?>