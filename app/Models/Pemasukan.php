<?php
require_once '../config/database.php';

class Pemasukan {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll() {
        $query = $this->conn->prepare("SELECT * FROM pemasukan ORDER BY tanggal DESC");
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getTotal() {
    $stmt = $this->conn->prepare("SELECT IFNULL(SUM(jumlah),0) AS total_pemasukan FROM pemasukan");
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC)['total_pemasukan'];
}


    public function insert($data) {
        $query = $this->conn->prepare("INSERT INTO pemasukan (tanggal, jumlah, sumber, keterangan) VALUES (?, ?, ?, ?)");
        $query->execute([
            $data['tanggal'],
            $data['jumlah'],
            $data['sumber'],
            $data['keterangan']
        ]);
    }
     public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM pemasukan WHERE id_pemasukan = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data) {
        $stmt = $this->conn->prepare("UPDATE pemasukan SET tanggal=?, jumlah=?, sumber=?, keterangan=? WHERE id_pemasukan=?");
        $stmt->execute([
            $data['tanggal'],
            $data['jumlah'],
            $data['sumber'],
            $data['keterangan'],
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM pemasukan WHERE id_pemasukan = ?");
        $stmt->execute([$id]);
    }
}
?>
