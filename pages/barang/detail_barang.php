<?php
include '../../config/Database.php';
include '../../classes/Barang.php';
$db = (new Database())->getConnection();
$barang = new Barang($db);

$barang->kode_barang = isset($_GET['id']) ? $_GET['id'] : die('ERROR: Kode Barang tidak ditemukan.');
$barang->readOne();

// Logika penentuan status barang berdasarkan stok
$status_badge = '';
if ($barang->stok == 0) {
    $status_badge = '<span class="badge bg-danger rounded-pill px-3">Kosong</span>';
} elseif ($barang->stok <= 10) {
    $status_badge = '<span class="badge bg-warning text-dark rounded-pill px-3">Menipis</span>';
} elseif ($barang->stok > 10 && $barang->stok <= 50) {
    $status_badge = '<span class="badge bg-info text-dark rounded-pill px-3">Cukup</span>';
} else {
    $status_badge = '<span class="badge bg-success rounded-pill px-3">Tersedia</span>';
}

$title = "Detail Barang";
$page_title = "Detail Barang";
include '../../includes/header.php';
?>
<div class="card shadow-sm border-0 col-md-8">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 text-primary fw-bold"><i class="bi bi-box"></i> Informasi Detail Barang</h5>
    </div>
    <div class="card-body p-4">
        <table class="table table-borderless">
            <tr>
                <th width="35%" class="text-muted">Kode Barang</th>
                <td>: <span class="fw-bold"><?= $barang->kode_barang ?></span></td>
            </tr>
            <tr>
                <th class="text-muted">Nama Barang</th>
                <td>: <?= $barang->nama_barang ?></td>
            </tr>
            <tr>
                <th class="text-muted">Kategori</th>
                <!-- Menggunakan nama kategori, bukan ID -->
                <td>: <span class="badge bg-secondary"><?= $barang->kategori_nama ? $barang->kategori_nama : 'Tidak Ada' ?></span></td>
            </tr>
            <tr>
                <th class="text-muted">Pemasok</th>
                <!-- Menggunakan nama pemasok, bukan ID -->
                <td>: <?= $barang->pemasok_nama ? $barang->pemasok_nama : 'Tidak Ada' ?></td>
            </tr>
            <tr>
                <th class="text-muted">Harga Beli</th>
                <td>: Rp <?= number_format($barang->harga_beli, 0, ',', '.') ?></td>
            </tr>
            <tr>
                <th class="text-muted">Harga Jual</th>
                <td>: Rp <?= number_format($barang->harga_jual, 0, ',', '.') ?></td>
            </tr>
            <tr>
                <th class="text-muted">Stok Saat Ini</th>
                <td>: <span class="fs-5 fw-bold"><?= $barang->stok ?></span> unit</td>
            </tr>
            <tr>
                <th class="text-muted">Status Barang</th>
                <td>: <?= $status_badge ?></td>
            </tr>

            <tr>
                <td colspan="2">
                    <hr>
                </td>
            </tr>

            <!-- Informasi Pembuatan dan Update Data -->
            <tr>
                <th class="text-muted">Data Dibuat Pada</th>
                <td>: <?= $barang->created_at ? date('d F Y, H:i', strtotime($barang->created_at)) . ' WIB' : 'Tidak direkam' ?></td>
            </tr>
            <tr>
                <th class="text-muted">Terakhir Diperbarui</th>
                <td>: <?= $barang->updated_at ? date('d F Y, H:i', strtotime($barang->updated_at)) . ' WIB' : 'Belum pernah diperbarui' ?></td>
            </tr>
        </table>
        <hr>
        <div class="mt-3">
            <a href="edit_barang.php?id=<?= $barang->kode_barang ?>" class="btn btn-warning px-4 text-white"><i class="bi bi-pencil"></i> Edit Barang</a>
            <a href="barang.php" class="btn btn-light border px-4 ms-2">Kembali</a>
        </div>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>