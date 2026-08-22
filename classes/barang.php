<?php
class Barang
{
    private $conn;
    public $kode_barang;
    public $nama_barang;
    public $kategori_id;
    public $pemasok_id;
    public $stok;
    public $harga_beli;
    public $harga_jual;

    // Properti baru untuk Detail
    public $kategori_nama;
    public $pemasok_nama;
    public $created_at;
    public $updated_at;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Fungsi Tampil Data
    public function read()
    {
        $query = "SELECT b.*, k.nama as kategori, p.nama as pemasok FROM barang b LEFT JOIN kategori k ON b.kategori_id = k.id LEFT JOIN pemasok p ON b.pemasok_id = p.id ORDER BY b.kode_barang ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Fungsi Ambil 1 Data (Untuk View & Edit)
    public function readOne()
    {
        $query = "SELECT b.*, k.nama as kategori, p.nama as pemasok FROM barang b LEFT JOIN kategori k ON b.kategori_id = k.id LEFT JOIN pemasok p ON b.pemasok_id = p.id WHERE b.kode_barang = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->kode_barang);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->nama_barang = $row['nama_barang'];
            $this->kategori_id = $row['kategori_id'];
            $this->pemasok_id = $row['pemasok_id'];
            $this->stok = $row['stok'];
            $this->harga_beli = $row['harga_beli'];
            $this->harga_jual = $row['harga_jual'];

            // Tangkap data JOIN dan Waktu
            $this->kategori_nama = $row['kategori'];
            $this->pemasok_nama = $row['pemasok'];
            $this->created_at = isset($row['created_at']) ? $row['created_at'] : null;
            $this->updated_at = isset($row['updated_at']) ? $row['updated_at'] : null;
        }
    }

    // Fungsi Tambah Data
    public function create()
    {
        $query = "INSERT INTO barang SET kode_barang=:kb, nama_barang=:nb, kategori_id=:ki, pemasok_id=:pi, stok=:s, harga_beli=:hb, harga_jual=:hj";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":kb", $this->kode_barang);
        $stmt->bindParam(":nb", $this->nama_barang);
        $stmt->bindParam(":ki", $this->kategori_id);
        $stmt->bindParam(":pi", $this->pemasok_id);
        $stmt->bindParam(":s", $this->stok);
        $stmt->bindParam(":hb", $this->harga_beli);
        $stmt->bindParam(":hj", $this->harga_jual);
        return $stmt->execute();
    }

    // Fungsi Ubah Data
    public function update()
    {
        $query = "UPDATE barang SET nama_barang=:nb, kategori_id=:ki, pemasok_id=:pi, stok=:s, harga_beli=:hb, harga_jual=:hj WHERE kode_barang=:kb";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":kb", $this->kode_barang);
        $stmt->bindParam(":nb", $this->nama_barang);
        $stmt->bindParam(":ki", $this->kategori_id);
        $stmt->bindParam(":pi", $this->pemasok_id);
        $stmt->bindParam(":s", $this->stok);
        $stmt->bindParam(":hb", $this->harga_beli);
        $stmt->bindParam(":hj", $this->harga_jual);
        return $stmt->execute();
    }

    // Fungsi Hapus Data
    public function delete()
    {
        $query = "DELETE FROM barang WHERE kode_barang = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->kode_barang);
        return $stmt->execute();
    }
}
