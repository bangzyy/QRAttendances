<?php
require_once '../config/database.php';

class Pengeluaran {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

  public function getAll() {
    $stmt = $this->conn->prepare("
        SELECT p.*, 
               k.nama AS nama_kepala, 
               k2.nama AS nama_penolak
        FROM pengeluaran p
        LEFT JOIN kepala_sekolah k ON p.disetujui_oleh = k.id_kepala
        LEFT JOIN kepala_sekolah k2 ON p.ditolak_oleh = k2.id_kepala
        ORDER BY p.tanggal DESC
    ");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


public function getAllVerifikasi() {
    $stmt = $this->conn->prepare("
        SELECT p.*, 
               k.nama AS nama_kepala, 
               k2.nama AS nama_penolak
        FROM pengeluaran p
        LEFT JOIN kepala_sekolah k ON p.disetujui_oleh = k.id_kepala
        LEFT JOIN kepala_sekolah k2 ON p.ditolak_oleh = k2.id_kepala
        ORDER BY p.tanggal DESC
    ");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}



 public function getTotal() {
    $stmt = $this->conn->prepare("SELECT IFNULL(SUM(jumlah), 0) AS total_pengeluaran FROM pengeluaran WHERE status = 'Disetujui'");
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC)['total_pengeluaran'];
}



 public function insert($data) {
    // 1. Ambil total pemasukan
    $stmt = $this->conn->prepare("SELECT IFNULL(SUM(jumlah),0) AS total_pemasukan FROM pemasukan");
    $stmt->execute();
    $total_pemasukan = $stmt->fetch(PDO::FETCH_ASSOC)['total_pemasukan'];

    // 2. Ambil total pengeluaran yang sudah disetujui
    $stmt = $this->conn->prepare("SELECT IFNULL(SUM(jumlah),0) AS total_pengeluaran FROM pengeluaran WHERE status = 'Disetujui'");
    $stmt->execute();
    $total_pengeluaran = $stmt->fetch(PDO::FETCH_ASSOC)['total_pengeluaran'];

    // 3. Hitung saldo
    $saldo = $total_pemasukan - $total_pengeluaran;

    // 4. Cek apakah jumlah yang diajukan lebih besar dari saldo
    if ($data['jumlah'] > $saldo) {
        echo "<script>alert('Saldo tidak cukup untuk pengeluaran ini!'); window.history.back();</script>";
        exit;
    }

    // 5. Jika cukup, masukkan data
    $query = $this->conn->prepare("
        INSERT INTO pengeluaran (tanggal, jumlah, keperluan, keterangan, status, disetujui_oleh) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $query->execute([
        $data['tanggal'],
        $data['jumlah'],
        $data['keperluan'],
        $data['keterangan'],
        $data['status'],
        $data['disetujui_oleh']
    ]);
}

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM pengeluaran WHERE id_pengeluaran = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data) {
        $stmt = $this->conn->prepare("UPDATE pengeluaran SET tanggal=?, jumlah=?, keperluan=?, keterangan=? WHERE id_pengeluaran=?");
        $stmt->execute([
            $data['tanggal'],
            $data['jumlah'],
            $data['keperluan'],
            $data['keterangan'],
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM pengeluaran WHERE id_pengeluaran = ?");
        $stmt->execute([$id]);
    }

    // ==== Verifikasi oleh Kepala Sekolah ====

    public function getPending() {
    $stmt = $this->conn->prepare("SELECT * FROM pengeluaran WHERE status = 'Pending' ORDER BY tanggal ASC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


   public function setujui($id, $kepala_username) {
    require_once 'KepalaSekolah.php';
    $kepalaModel = new KepalaSekolah();
    $kepala = $kepalaModel->getByUsername($kepala_username);

    if ($kepala) {

        $stmt = $this->conn->prepare("
            UPDATE pengeluaran 
            SET status = 'Disetujui', 
                disetujui_oleh = ? 
            WHERE id_pengeluaran = ?
        ");
        $stmt->execute([$kepala['id_kepala'], $id]);
    } else {
        echo "Kepala tidak ditemukan";
        exit;
    }
}
   public function tolak($id, $kepala_username) {
    require_once 'KepalaSekolah.php';
    $kepalaModel = new KepalaSekolah();
    $kepala = $kepalaModel->getByUsername($kepala_username);

    if ($kepala) {

        $stmt = $this->conn->prepare("
            UPDATE pengeluaran 
            SET status = 'Ditolak', 
                ditolak_oleh = ? 
            WHERE id_pengeluaran = ?
        ");
        $stmt->execute([$kepala['id_kepala'], $id]);
    } else {
        echo "Kepala tidak ditemukan";
        exit;
    }}

}
?>
