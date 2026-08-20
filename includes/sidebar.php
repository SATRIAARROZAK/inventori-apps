<div class="sidebar py-4 flex-shrink-0">
    <div class="text-center mb-4">
        <h4 class="fw-bold text-white"><i class="bi bi-box-seam"></i> Inventori</h4>
        <small class="text-muted">Toko Makmur Jaya</small>
    </div>
    
    <div class="nav flex-column">
        <a href="dashboard.php" class="<?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
            <i class="bi bi-speedometer2 icon"></i> Dashboard
        </a>
        <a href="pages/barang/barang.php" class="<?= ($current_page == 'pages/barang/barang.php' || $current_page == 'pages/barang/tambah_barang.php') ? 'active' : '' ?>">
            <i class="bi bi-box icon"></i> Barang
        </a>
        <a href="pages/kategori/kategori.php" class="<?= ($current_page == 'pages/kategori/kategori.php') ? 'active' : '' ?>">
            <i class="bi bi-tags icon"></i> Kategori
        </a>
        <a href="pages/pemasok/pemasok.php" class="<?= ($current_page == 'pages/pemasok/pemasok.php') ? 'active' : '' ?>">
            <i class="bi bi-truck icon"></i> Pemasok
        </a>
        <a href="pages/transaksi/transaksi.php" class="<?= ($current_page == 'pages/transaksi/transaksi.php') ? 'active' : '' ?>">
            <i class="bi bi-arrow-left-right icon"></i> Transaksi Stok
        </a>
        <a href="pages/laporan.php" class="<?= ($current_page == 'pages/laporan.php') ? 'active' : '' ?>">
            <i class="bi bi-file-earmark-text icon"></i> Laporan
        </a>
        <a href="pengaturan.php" class="<?= ($current_page == 'pengaturan.php') ? 'active' : '' ?>">
            <i class="bi bi-gear icon"></i> Pengaturan
        </a>
    </div>
</div>
