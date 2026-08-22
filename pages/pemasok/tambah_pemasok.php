<?php
include '../../config/Database.php';
include '../../classes/Pemasok.php';
if ($_POST) {
    $db = (new Database())->getConnection();
    $pemasok = new Pemasok($db);
    $pemasok->nama = $_POST['nama'];
    $pemasok->kontak = $_POST['kontak'];
    if ($pemasok->create()) header("Location: pemasok.php");
}
$title = "Tambah Pemasok";
$page_title = "Tambah Pemasok";
include '../../includes/header.php';
?>
<div class="card">
    <div class="card-body">
        <form method="POST">
            <div class="mb-3"><label>Nama</label><input type="text" name="nama" class="form-control" required></div>
            <div class="mb-3"><label>Kontak</label><input type="text" name="kontak" class="form-control"></div>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>