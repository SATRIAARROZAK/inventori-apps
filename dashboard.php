<?php 
$title = "Dashboard - Inventori";
$page_title = "Dashboard";
include 'includes/header.php'; 
?>
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm border-start border-primary border-4 h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Barang</div>
                        <div class="h5 mb-0 fw-bold text-gray-800">125</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-box fs-2 text-secondary opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm border-start border-success border-4 h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs fw-bold text-success text-uppercase mb-1">Stok Tersedia</div>
                        <div class="h5 mb-0 fw-bold text-gray-800">3,248</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-check-circle fs-2 text-secondary opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm border-start border-warning border-4 h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs fw-bold text-warning text-uppercase mb-1">Stok Menipis</div>
                        <div class="h5 mb-0 fw-bold text-gray-800">8</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-exclamation-triangle fs-2 text-secondary opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card shadow-sm border-0">
    <div class="card-body text-center py-5">
        <h4 class="text-muted">Selamat datang di Sistem Manajemen Inventori</h4>
        <p class="text-muted">Gunakan menu di sebelah kiri untuk mengelola data barang, kategori, pemasok, dan transaksi.</p>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
