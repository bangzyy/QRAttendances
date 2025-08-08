<?php
require_once '../config/database.php';

class Siswa
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll()
    {
        $stmt = $this->conn->query("SELECT * FROM siswa WHERE status = 'aktif' ORDER BY nama_siswa ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM siswa WHERE id_siswa = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAllByKelompok($kelompok)
    {
        $stmt = $this->conn->prepare("SELECT * FROM siswa WHERE kelompok = ? AND status = 'aktif' ORDER BY nama_siswa ASC");
        $stmt->execute([$kelompok]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

   public function getFiltered($kelompok, $jenis_kelamin, $cari)
{
    $sql = "SELECT * FROM siswa WHERE status = 'aktif'";
    $params = [];

    if (!empty($kelompok)) {
        $sql .= " AND kelompok = ?";
        $params[] = $kelompok;
    }

    if (!empty($jenis_kelamin)) {
        $sql .= " AND jenis_kelamin = ?";
        $params[] = $jenis_kelamin;
    }

    if (!empty($cari)) {
        $sql .= " AND nama_siswa LIKE ?";
        $params[] = "%$cari%";
    }

    $stmt = $this->conn->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

   public function getAllFiltered($kelompok = '', $cari = '', $status = 'aktif')
{
    $sql = "SELECT * FROM siswa WHERE 1=1";
    $params = [];

    if (!empty($status)) {
        $sql .= " AND status = ?";
        $params[] = $status;
    }

    if (!empty($kelompok)) {
        $sql .= " AND kelompok = ?";
        $params[] = $kelompok;
    }

    if (!empty($cari)) {
        $sql .= " AND nama_siswa LIKE ?";
        $params[] = "%" . $cari . "%";
    }

    $sql .= " ORDER BY nama_siswa";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}



    public function insert($data)
    {
        $stmt = $this->conn->prepare("INSERT INTO siswa (
            nisn, nama_siswa, jenis_kelamin, agama, nik, tempat_lahir, tgl_lahir, alamat,
            rt, rw, dusun, kecamatan, kode_pos, jenis_tinggal, alat_transportasi,
            anak_ke, berat_badan, tinggi_badan, jumlah_saudara,
            kelompok, id_guru, no_kk, qr_code, foto, angkatan, status
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

       $stmt->execute([
    $data['nisn'],
    $data['nama_siswa'],
    $data['jenis_kelamin'],
    $data['agama'],
    $data['nik'],
    $data['tempat_lahir'],
    $data['tgl_lahir'],
    $data['alamat'],
    $data['rt'],
    $data['rw'],
    $data['dusun'],
    $data['kecamatan'],
    $data['kode_pos'],
    $data['jenis_tinggal'],
    $data['alat_transportasi'],
    $data['anak_ke'],
    $data['berat_badan'],
    $data['tinggi_badan'],
    $data['jumlah_saudara'],
    $data['kelompok'],
    $data['id_guru'],
    $data['no_kk'],
    $data['qr_code'],
    $data['foto'],
    $data['angkatan'],
    'aktif' // default status
]);

    }

    public function update($id, $data)
    {
        $stmt = $this->conn->prepare("UPDATE siswa SET 
            nisn = ?, nama_siswa = ?, angkatan = ?, jenis_kelamin = ?, agama = ?, nik = ?, tempat_lahir = ?, 
            tgl_lahir = ?, alamat = ?, rt = ?, rw = ?, dusun = ?, kecamatan = ?, kode_pos = ?, 
            jenis_tinggal = ?, alat_transportasi = ?, anak_ke = ?, berat_badan = ?, tinggi_badan = ?, 
            jumlah_saudara = ?, kelompok = ?, id_guru = ?, no_kk = ?, qr_code = ?, foto = ?, angkatan = ?, status = ?
            WHERE id_siswa = ?");

        $stmt->execute([
            $data['nisn'],
            $data['nama_siswa'],
            $data['angkatan'],
            $data['jenis_kelamin'],
            $data['agama'],
            $data['nik'],
            $data['tempat_lahir'],
            $data['tgl_lahir'],
            $data['alamat'],
            $data['rt'],
            $data['rw'],
            $data['dusun'],
            $data['kecamatan'],
            $data['kode_pos'],
            $data['jenis_tinggal'],
            $data['alat_transportasi'],
            $data['anak_ke'],
            $data['berat_badan'],
            $data['tinggi_badan'],
            $data['jumlah_saudara'],
            $data['kelompok'],
            $data['id_guru'],
            $data['no_kk'],
            $data['qr_code'],
            $data['foto'],
            $data['angkatan'],
            $data['status'] = 'aktif', 
            $id
        ]);
    }

  public function delete($id)
{
    // Ambil no_kk dulu
    $stmt = $this->conn->prepare("SELECT no_kk FROM siswa WHERE id_siswa = ?");
    $stmt->execute([$id]);
    $no_kk = $stmt->fetchColumn();

    // Hapus absensi dan tabungan
    $this->conn->prepare("DELETE FROM absensi WHERE id_siswa = ?")->execute([$id]);
    $this->conn->prepare("DELETE FROM tabungan WHERE id_siswa = ?")->execute([$id]);
    $this->conn->prepare("DELETE FROM siswa WHERE id_siswa = ?")->execute([$id]);

    // Cek dan nonaktifkan ortu jika tidak ada siswa aktif
    $this->hapusOrangtuaJikaTidakDipakai($no_kk);
}



    public function getSiswaBelumAbsenByKelompok($kelompok, $sudahIds)
    {
        $query = "SELECT * FROM siswa WHERE kelompok = ?";
        if (!empty($sudahIds)) {
            $in  = str_repeat('?,', count($sudahIds) - 1) . '?';
            $query .= " AND id_siswa NOT IN ($in)";
            $params = array_merge([$kelompok], $sudahIds);
        } else {
            $params = [$kelompok];
        }

        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByNISN($nisn)
    {
        $stmt = $this->conn->prepare("SELECT * FROM siswa WHERE nisn = ?");
        $stmt->execute([$nisn]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function getByNoKK($no_kk)
    {
        $query = $this->conn->prepare("SELECT * FROM siswa WHERE no_kk = ?");
        $query->execute([$no_kk]);
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
   public function searchByKelompok($kelompok, $cari) {
    $stmt = $this->conn->prepare("SELECT * FROM siswa 
        WHERE kelompok = ? AND (nama_siswa LIKE ? OR nisn LIKE ?)
        ORDER BY nama_siswa ASC");
    $like = "%$cari%";
    $stmt->execute([$kelompok, $like, $like]); 
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function updateStatus($id, $status)
{
    $stmt = $this->conn->prepare("UPDATE siswa SET status = ? WHERE id_siswa = ?");
    $stmt->execute([$status, $id]);
     // Ambil no_kk
    $stmt = $this->conn->prepare("SELECT no_kk FROM siswa WHERE id_siswa = ?");
    $stmt->execute([$id]);
    $no_kk = $stmt->fetchColumn();

    // Panggil auto-nonaktif ortu jika perlu
    $this->hapusOrangtuaJikaTidakDipakai($no_kk);
}

public function getAllIncludeAlumni()
{
    $stmt = $this->conn->query("SELECT * FROM siswa ORDER BY nama_siswa ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function hapusOrangtuaJikaTidakDipakai($no_kk)
{
    // Cek apakah masih ada siswa aktif dengan KK itu
    $stmt = $this->conn->prepare("SELECT COUNT(*) FROM siswa WHERE no_kk = ? AND status = 'aktif'");
    $stmt->execute([$no_kk]);
    $jumlah = $stmt->fetchColumn();

    if ($jumlah == 0) {
        // Jika tidak ada siswa aktif, nonaktifkan orangtua
        $stmt = $this->conn->prepare("UPDATE orangtua SET status_ortu = 'nonaktif' WHERE no_kk = ?");
        $stmt->execute([$no_kk]);
    }
}

}
?>
