<?php
$title = "Pemasok Barang - Inventori";
$page_title = "Pemasok Barang";
include '../../includes/header.php';
?>
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold text-secondary">Kelola Data Pemasok</h6>
        <a href="tambah_pemasok.php" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> Tambah Pemasok</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle border">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Pemasok</th>
                        <th>Alamat</th>
                        <th>Contact</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>PT Makmur Abadi</td>
                        <td>Jl. Raya Bogor No. 123</td>
                        <td>021-12345678</td>
                        <td>
                            <button class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>CV Sumber Jaya</td>
                        <td>Jl. Sudirman No. 456</td>
                        <td>021-87654321</td>
                        <td>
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