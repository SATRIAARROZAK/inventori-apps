<?php
class Transaksi
{
    private $conn;
    public $kode_barang;
    public $jenis;
    public $jumlah;
    public $keterangan;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function read()
    {
        $query = "SELECT t.*, b.nama_barang FROM transaksi_stok t LEFT JOIN barang b ON t.kode_barang = b.kode_barang ORDER BY t.tanggal DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create()
    {
        try {
            $this->conn->beginTransaction();
            // Insert transaksi
            $query = "INSERT INTO transaksi_stok SET kode_barang=:kb, jenis=:jns, jumlah=:jml, keterangan=:ket";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":kb", $this->kode_barang);
            $stmt->bindParam(":jns", $this->jenis);
            $stmt->bindParam(":jml", $this->jumlah);
            $stmt->bindParam(":ket", $this->keterangan);
            $stmt->execute();

            // Update stok barang
            if ($this->jenis == 'masuk') {
                $qUpdate = "UPDATE barang SET stok = stok + :jml WHERE kode_barang = :kb";
            } else {
                $qUpdate = "UPDATE barang SET stok = stok - :jml WHERE kode_barang = :kb";
            }
            $stmtUp = $this->conn->prepare($qUpdate);
            $stmtUp->bindParam(":jml", $this->jumlah);
            $stmtUp->bindParam(":kb", $this->kode_barang);
            $stmtUp->execute();

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }
}
