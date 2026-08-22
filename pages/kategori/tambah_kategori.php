<?php
include '../../config/Database.php';
include '../../classes/Kategori.php';
if ($_POST) {
    $db = (new Database())->getConnection();
    $kategori = new Kategori($db);
    $kategori->nama = $_POST['nama'];
    if ($kategori->create()) header("Location: kategori.php?msg=added");
}
$title = "Tambah Kategori";
$page_title = "Tambah Kategori";
include '../../includes/header.php';
?>
<div class="card">
    <div class="card-body">
        <form method="POST">
            <div class="mb-3"><label>Nama Kategori</label><input type="text" name="nama" class="form-control" required></div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="kategori.php" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>