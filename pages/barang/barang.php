<?php
include '../../config/database.php';
include '../../classes/barang.php';
$db = (new Database())->getConnection();
$barang = new Barang($db);

// Logika Delete
if (isset($_GET['delete'])) {
    $barang->kode_barang = $_GET['delete'];
    $barang->delete();
    header("Location: barang.php");
}
$stmt = $barang->read();

$title = "Data Barang - Inventori";
$page_title = "Data Barang";
include '../../includes/header.php';
?>
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold text-secondary">Kelola Data Barang</h6>
        <a href="tambah_barang.php" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> Tambah Barang</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle border">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Pemasok</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1; // Inisialisasi variabel penomoran
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
                    ?>
                        <tr>
                            <td><?= $no++ ?></td> <!-- Cetak nomor lalu tambah 1 -->
                            <td><?= $row['kode_barang'] ?></td>
                            <td><?= $row['nama_barang'] ?></td>
                            <td><?= $row['kategori'] ?></td>
                            <td><?= $row['pemasok'] ?></td>
                            <!-- Format Rupiah -->
                            <td>Rp <?= number_format($row['harga_beli'], 0, ',', '.') ?></td>
                            <td>Rp <?= number_format($row['harga_jual'], 0, ',', '.') ?></td>
                            <td><?= $row['stok'] ?></td>
                            <td>
                                <!-- Logika Status Stok -->
                                <?php
                                if ($row['stok'] == 0) {
                                    echo '<span class="badge bg-danger rounded-pill px-3">Kosong</span>';
                                } elseif ($row['stok'] <= 10) {
                                    echo '<span class="badge bg-warning text-dark rounded-pill px-3">Menipis</span>';
                                } elseif ($row['stok'] > 10 && $row['stok'] <= 50) {
                                    echo '<span class="badge bg-info text-dark rounded-pill px-3">Cukup</span>'; // Jembatan nilai 11-50
                                } else {
                                    // Stok > 50
                                    echo '<span class="badge bg-success rounded-pill px-3">Tersedia</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <!-- Tombol Aksi yang sudah berfungsi -->
                                <a href="detail_barang.php?id=<?= $row['kode_barang'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                                <a href="edit_barang.php?id=<?= $row['kode_barang'] ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                <a href="barang.php?delete=<?= $row['kode_barang'] ?>" onclick="return confirm('Anda yakin ingin menghapus data ini?')" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>