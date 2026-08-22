<?php
include '../../config/database.php';
include '../../classes/kategori.php';
$db = (new Database())->getConnection();
$kategori = new Kategori($db);

if (isset($_GET['delete'])) {
    $kategori->id = $_GET['delete'];
    if ($kategori->delete()) header("Location: kategori.php?msg=deleted");
}
$stmt = $kategori->read();
$title = "Kategori";
$page_title = "Data Kategori";
include '../../includes/header.php';
?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between">

        <h6 class="mb-0">Kelola Kategori</h6> <a href="tambah_kategori.php" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> Tambah Kategori</a>
    </div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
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
                        <td><a href="detail_kategori.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                            <a href="edit_kategori.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                            <a href="kategori.php?delete=<?= $row['id'] ?>" onclick="return confirm('Anda yakin ingin menghapus data ini?')" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>