<?php
require_once '../config/database.php';
class Absensi
{
    private $conn;
    public function __construct()
    {
        $db = new Database();
        date_default_timezone_set('Asia/Jakarta');
        $this->conn = $db->getConnection();
    }
    public function getByDate($tanggal)
    {
        $stmt = $this->conn->prepare("SELECT * FROM absensi WHERE tanggal = ?");
        $stmt->execute([$tanggal]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getBySiswaAndDate($id_siswa, $tanggal)
    {
        $stmt = $this->conn->prepare("SELECT * FROM absensi WHERE id_siswa = ? AND tanggal = ?");
        $stmt->execute([$id_siswa, $tanggal]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function getByDateAndKelompok($tanggal, $kelompok)
    {
        $query = "SELECT a.*, s.nama_siswa, s.foto, s.nisn FROM absensi a 
              JOIN siswa s ON a.id_siswa = s.id_siswa
              WHERE a.tanggal = ? AND s.kelompok = ?
              ORDER BY a.jam ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$tanggal, $kelompok]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function cekSudahAbsen($id_siswa, $tanggal)
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM absensi WHERE id_siswa = ? AND DATE(tanggal) = ?");
        $stmt->execute([$id_siswa, $tanggal]);
        $count = $stmt->fetchColumn();
        return $count > 0;
    }
    public function insert($data)
    {
        $stmt = $this->conn->prepare("INSERT INTO absensi (id_siswa, tanggal, jam, status, keterlambatan) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['id_siswa'],
            $data['tanggal'],
            $data['jam'],
            $data['status'],
            $data['keterlambatan']
        ]);
    }
    public function getLaporanAbsensiByKelompok($kelompok)
    {
        $query = "SELECT a.*, s.nisn, s.nama_siswa 
              FROM absensi a 
              JOIN siswa s ON a.id_siswa = s.id_siswa
              WHERE s.kelompok = ?
              ORDER BY a.tanggal DESC, a.jam DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$kelompok]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getLaporanAbsensiByFilter($kelompok, $tanggal = '', $jenis_kelamin = '', $cari = '')
    {
        $sql = "SELECT a.*, s.nisn, s.nama_siswa, s.jenis_kelamin 
            FROM absensi a
            JOIN siswa s ON a.id_siswa = s.id_siswa
            WHERE s.kelompok = ?";
        $params = [$kelompok];
        // Filter Tanggal
        if (!empty($tanggal)) {
            $sql .= " AND a.tanggal = ?";
            $params[] = $tanggal;
        } else {
            // default ke hari ini
            $sql .= " AND a.tanggal = CURDATE()";
        }
        // Filter Jenis Kelamin
        if (!empty($jenis_kelamin)) {
            $sql .= " AND s.jenis_kelamin = ?";
            $params[] = $jenis_kelamin;
        }
        // Filter NISN / Nama
        if (!empty($cari)) {
            $sql .= " AND (s.nisn LIKE ? OR s.nama_siswa LIKE ?)";
            $params[] = "%$cari%";
            $params[] = "%$cari%";
        }
        $sql .= " ORDER BY a.tanggal DESC, a.jam DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // Ambil data absensi berdasarkan no_kk & optional tanggal + order
    public function getByNoKKAndTanggal($no_kk, $tanggal = null, $order = 'DESC')
    {
        $query = "SELECT absensi.*, siswa.nama_siswa 
              FROM absensi 
              JOIN siswa ON absensi.id_siswa = siswa.id_siswa 
              WHERE siswa.no_kk = ?";
        $params = [$no_kk];
        if (!empty($tanggal)) {
            $query .= " AND absensi.tanggal = ?";
            $params[] = $tanggal;
        }
        $query .= " ORDER BY absensi.tanggal $order, absensi.jam $order";
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // Ambil absensi berdasarkan no_kk dan range tanggal
    public function getByNoKKAndRangeTanggal($no_kk, $tanggal_awal, $tanggal_akhir, $order = 'DESC')
    {
        $query = "SELECT absensi.*, siswa.nama_siswa 
              FROM absensi 
              JOIN siswa ON absensi.id_siswa = siswa.id_siswa 
              WHERE siswa.no_kk = ? 
              AND absensi.tanggal BETWEEN ? AND ?
              ORDER BY absensi.tanggal $order, absensi.jam $order";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([$no_kk, $tanggal_awal, $tanggal_akhir]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getRekapAbsensi()
    {
        $stmt = $this->conn->query("
          SELECT 
            s.id_siswa,
            s.nisn, 
            s.nama_siswa, 
            s.kelompok,
            COUNT(a.id_absensi) as total_hadir
        FROM siswa s
        LEFT JOIN absensi a ON s.id_siswa = a.id_siswa AND a.status = 'Hadir'
        GROUP BY s.id_siswa
        ORDER BY s.nama_siswa
    ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getRekapAbsensiByKelompok($kelompok)
    {
        $sql = "SELECT s.id_siswa, s.nisn, s.nama_siswa, s.jenis_kelamin,
            SUM(CASE WHEN a.status = 'Hadir' THEN 1 ELSE 0 END) AS hadir,
            SUM(CASE WHEN a.status = 'Sakit' THEN 1 ELSE 0 END) AS sakit,
            SUM(CASE WHEN a.status = 'Izin' THEN 1 ELSE 0 END) AS izin,
            SUM(CASE WHEN a.status = 'Alpa' THEN 1 ELSE 0 END) AS alpa
        FROM siswa s
        LEFT JOIN absensi a ON s.id_siswa = a.id_siswa
        WHERE s.kelompok = ?
        GROUP BY s.id_siswa
        ORDER BY s.nama_siswa ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$kelompok]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getRekapAbsensiByKelompokSearch($kelompok, $cari = '')
    {
        $sql = "SELECT s.id_siswa, s.nisn, s.nama_siswa, s.jenis_kelamin,
            SUM(CASE WHEN a.status = 'Hadir' THEN 1 ELSE 0 END) AS hadir,
            SUM(CASE WHEN a.status = 'Sakit' THEN 1 ELSE 0 END) AS sakit,
            SUM(CASE WHEN a.status = 'Izin' THEN 1 ELSE 0 END) AS izin,
            SUM(CASE WHEN a.status = 'Alpa' THEN 1 ELSE 0 END) AS alpa
        FROM siswa s
        LEFT JOIN absensi a ON s.id_siswa = a.id_siswa
        WHERE s.kelompok = ? AND s.status = 'aktif'";
        $params = [$kelompok];
        if (!empty($cari)) {
            $sql .= " AND (s.nisn LIKE ? OR s.nama_siswa LIKE ?)";
            $params[] = "%$cari%";
            $params[] = "%$cari%";
        }
     $sql .= " GROUP BY s.id_siswa ORDER BY s.nama_siswa  ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getRekapAbsensiFiltered($kelompok = '', $cari = '', $status = '')
    {
        $sql = "SELECT s.id_siswa, s.nisn, s.nama_siswa, s.kelompok, 
                COUNT(a.id_absensi) AS total_hadir
            FROM siswa s
            LEFT JOIN absensi a ON s.id_siswa = a.id_siswa AND a.status = 'Hadir'
            WHERE 1=1";
      $params = [];
        if (!empty($kelompok)) {
            $sql .= " AND s.kelompok = ?";
            $params[] = $kelompok;
        }
        if (!empty($cari)) {
            $sql .= " AND s.nama_siswa LIKE ?";
            $params[] = "%" . $cari . "%";
        }  if (!empty($status)) {
        $sql .= " AND s.status = ?";
        $params[] = $status;
    }
        $sql .= " GROUP BY s.id_siswa ORDER BY s.nama_siswa";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getRekapStatus($id_siswa, $range, $start, $end)
    {
        $sql = "SELECT status, COUNT(*) AS total FROM absensi
            WHERE id_siswa = ?";
        $params = [$id_siswa];
        // filter range
        if ($range != 'all' && $start && $end) {
            $sql .= " AND tanggal BETWEEN ? AND ?";
            $params[] = $start;
            $params[] = $end;
        }
        $sql .= " GROUP BY status";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $hasil = [
            'Hadir' => 0,
            'Sakit' => 0,
            'Izin'  => 0,
            'Alpa'  => 0
        ];
        foreach ($data as $row) {
            $hasil[$row['status']] = $row['total'];
        }
        return $hasil;
    }
    public function getDetailAbsensiFiltered($id_siswa, $sort, $range, $start, $end)
    {
        $sql = "SELECT * FROM absensi 
            WHERE id_siswa = ?";
        $params = [$id_siswa];
        // filter range
        if ($range == 'harian' && $start && $end) {
            $sql .= " AND tanggal BETWEEN ? AND ?";
            $params[] = $start;
            $params[] = $end;
        } elseif ($range == 'mingguan' && $start && $end) {
            $sql .= " AND tanggal BETWEEN ? AND ?";
            $params[] = $start;
            $params[] = $end;
        } elseif ($range == 'bulanan' && $start && $end) {
            $sql .= " AND tanggal BETWEEN ? AND ?";
            $params[] = $start;
            $params[] = $end;
        }
        $sql .= " ORDER BY tanggal $sort";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getTotalKehadiran()
    {
        $stmt = $this->conn->query("
        SELECT COUNT(id_absensi) AS total
        FROM absensi
        WHERE status = 'Hadir'
    ");
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function getBySiswa($id_siswa, $sort = 'asc')
    {
        $stmt = $this->conn->prepare("SELECT * FROM absensi WHERE id_siswa = ? ORDER BY tanggal $sort");
        $stmt->execute([$id_siswa]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getRekapAbsensiSemuaStatus()
    {
        $stmt = $this->conn->query("
        SELECT 
            status, 
            COUNT(*) as total 
        FROM absensi 
        GROUP BY status
    ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getRekapByIdSiswa($id_siswa)
    {
        $stmt = $this->conn->prepare("
        SELECT 
            SUM(status = 'Hadir') AS hadir,
            SUM(status = 'Sakit') AS sakit,
            SUM(status = 'Izin') AS izin,
            SUM(status = 'Alpa') AS alpa
        FROM absensi
        WHERE id_siswa = ?
    ");
        $stmt->execute([$id_siswa]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function getAllAbsensiLengkap($kelompok = '', $cari = '')
{
    $db = new Database();
    $conn = $db->getConnection();

    $sql = "SELECT absensi.*, siswa.nama_siswa, siswa.nisn, siswa.kelompok 
            FROM absensi 
            JOIN siswa ON absensi.id_siswa = siswa.id_siswa 
            WHERE 1";

    $params = [];

    if (!empty($kelompok)) {
        $sql .= " AND siswa.kelompok = ?";
        $params[] = $kelompok;
    }

    if (!empty($cari)) {
        $sql .= " AND siswa.nama_siswa LIKE ?";
        $params[] = '%' . $cari . '%';
    }

    $stmt = $conn->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


}
