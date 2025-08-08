<?php
require_once '../config/database.php';
class Alumni
{
    private $conn;

    public function __construct()
    {
       $db = new Database();
    $this->conn = $db->getConnection();
    }
  public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM alumni WHERE id_alumni = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function insertFromSiswa($data)
    {
        $stmt = $this->conn->prepare("INSERT INTO alumni (
            id_siswa_lama,
            nama_siswa,
            tahun_keluar,
            angkatan,
            keterangan,
            saldo_terakhir,
            melanjutkan_ke
        ) VALUES (?, ?, ?, ?, ?, ?, ?)");

        $stmt->execute([
            $data['id_siswa'],
            $data['nama_siswa'],
            date('Y'), // tahun keluar saat ini
            $data['angkatan'],
            'Otomatis dipindahkan dari tabel siswa',
            $data['saldo'] ?? 0,
            $data['melanjutkan_ke'] ?? 'Belum Diisi'
        ]);
    }

 public function getAll()
{
    $sql = "SELECT a.*, s.nisn, s.jenis_kelamin, s.kelompok, s.status 
            FROM alumni a 
            LEFT JOIN siswa s ON a.id_siswa_lama = s.id_siswa";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}



    public function findById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM alumni WHERE id_alumni = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data)
    {
        $stmt = $this->conn->prepare("UPDATE alumni SET 
            nama_siswa = ?, 
            tahun_keluar = ?, 
            angkatan = ?, 
            keterangan = ?, 
            saldo_terakhir = ?, 
            melanjutkan_ke = ?
            WHERE id_alumni = ?");

        return $stmt->execute([
            $data['nama_siswa'],
            $data['tahun_keluar'],
            $data['angkatan'],
            $data['keterangan'],
            $data['saldo_terakhir'],
            $data['melanjutkan_ke'],
            $id
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM alumni WHERE id_alumni = ?");
        return $stmt->execute([$id]);
    }
 public function countFiltered($keyword)
{
    $sql = "SELECT COUNT(*) FROM alumni a 
            LEFT JOIN siswa s ON a.id_siswa_lama = s.id_siswa 
            WHERE (s.nama_siswa LIKE :keyword 
                   OR s.nisn LIKE :keyword 
                   OR a.nama_siswa LIKE :keyword)";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute(['keyword' => "%$keyword%"]);
    return $stmt->fetchColumn();
}

public function getPaginated($keyword, $sort, $limit, $offset)
{
    $allowedSort = ['angkatan', 'tahun_keluar'];
    $sortBy = in_array($sort, $allowedSort) ? $sort : 'angkatan';

    $sql = "SELECT a.*, 
                   s.nisn, 
                   s.nama_siswa, 
                   s.jenis_kelamin, 
                   s.kelompok,
                   s.status,
                (s.status = 'lulus') AS is_lulus
            FROM alumni a 
            LEFT JOIN siswa s ON a.id_siswa_lama = s.id_siswa 
            WHERE (s.nama_siswa LIKE :keyword 
                   OR s.nisn LIKE :keyword 
                   OR s.status = 'lulus' 
                   OR a.nama_siswa LIKE :keyword)
            ORDER BY $sortBy DESC 
            LIMIT :limit OFFSET :offset";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(':keyword', "%$keyword%", PDO::PARAM_STR);
    $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


}
