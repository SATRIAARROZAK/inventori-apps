<?php
$title = "Data Transaksi - Inventori";
$page_title = "Transaksi Stok";
include '../../includes/header.php';
?>
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold text-secondary">Kelola Data Transaksi</h6>
        <div class="d-flex gap-2">
            <a href="tambah_transaksi.php" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> Stok Masuk</a>
            <a href="tambah_transaksi.php" class="btn btn-danger btn-sm"><i class="bi bi-dash"></i> Stok Keluar</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle border">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Jenis Transaksi</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Satuan</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td><span class="badge bg-success rounded-pill px-3">Masuk</span></td>
                        <td>BRG-001</td>
                        <td>Pensil 2B Faber Castell</td>
                        <td>120</td>
                        <td>Box</td>
                        <td>Barang masuk dari pemasok</td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td><span class="badge bg-danger rounded-pill px-3">Keluar</span></td>
                        <td>BRG-002</td>
                        <td>Buku Tulis 38 Lembar</td>
                        <td>5</td>
                        <td>Box</td>
                        <td>Barang keluar untuk keperluan internal</td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>