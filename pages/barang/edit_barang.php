<?php
include '../../config/Database.php';
include '../../classes/Barang.php';
$db = (new Database())->getConnection();
$barang = new Barang($db);

// Ambil data berdasarkan ID dari URL
$barang->kode_barang = isset($_GET['id']) ? $_GET['id'] : die('ERROR: Kode Barang tidak ditemukan.');
$barang->readOne();

// Proses Update Data
if ($_POST) {
    $barang->nama_barang = $_POST['nama'];
    $barang->kategori_id = $_POST['kategori_id'];
    $barang->pemasok_id  = $_POST['pemasok_id'];
    $barang->harga_beli  = $_POST['harga_beli'];
    $barang->harga_jual  = $_POST['harga_jual'];
    $barang->stok        = $_POST['stok'];
    
    if ($barang->update()) header("Location: barang.php");
}

$kategori_stmt = $db->query("SELECT * FROM kategori");
$pemasok_stmt = $db->query("SELECT * FROM pemasok");

$title = "Edit Barang";
$page_title = "Edit Barang";
include '../../includes/header.php';
?>
<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <form method="POST">
            <div class="row">
                <div class="col-md-4 mb-3"><label class="form-label">Kode Barang</label><input type="text" value="<?= $barang->kode_barang ?>" class="form-control" disabled></div>
                <div class="col-md-8 mb-3"><label class="form-label">Nama Barang</label><input type="text" name="nama" value="<?= $barang->nama_barang ?>" class="form-control" required></div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-select" required>
                        <?php while ($k = $kategori_stmt->fetch(PDO::FETCH_ASSOC)): ?>
                            <option value="<?= $k['id'] ?>" <?= $k['id'] == $barang->kategori_id ? 'selected' : '' ?>><?= $k['nama'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Pemasok</label>
                    <select name="pemasok_id" class="form-select" required>
                        <?php while ($p = $pemasok_stmt->fetch(PDO::FETCH_ASSOC)): ?>
                            <option value="<?= $p['id'] ?>" <?= $p['id'] == $barang->pemasok_id ? 'selected' : '' ?>><?= $p['nama'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3"><label class="form-label">Harga Beli (Rp)</label><input type="number" name="harga_beli" value="<?= $barang->harga_beli ?>" class="form-control" min="0" required></div>
                <div class="col-md-4 mb-3"><label class="form-label">Harga Jual (Rp)</label><input type="number" name="harga_jual" value="<?= $barang->harga_jual ?>" class="form-control" min="0" required></div>
                <div class="col-md-4 mb-3"><label class="form-label">Stok Awal</label><input type="number" name="stok" value="<?= $barang->stok ?>" class="form-control" min="0" required></div>
            </div>
            <hr>
            <button type="submit" class="btn btn-warning px-4 text-white">Update Data</button>
            <a href="barang.php" class="btn btn-light px-4 border">Kembali</a>
        </form>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>