<?php
include '../../config/Database.php';
include '../../classes/Transaksi.php';
$db = (new Database())->getConnection();
if ($_POST) {
    $transaksi = new Transaksi($db);
    $transaksi->kode_barang = $_POST['kode_barang'];
    $transaksi->jenis = $_POST['jenis'];
    $transaksi->jumlah = $_POST['jumlah'];
    $transaksi->keterangan = $_POST['keterangan'];
    if ($transaksi->create()) header("Location: transaksi.php");
    else $error = "Gagal memproses transaksi!";
}
$barang_stmt = $db->query("SELECT kode_barang, nama_barang, stok FROM barang");
$title = "Input Transaksi";
$page_title = "Input Transaksi Stok";
include '../../includes/header.php';
?>
<div class="card">
    <div class="card-body">
        <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="POST">
            <div class="mb-3"><label>Barang</label>
                <select name="kode_barang" class="form-control" required>
                    <?php while ($b = $barang_stmt->fetch(PDO::FETCH_ASSOC)) echo "<option value='{$b['kode_barang']}'>{$b['nama_barang']} (Stok: {$b['stok']})</option>"; ?>
                </select>
            </div>
            <div class="mb-3"><label>Jenis Transaksi</label>
                <select name="jenis" class="form-control" required>
                    <option value="masuk">Barang Masuk</option>
                    <option value="keluar">Barang Keluar</option>
                </select>
            </div>
            <div class="mb-3"><label>Jumlah</label><input type="number" name="jumlah" class="form-control" min="1" required></div>
            <div class="mb-3"><label>Keterangan</label><textarea name="keterangan" class="form-control"></textarea></div>
            <button type="submit" class="btn btn-primary">Proses Transaksi</button>
        </form>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>