<?php
class KartuKeluarga
{
    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli("localhost", "root", "", "db_tk");
        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }

    public function getAll()
    {
        $sql = "SELECT * FROM kartu_keluarga";
        $result = $this->conn->query($sql);

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        return $data;
    }

    public function getById($no_kk)
    {
        $stmt = $this->conn->prepare("SELECT * FROM kartu_keluarga WHERE no_kk = ?");
        $stmt->bind_param("s", $no_kk);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function insert($data)
    {
        $stmt = $this->conn->prepare("INSERT INTO kartu_keluarga 
        (no_kk, alamat, rt, rw, dusun, kecamatan, kode_pos, 
        nama_ayah, nik_ayah, tanggal_lahir, usia_ayah, 
        nama_ibu, nik_ibu, tanggal_lahir_ibu, usia_ibu, 
        pekerjaan_ayah, pekerjaan_ibu, jumlah_saudara) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param(
            "ssssssssssisssisss",
            $data['no_kk'],
            $data['alamat'],
            $data['rt'],
            $data['rw'],
            $data['dusun'],
            $data['kecamatan'],
            $data['kode_pos'],
            $data['nama_ayah'],
            $data['nik_ayah'],
            $data['tanggal_lahir'], // string (format DATE)
            $data['usia_ayah'],
            $data['nama_ibu'],
            $data['nik_ibu'],
            $data['tanggal_lahir_ibu'], // string (format DATE)
            $data['usia_ibu'],
            $data['pekerjaan_ayah'],
            $data['pekerjaan_ibu'],
            $data['jumlah_saudara']
        );

        if (!$stmt->execute()) {
            echo "Error insert: " . $stmt->error;
            return false;
        }

        return true;
    }

    public function update($no_kk, $data)
    {
        $stmt = $this->conn->prepare("UPDATE kartu_keluarga SET 
            no_kk = ?, alamat = ?, rt = ?, rw = ?, dusun = ?, kecamatan = ?, kode_pos = ?, 
            nama_ayah = ?, nik_ayah = ?, tanggal_lahir = ?, usia_ayah = ?, 
            nama_ibu = ?, nik_ibu = ?, tanggal_lahir_ibu = ?, usia_ibu = ?, 
            pekerjaan_ayah = ?, pekerjaan_ibu = ?, jumlah_saudara = ? 
            WHERE no_kk = ?");

       $stmt->bind_param(
    "ssssssssssisssissis",  // ← 19 karakter sekarang
    $data['no_kk'],
    $data['alamat'],
    $data['rt'],
    $data['rw'],
    $data['dusun'],
    $data['kecamatan'],
    $data['kode_pos'],
    $data['nama_ayah'],
    $data['nik_ayah'],
    $data['tanggal_lahir'],
    $data['usia_ayah'],
    $data['nama_ibu'],
    $data['nik_ibu'],
    $data['tanggal_lahir_ibu'],
    $data['usia_ibu'],
    $data['pekerjaan_ayah'],
    $data['pekerjaan_ibu'],
    $data['jumlah_saudara'],
    $no_kk // ← ini yang kelupaan dideklarasikan sebagai 's'
);



        if (!$stmt->execute()) {
            echo "Error update: " . $stmt->error;
            return false;
        }

        return true;
    }
    public function delete($no_kk)
    {
        $stmt = $this->conn->prepare("DELETE FROM kartu_keluarga WHERE no_kk = ?");
        $stmt->bind_param("s", $no_kk);
        $stmt->execute();
    }
    public function cekNoKK($no_kk)
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM kartu_keluarga WHERE no_kk = ?");
        $stmt->bind_param("s", $no_kk);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['total'] > 0;
    }
    public function cekUsername($username)
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM kartu_keluarga WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['total'] > 0;
    }
 public function findByNoKK($no_kk)
{
    $db = new Database();
    $conn = $db->getConnection();

    $stmt = $conn->prepare("SELECT * FROM kartu_keluarga WHERE no_kk = ?");
    $stmt->execute([$no_kk]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

public function getAvailableKK($digunakan)
{
    $db = new Database();
    $conn = $db->getConnection();

    if (empty($digunakan)) {
        $sql = "SELECT * FROM kartu_keluarga";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
    } else {
        $placeholders = implode(',', array_fill(0, count($digunakan), '?'));
        $sql = "SELECT * FROM kartu_keluarga WHERE no_kk NOT IN ($placeholders)";
        $stmt = $conn->prepare($sql);
        $stmt->execute($digunakan);
    }

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function getKKBelumDipakai()
{
    $db = new Database();
    $conn = $db->getConnection();

    $query = "
        SELECT * FROM kartu_keluarga 
        WHERE no_kk NOT IN (
            SELECT no_kk FROM orangtua WHERE status_ortu = 'aktif'
        )
        OR no_kk IN (
            SELECT no_kk FROM orangtua WHERE status_ortu = 'nonaktif'
        )
    ";

    $stmt = $conn->prepare($query);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}
