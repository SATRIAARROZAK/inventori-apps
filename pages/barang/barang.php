<?php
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
                    <tr>
                        <td><span class="text-primary fw-medium">BRG-001</span></td>
                        <td>Pensil 2B Faber Castell</td>
                        <td>Alat Tulis</td>
                        <td>CV Sumber Jaya</td>
                        <td>Rp 2.500</td>
                        <td>Rp 3.500</td>
                        <td>120</td>
                        <td><span class="badge bg-success rounded-pill px-3">Tersedia</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
                            <button class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td><span class="text-primary fw-medium">BRG-002</span></td>
                        <td>Buku Tulis 38 Lembar</td>
                        <td>Buku</td>
                        <td>PT Makmur Abadi</td>
                        <td>Rp 3.000</td>
                        <td>Rp 4.500</td>
                        <td>5</td>
                        <td><span class="badge bg-danger rounded-pill px-3">Menipis</span></td>
                        <td>
                             <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
                            <button class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>