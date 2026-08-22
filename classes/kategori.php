<?php
class Kategori {
    private $conn;
    private $table_name = "kategori";
    public $id; public $nama;

    public function __construct($db) { $this->conn = $db; }

    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET nama=:nama";
        $stmt = $this->conn->prepare($query);
        $this->nama = htmlspecialchars(strip_tags($this->nama));
        $stmt->bindParam(":nama", $this->nama);
        return $stmt->execute();
    }
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        return $stmt->execute();
    }
}
?>