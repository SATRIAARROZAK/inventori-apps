<?php
$base_url = "/Dashboard_Inventori_Bootstrap/"; 

$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar py-4 flex-shrink-0">
    <div class="text-center mb-4">
        <h4 class="fw-bold text-white"><i class="bi bi-box-seam"></i> Inventori</h4>
        <small class="text-muted">Toko Makmur Jaya</small>
    </div>
    
    <div class="nav flex-column">
        <a href="<?= $base_url ?>dashboard.php" class="<?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
            <i class="bi bi-speedometer2 icon"></i> Dashboard
        </a>
       
        <a href="<?= $base_url ?>pages/barang/barang.php" class="<?= ($current_page == 'barang.php') || ($current_page == 'tambah_barang.php') || ($current_page == 'edit_barang.php')  ? 'active' : '' ?>">
            <i class="bi bi-box icon"></i> Barang
        </a>
        
        <a href="<?= $base_url ?>pages/kategori/kategori.php" class="<?= ($current_page == 'kategori.php') || ($current_page == 'tambah_kategori.php') || ($current_page == 'edit_kategori.php')  ? 'active' : '' ?>">
            <i class="bi bi-tags icon"></i> Kategori
        </a>
        
        <a href="<?= $base_url ?>pages/pemasok/pemasok.php" class="<?= ($current_page == 'pemasok.php') || ($current_page == 'tambah_pemasok.php') || ($current_page == 'edit_pemasok.php')  ? 'active' : '' ?>">
            <i class="bi bi-truck icon"></i> Pemasok
        </a>
        
        <a href="<?= $base_url ?>pages/transaksi/transaksi.php" class="<?= ($current_page == 'transaksi.php') || ($current_page == 'tambah_transaksi.php') || ($current_page == 'edit_transaksi.php')  ? 'active' : '' ?>">
            <i class="bi bi-arrow-left-right icon"></i> Transaksi Stok
        </a>
        
        <a href="<?= $base_url ?>laporan.php" class="<?= ($current_page == 'laporan.php') ? 'active' : '' ?>">
            <i class="bi bi-file-earmark-text icon"></i> Laporan
        </a>
        
        <a href="<?= $base_url ?>pengaturan.php" class="<?= ($current_page == 'pengaturan.php') ? 'active' : '' ?>">
            <i class="bi bi-gear icon"></i> Pengaturan
        </a>
    </div>
</div>