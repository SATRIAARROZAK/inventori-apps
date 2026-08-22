<?php
include '../../config/Database.php';
include '../../classes/Transaksi.php';
$db = (new Database())->getConnection();
$transaksi = new Transaksi($db);
$stmt = $transaksi->read();
$title = "Transaksi Stok";
$page_title = "Transaksi Stok";
include '../../includes/header.php';
?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between">
        <h6 class="mb-0">Riwayat Transaksi</h6><a href="tambah_transaksi.php" class="btn btn-primary btn-sm"> <i class="bi bi-plus"></i>Input Transaksi (In/Out)</a>
    </div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Satuan</th>
                    <th>Jumlah Harga</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['tanggal'] ?></td>
                        <td><?= $row['nama_barang'] ?> (<?= $row['kode_barang'] ?>)</td>
                        <td><span class="badge <?= $row['jenis'] == 'masuk' ? 'bg-success' : 'bg-danger' ?>"><?= strtoupper($row['jenis']) ?></span></td>
                        <td><?= $row['jumlah'] ?></td>
                        <td><?= $row['keterangan'] ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>