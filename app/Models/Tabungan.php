<?php
require_once '../config/database.php';

class Tabungan {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Ambil transaksi terakhir masing-masing siswa
   // Ambil transaksi terakhir masing-masing siswa, bisa pakai keyword cari
public function getTransaksiTerakhir($keyword = null) {
    if ($keyword) {
        $query = $this->conn->prepare("
            SELECT t1.*, s.nama_siswa 
            FROM tabungan t1 
            JOIN siswa s ON t1.id_siswa = s.id_siswa
            WHERE t1.id_tabungan IN (
                SELECT MAX(t2.id_tabungan) 
                FROM tabungan t2 
                GROUP BY t2.id_siswa
            )
            AND s.nama_siswa LIKE ?
            ORDER BY s.nama_siswa ASC
        ");
        $query->execute(["%$keyword%"]);
    } else {
        $query = $this->conn->prepare("
            SELECT t1.*, s.nama_siswa 
            FROM tabungan t1 
            JOIN siswa s ON t1.id_siswa = s.id_siswa
            WHERE t1.id_tabungan IN (
                SELECT MAX(t2.id_tabungan) 
                FROM tabungan t2 
                GROUP BY t2.id_siswa
            )
            ORDER BY s.nama_siswa ASC
        ");
        $query->execute();
    }
    return $query->fetchAll(PDO::FETCH_ASSOC);
}


    public function insert($data) {
        $query = $this->conn->prepare("INSERT INTO tabungan (id_siswa, tanggal, jenis_transaksi, jumlah, saldo, keterangan) VALUES (?, ?, ?, ?, ?, ?)");
        $query->execute([
            $data['id_siswa'], $data['tanggal'], $data['jenis_transaksi'],
            $data['jumlah'], $data['saldo'], $data['keterangan']
        ]);
    }

    public function getById($id) {
        $query = $this->conn->prepare("SELECT * FROM tabungan WHERE id_tabungan = ?");
        $query->execute([$id]);
        return $query->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data) {
        $query = $this->conn->prepare("UPDATE tabungan SET id_siswa=?, tanggal=?, jenis_transaksi=?, jumlah=?, saldo=?, keterangan=? WHERE id_tabungan=?");
        $query->execute([
            $data['id_siswa'], $data['tanggal'], $data['jenis_transaksi'],
            $data['jumlah'], $data['saldo'], $data['keterangan'], $id
        ]);
    }

    public function delete($id) {
        $query = $this->conn->prepare("DELETE FROM tabungan WHERE id_tabungan = ?");
        $query->execute([$id]);
    }

    // Rekap saldo akhir tiap siswa
    public function getRekapSaldo() {
        $query = $this->conn->prepare("
             SELECT s.id_siswa, s.nisn, s.nama_siswa, s.kelompok,
               IFNULL((SELECT saldo FROM tabungan 
                       WHERE id_siswa = s.id_siswa 
                       ORDER BY id_tabungan DESC LIMIT 1), 0) as saldo_akhir
        FROM siswa s
        ORDER BY s.nama_siswa
    ");
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

   public function getTotalSaldo() {
    $query = $this->conn->prepare("
        SELECT SUM(t.saldo) as total
        FROM tabungan t
        INNER JOIN (
            SELECT t2.id_siswa, MAX(t2.id_tabungan) as max_id
            FROM tabungan t2
            GROUP BY t2.id_siswa
        ) last_tab ON t.id_tabungan = last_tab.max_id
        JOIN siswa s ON t.id_siswa = s.id_siswa
        WHERE s.status = 'aktif'
    ");
    $query->execute();
    return $query->fetch(PDO::FETCH_ASSOC);
}

public function getPersentaseMenabungPerAngkatan() {
    $stmt = $this->conn->query("
        SELECT s.angkatan,
               COUNT(DISTINCT t.id_siswa) AS jumlah_menabung,
               (SELECT COUNT(*) FROM siswa s2 WHERE s2.angkatan = s.angkatan AND s2.status = 'aktif') AS total_siswa,
               ROUND((COUNT(DISTINCT t.id_siswa) * 100.0) / 
                     (SELECT COUNT(*) FROM siswa s2 WHERE s2.angkatan = s.angkatan AND s2.status = 'aktif'), 2) AS persentase
        FROM siswa s
        LEFT JOIN tabungan t ON t.id_siswa = s.id_siswa
        WHERE s.status = 'aktif'
        GROUP BY s.angkatan
        ORDER BY s.angkatan
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


public function getSaldoTerakhir($id_siswa) {
    $query = $this->conn->prepare("
        SELECT saldo FROM tabungan 
        WHERE id_siswa = ? 
        ORDER BY id_tabungan DESC 
        LIMIT 1
    ");
    $query->execute([$id_siswa]);
    return $query->fetch(PDO::FETCH_ASSOC);
}
    public function getSaldoSebelumId($id_siswa, $id_tabungan) {
        $stmt = $this->conn->prepare("SELECT saldo FROM tabungan WHERE id_siswa = ? AND id_tabungan < ? ORDER BY id_tabungan DESC LIMIT 1");
        $stmt->execute([$id_siswa, $id_tabungan]);
        return $stmt->fetch(PDO::FETCH_ASSOC)['saldo'] ?? 0;
    }

    public function recalculateSaldoSetelah($id_mulai, $id_siswa) {
        $stmt = $this->conn->prepare("SELECT * FROM tabungan WHERE id_siswa = ? AND id_tabungan > ? ORDER BY id_tabungan ASC");
        $stmt->execute([$id_siswa, $id_mulai]);
        $transaksi = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $saldo = $this->getSaldoTerakhirSampai($id_mulai, $id_siswa);

        foreach ($transaksi as $row) {
            $saldo = ($row['jenis_transaksi'] == 'Setor') ? ($saldo + $row['jumlah']) : ($saldo - $row['jumlah']);

            $update = $this->conn->prepare("UPDATE tabungan SET saldo = ? WHERE id_tabungan = ?");
            $update->execute([$saldo, $row['id_tabungan']]);
        }
    }

    public function getSaldoTerakhirSampai($id_sampai, $id_siswa) {
        $stmt = $this->conn->prepare("SELECT saldo FROM tabungan WHERE id_siswa = ? AND id_tabungan = ? LIMIT 1");
        $stmt->execute([$id_siswa, $id_sampai]);
        return $stmt->fetch(PDO::FETCH_ASSOC)['saldo'] ?? 0;
    }

    // Ambil semua transaksi siswa tertentu
    public function getBySiswa($id_siswa) {
        $stmt = $this->conn->prepare("SELECT * FROM tabungan WHERE id_siswa = ? ORDER BY tanggal ASC, id_tabungan ASC");
        $stmt->execute([$id_siswa]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
     public function getByNoKK($no_kk, $order = 'DESC', $tanggal = null) {
        $query = "SELECT t.*, s.nama_siswa 
                  FROM tabungan t
                  JOIN siswa s ON t.id_siswa = s.id_siswa
                  WHERE s.no_kk = ?";

        $params = [$no_kk];

        if ($tanggal) {
            $query .= " AND t.tanggal = ?";
            $params[] = $tanggal;
        }

        $query .= " ORDER BY t.tanggal $order, t.id_tabungan $order";

        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getRekapByIdSiswa($id_siswa)
{
    $querySetor = $this->conn->prepare("SELECT SUM(jumlah) as total_setor FROM tabungan WHERE id_siswa = ? AND jenis_transaksi = 'Setor'");
    $querySetor->execute([$id_siswa]);
    $setor = $querySetor->fetch(PDO::FETCH_ASSOC)['total_setor'] ?? 0;

    $queryTarik = $this->conn->prepare("SELECT SUM(jumlah) as total_tarik FROM tabungan WHERE id_siswa = ? AND jenis_transaksi = 'Tarik'");
    $queryTarik->execute([$id_siswa]);
    $tarik = $queryTarik->fetch(PDO::FETCH_ASSOC)['total_tarik'] ?? 0;

    return [
        'setor' => (int)$setor,
        'tarik' => (int)$tarik
    ];
}

}
?>
