<?php
include '../../config/database.php';
include '../../classes/pemasok.php';
$db = (new Database())->getConnection();
$pemasok = new Pemasok($db);
if (isset($_GET['delete'])) {
    $pemasok->id = $_GET['delete'];
    $pemasok->delete();
    header("Location: pemasok.php");
}
$stmt = $pemasok->read();
$title = "Pemasok";
$page_title = "Data Pemasok";
include '../../includes/header.php';
?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between">
        <h6 class="mb-0">Kelola Pemasok</h6><a href="tambah_pemasok.php" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> Tambah Pemasok</a>
    </div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pemasok</th>
                    <th>Alamat</th>
                    <th>Kontak</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['nama'] ?></td>
                        <td></td>
                        <td><?= $row['kontak'] ?></td>
                        <td><a href="detail_pemasok.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                            <a href="edit_pemasok.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                            <a href="pemasok.php?delete=<?= $row['id'] ?>" onclick="return confirm('Anda yakin ingin menghapus data ini?')" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>