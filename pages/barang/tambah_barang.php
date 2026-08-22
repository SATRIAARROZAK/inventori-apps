<?php
include '../../config/Database.php';
include '../../classes/Barang.php';
$db = (new Database())->getConnection();

if ($_POST) {
    $barang = new Barang($db);
    $barang->kode_barang = $_POST['kode'];
    $barang->nama_barang = $_POST['nama'];
    $barang->kategori_id = $_POST['kategori_id'];
    $barang->pemasok_id = $_POST['pemasok_id'];
    $barang->harga_beli  = $_POST['harga_beli']; // Sesuai DB baru
    $barang->harga_jual  = $_POST['harga_jual']; // Sesuai DB baru
    $barang->stok        = $_POST['stok'];

    if ($barang->create()) header("Location: barang.php");
}

$kategori_stmt = $db->query("SELECT * FROM kategori");
$pemasok_stmt = $db->query("SELECT * FROM pemasok");

$title = "Tambah Barang";
$page_title = "Tambah Barang";
include '../../includes/header.php';
?>
<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <form method="POST">
            <div class="row">
                <div class="col-md-4 mb-3"><label class="form-label">Kode Barang</label><input type="text" name="kode" class="form-control" required></div>
                <div class="col-md-8 mb-3"><label class="form-label">Nama Barang</label><input type="text" name="nama" class="form-control" required></div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Kategori</label><select name="kategori_id" class="form-select" required>
                        <option value="">-- Pilih --</option><?php while ($k = $kategori_stmt->fetch(PDO::FETCH_ASSOC)) echo "<option value='{$k['id']}'>{$k['nama']}</option>"; ?>
                    </select></div>
                <div class="col-md-6 mb-3"><label class="form-label">Pemasok</label><select name="pemasok_id" class="form-select" required>
                        <option value="">-- Pilih --</option><?php while ($p = $pemasok_stmt->fetch(PDO::FETCH_ASSOC)) echo "<option value='{$p['id']}'>{$p['nama']}</option>"; ?>
                    </select></div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3"><label class="form-label">Harga Beli (Rp)</label><input type="number" name="harga_beli" class="form-control" min="0" required></div>
                <div class="col-md-4 mb-3"><label class="form-label">Harga Jual (Rp)</label><input type="number" name="harga_jual" class="form-control" min="0" required></div>
                <div class="col-md-4 mb-3"><label class="form-label">Stok Awal</label><input type="number" name="stok" class="form-control" min="0" required></div>
            </div>
            <hr>
            <button type="submit" class="btn btn-primary px-4">Simpan Data</button>
            <a href="barang.php" class="btn btn-light px-4 border">Kembali</a>
        </form>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>