<?php
require_once '../config/database.php';

class OrangTua
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }
     public function getOrangTua()
{
    $db = new Database();
    $conn = $db->getConnection();
$term = $_GET['q'] ?? ($_GET['term'] ?? '');
    $stmt = $conn->prepare("SELECT * FROM orangtua WHERE status_ortu = 'aktif' AND (nama_ortu LIKE :term OR no_kk LIKE :term) LIMIT 20");

    $like = "%$term%";
    $stmt->bindValue(':term', $like);
    $stmt->execute();

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($data);
}
// Dalam app/Models/OrangTua.php
public function aktifkanOrtu($no_kk)
{
    $stmt = $this->conn->prepare("UPDATE orangtua SET status_ortu = 'aktif' WHERE no_kk = ?");
    return $stmt->execute([$no_kk]);
}

   public function getAll($keyword = null)
{
    $sql = "SELECT * FROM orangtua WHERE status_ortu = 'aktif'";
    $params = [];

    if ($keyword) {
        $sql .= " AND (nama_ortu LIKE ? OR no_kk LIKE ? OR username LIKE ?)";
        $keyword = "%$keyword%";
        $params = [$keyword, $keyword, $keyword];
    }

    $stmt = $this->conn->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM orangtua WHERE id_ortu = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
public function getByNoKK($no_kk)
{
    $query = $this->conn->prepare("SELECT * FROM orangtua WHERE no_kk = ?");
    $query->execute([$no_kk]);
    return $query->fetch(PDO::FETCH_ASSOC); // fetch satu baris aja
}

   public function getAnakByNoKK($no_kk, $onlyAktif = false)
{
    if ($onlyAktif) {
        $stmt = $this->conn->prepare("SELECT * FROM siswa WHERE no_kk = ? AND status = 'aktif'");
    } else {
        $stmt = $this->conn->prepare("SELECT * FROM siswa WHERE no_kk = ?");
    }
    $stmt->execute([$no_kk]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


    public function cekNoKK($no_kk)
{
    $stmt = $this->conn->prepare("SELECT * FROM orangtua WHERE no_kk = ? AND status_ortu = 'aktif'");
    $stmt->execute([$no_kk]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
   public function insert($data)
{
    // Cek apakah no_kk sudah ada dan aktif
    $existing = $this->cekNoKK($data['no_kk']);
    if ($existing && $existing['status_ortu'] == 'aktif') {
        return; // Sudah ada, jangan insert lagi
    } elseif ($existing && $existing['status_ortu'] == 'nonaktif') {
        // Update status ke aktif lagi
        $stmt = $this->conn->prepare("UPDATE orangtua SET status_ortu = 'aktif' WHERE no_kk = ?");
        $stmt->execute([$data['no_kk']]);
        return;
    }
    // Kalau belum ada, insert
    try {
        $stmt = $this->conn->prepare("INSERT INTO orangtua 
            (nama_ortu, no_kk, nik, tahun_lahir, jenjang_pendidikan, pekerjaan, penghasilan, username, password, email, status_ortu) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'aktif')");

        $stmt->execute([
            $data['nama_ortu'],
            $data['no_kk'],
            $data['nik'],
            $data['tahun_lahir'],
            $data['jenjang_pendidikan'],
            $data['pekerjaan'],
            $data['penghasilan'],
            $data['username'],
            $data['password'],
            $data['email']
        ]);
    } catch (PDOException $e) {
        die("Insert gagal: " . $e->getMessage());
    }
}
public function aktifkanOrangtua($no_kk)
{
    $stmt = $this->conn->prepare("UPDATE orangtua SET status_ortu = 'aktif' WHERE no_kk = ?");
    $stmt->execute([$no_kk]);
}

    public function update($id, $data)
    {
        $query = "UPDATE orangtua SET 
            nama_ortu = ?, 
            no_kk = ?, 
            nik = ?, 
            tahun_lahir = ?, 
            jenjang_pendidikan = ?, 
            pekerjaan = ?, 
            penghasilan = ?, 
            username = ?, ";
        $params = [
            $data['nama_ortu'],
            $data['no_kk'],
            $data['nik'],
            $data['tahun_lahir'],
            $data['jenjang_pendidikan'],
            $data['pekerjaan'],
            $data['penghasilan'],
            $data['username']
        ];
        if (!empty($data['password'])) {
            $query .= "password = ?, ";
            $params[] = $data['password']; // Sudah di-hash di controller
        }
        $query .= "email = ? WHERE id_ortu = ?";
        $params[] = $data['email'];
        $params[] = $id;
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
    }
    public function cekAnak($no_kk)
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as jumlah FROM siswa WHERE no_kk = ?");
        $stmt->execute([$no_kk]);
        return $stmt->fetch(PDO::FETCH_ASSOC)['jumlah'];
    }
    public function cekUsername($username)
{
    $stmt = $this->conn->prepare("SELECT * FROM orangtua WHERE username = ?");
    $stmt->execute([$username]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM orangtua WHERE id_ortu = ?");
        $stmt->execute([$id]);
    }
}
?>
