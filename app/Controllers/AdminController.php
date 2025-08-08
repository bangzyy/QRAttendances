<?php
require_once '../app/Models/Guru.php';
require_once '../app/Models/Siswa.php';
require_once '../app/Models/Absensi.php';
require_once '../app/Models/Tabungan.php';
require_once '../config/database.php';

class AdminController
{
    // ========== DASHBOARD & PROFILE ==========
  public function dashboard()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $this->cekAdmin();

    $db = new Database();
    $conn = $db->getConnection();

    // Data absensi
    $absensi = new Absensi();
    $rekapAbsensiStatus = $absensi->getRekapAbsensiSemuaStatus();

    // Jumlah Guru
    $stmt = $conn->query("SELECT COUNT(*) as total FROM guru");
    $jumlah_guru = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Jumlah Siswa Aktif
    $stmt = $conn->query("SELECT COUNT(*) as total FROM siswa WHERE status = 'aktif'");
    $jumlah_siswa = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Jumlah Alumni
    $stmt = $conn->query("SELECT COUNT(*) as total FROM siswa WHERE status = 'lulus'");
    $jumlah_alumni = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Jumlah Orang Tua
    $stmt = $conn->query("SELECT COUNT(*) as total FROM orangtua");
    $jumlah_ortu = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Jumlah Bendahara
    $stmt = $conn->query("SELECT COUNT(*) as total FROM bendahara");
    $jumlah_bendahara = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Jumlah Admin
    $stmt = $conn->query("SELECT COUNT(*) as total FROM admin");
    $jumlah_admin = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Jumlah siswa per kelompok
    $stmt = $conn->query("SELECT kelompok, COUNT(*) as total FROM siswa WHERE status = 'aktif' GROUP BY kelompok");
    $data_kelompok = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Total saldo tabungan siswa aktif
    $stmt = $conn->prepare("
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
    $stmt->execute();
    $total_tabungan = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

    // Total absensi hadir
    $stmt = $conn->query("SELECT COUNT(*) as total FROM absensi WHERE status = 'Hadir'");
    $total_hadir = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Ketertarikan menabung per angkatan
    require_once '../app/Models/Tabungan.php';
    $tabungan = new Tabungan();
    $persentase_menabung = $tabungan->getPersentaseMenabungPerAngkatan();
    // Total tabungan per angkatan
$stmt = $conn->query("
    SELECT s.angkatan, SUM(t.saldo) as total_saldo
    FROM tabungan t
    INNER JOIN (
        SELECT id_siswa, MAX(id_tabungan) AS max_id
        FROM tabungan
        GROUP BY id_siswa
    ) latest ON latest.max_id = t.id_tabungan
    INNER JOIN siswa s ON s.id_siswa = t.id_siswa
    WHERE s.status = 'aktif'
    GROUP BY s.angkatan
    ORDER BY s.angkatan
");
$tabungan_per_angkatan = $stmt->fetchAll(PDO::FETCH_ASSOC);


    // Kirim ke view
    require_once '../app/Views/admin/dashboard.php';
}


    public function profile()
    {
        $this->cekAdmin();

        $db = new Database();
        $conn = $db->getConnection();

        $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
        $stmt->execute([$_SESSION['username']]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        require_once '../app/Views/admin/profile.php';
    }

    public function updateProfile()
    {
        session_start();
        $this->cekAdmin();

        $db = new Database();
        $conn = $db->getConnection();

        // Upload avatar
        $avatar = $_FILES['avatar']['name'];
        if ($avatar) {
            $target = "../public/uploads/" . basename($avatar);
            move_uploaded_file($_FILES['avatar']['tmp_name'], $target);
        } else {
            // Ambil avatar lama
            $stmt = $conn->prepare("SELECT avatar FROM admin WHERE username = ?");
            $stmt->execute([$_SESSION['username']]);
            $avatar = $stmt->fetch(PDO::FETCH_ASSOC)['avatar'];
        }

        // Jika password tidak kosong, update dengan hash baru
        if (!empty($_POST['password'])) {
            $passwordHash = password_hash($_POST['password'], PASSWORD_DEFAULT);

            $stmt = $conn->prepare("UPDATE admin SET 
            nama=?, username=?, email=?, golongan=?, nip=?, password=?, avatar=? 
            WHERE username=?");
            $stmt->execute([
                $_POST['nama'],
                $_POST['username'],
                $_POST['email'],
                $_POST['golongan'],
                $_POST['nip'],
                $passwordHash,
                $avatar,
                $_SESSION['username']
            ]);
        } else {
            // Jika password kosong, jangan ubah field password
            $stmt = $conn->prepare("UPDATE admin SET 
            nama=?, username=?, email=?, golongan=?, nip=?, avatar=? 
            WHERE username=?");
            $stmt->execute([
                $_POST['nama'],
                $_POST['username'],
                $_POST['email'],
                $_POST['golongan'],
                $_POST['nip'],
                $avatar,
                $_SESSION['username']
            ]);
        }

        // Update session username jika berubah
        $_SESSION['username'] = $_POST['username'];

        header("Location: index.php?url=admin/profile");
    }


    // ========== KELOLA GURU ==========
    public function kelolaGuru()
    {
        $guru = new Guru();
        $data = $guru->getAll();
        require_once '../app/Views/admin/guru/index.php';
    }

    public function detailGuru()
    {
        $id = $_GET['id'];
        $guru = new Guru();
        $data = $guru->getById($id);
        require_once '../app/Views/admin/detail_guru.php';
    }

    public function tambahGuruForm()
    {
        require_once '../app/Views/admin/guru/create.php';
    }

    public function simpanGuru()
    {
        $guru = new Guru();
        $avatar = $_FILES['avatar']['name'];
        if ($avatar) {
            $target = "../public/uploads/" . basename($avatar);
            move_uploaded_file($_FILES['avatar']['tmp_name'], $target);
        } else {
            $avatar = null;
        }

        $data = [
            'nip'           => $_POST['nip'],
            'nama_guru'     => $_POST['nama_guru'],
            'kelompok'      => $_POST['kelompok'],
            'username'      => $_POST['username'],
            'password'      => $_POST['password'],
            'email'         => $_POST['email'],
            'avatar'        => $avatar,
            'no_hp'         => $$_POST['no_hp'],
            'alamat'        => $_POST['alamat'],
            'rt'            => $_POST['rt'],
            'rw'            => $_POST['rw'],
            'kecamatan'     => $_POST['kecamatan'],
            'kode_pos'      => $_POST['kode_pos'],
            'jenis_kelamin' => $_POST['jenis_kelamin']
        ];

        $guru->insert($data);
        header("Location: index.php?url=admin/kelola-guru");
    }

    public function editGuru()
    {
        $id = $_GET['id'];
        $guru = new Guru();
        $data = $guru->getById($id);

        if (!$data) {
            echo "Data guru tidak ditemukan!";
            exit;
        }

        require_once '../app/Views/admin/guru/edit.php';
    }

    public function updateGuru()
    {
        $id = $_POST['id_guru'];
        $guru = new Guru();

        $avatar = $_FILES['avatar']['name'];
        if ($avatar) {
            $target = "../public/uploads/" . basename($avatar);
            move_uploaded_file($_FILES['avatar']['tmp_name'], $target);
        } else {
            $dataLama = $guru->getById($id);
            $avatar = $dataLama['avatar'];
        }

        $data = [
            'nip'           => $_POST['nip'],
            'nama_guru'     => $_POST['nama_guru'],
            'kelompok'      => $_POST['kelompok'],
            'username'      => $_POST['username'],
            'password'      => $_POST['password'],
            'email'         => $_POST['email'],
            'avatar'        => $avatar,
            'no_hp'        => $_POST['no_hp'],
            'alamat'        => $_POST['alamat'],
            'rt'            => $_POST['rt'],
            'rw'            => $_POST['rw'],
            'kecamatan'     => $_POST['kecamatan'],
            'kode_pos'      => $_POST['kode_pos'],
            'jenis_kelamin' => $_POST['jenis_kelamin']
        ];

        $guru->update($id, $data);
        header("Location: index.php?url=admin/kelola-guru");
    }

    public function hapusGuru()
    {
        $id = $_GET['id'];
        $guru = new Guru();
        $guru->delete($id);
        header("Location: index.php?url=admin/kelola-guru");
    }

    // ========== KELOLA ORANG TUA ==========
    public function kelolaOrangTua()
    {
        require_once '../app/Views/admin/kelola_orangtua.php';
    }

    // ========== UTILITIES ==========
    private function cekAdmin()
    {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header("Location: ../public/login.php");
            exit;
        }
    }
    public function laporanTabungan()
    {
        $siswa = new Siswa();

        $kelompok = $_GET['kelompok'] ?? '';
        $status = $_GET['status'] ?? 'aktif';
        $cari = $_GET['cari'] ?? '';

        $dataSiswa = $siswa->getAllFiltered($kelompok, $cari, $status); // method baru di model
        $tabungan = new Tabungan();

        // ambil saldo per siswa berdasarkan data yang sudah difilter
        $rekapSaldo = [];
        $totalSaldo = 0;
        foreach ($dataSiswa as $s) {
            $saldo = $tabungan->getSaldoTerakhir($s['id_siswa']);
            $rekapSaldo[] = [
                'id_siswa'    => $s['id_siswa'],
                'nisn'        => $s['nisn'],
                'nama_siswa'  => $s['nama_siswa'],
                'kelompok'    => $s['kelompok'],
                'saldo_akhir' => $saldo ? $saldo['saldo'] : 0
            ];
            $totalSaldo += $saldo ? $saldo['saldo'] : 0;
        }

        require_once '../app/Views/admin/laporan/laporan_tabungan.php';
    }

    public function detailTabungan()
    {
        $id_siswa = $_GET['id_siswa'];
        $model = new Tabungan();

        $transaksi = $model->getBySiswa($id_siswa);
        $siswa = (new Siswa())->getById($id_siswa);
        $data = $model->getSaldoTerakhir($id_siswa);

        // Hitung total setor dan tarik
        $total_setor = 0;
        $total_tarik = 0;

        foreach ($transaksi as $t) {
            if ($t['jenis_transaksi'] === 'Setor') {
                $total_setor += $t['jumlah'];
            } elseif ($t['jenis_transaksi'] === 'Tarik') {
                $total_tarik += $t['jumlah'];
            }
        }

        require '../app/Views/admin/laporan/detail_tabungan.php';
    }



    public function laporanAbsensi()
    {
        $absensi = new Absensi();

        // Ambil data filter dari form GET
        $kelompok = $_GET['kelompok'] ?? '';
        $cari     = $_GET['cari'] ?? '';
        $status     = $_GET['status'] ?? 'aktif';

        // Panggil fungsi yang sudah mendukung filter & search
        $rekapAbsensi = $absensi->getRekapAbsensiFiltered($kelompok, $cari, $status);

        // Hitung total semua hadir
        $totalAbsensi = ['total' => 0];
        foreach ($rekapAbsensi as $absen) {
            $totalAbsensi['total'] += $absen['total_hadir'];
        }

        require_once '../app/Views/admin/laporan/laporan_absensi.php';
    }



    public function detailAbsensi()
    {
        $id_siswa = $_GET['id_siswa'];
        $sort     = $_GET['sort'] ?? 'asc';
        $range    = $_GET['range'] ?? 'all';
        $start    = $_GET['start_date'] ?? null;
        $end      = $_GET['end_date'] ?? null;

        $absensi = new Absensi();
        $siswa = (new Siswa())->getById($id_siswa);

        $dataAbsensi = $absensi->getDetailAbsensiFiltered($id_siswa, $sort, $range, $start, $end);
        $rekap = $absensi->getRekapStatus($id_siswa, $range, $start, $end);

        require_once '../app/Views/admin/laporan/detail_absensi.php';
    }
    public function exportAbsensiAll()
    {
        $kelompok = $_GET['kelompok'] ?? '';
        $cari = $_GET['cari'] ?? '';

        $absensi = new Absensi();
        $semuaAbsensi = $absensi->getAllAbsensiLengkap($kelompok, $cari); // kita ubah method-nya menerima parameter

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=rekap_absensi_semua.xls");

        echo "<table border='1'>";
        echo "<tr>
        <th>No</th>
        <th>Nama Siswa</th>
        <th>NISN</th>
        <th>Kelompok</th>
        <th>Tanggal</th>
        <th>Jam</th>
        <th>Status</th>
        <th>Keterlambatan</th>
    </tr>";

        $no = 1;
        foreach ($semuaAbsensi as $absen) {
            echo "<tr>
            <td>{$no}</td>
            <td>{$absen['nama_siswa']}</td>
            <td>{$absen['nisn']}</td>
            <td>{$absen['kelompok']}</td>
            <td>{$absen['tanggal']}</td>
            <td>{$absen['jam']}</td>
            <td>{$absen['status']}</td>
            <td>{$absen['keterlambatan']}</td>
        </tr>";
            $no++;
        }

        echo "</table>";
        exit;
    }
    public function exportAbsensiSemuaData()
    {
        $id_siswa = $_GET['id_siswa'] ?? null;

        if (!$id_siswa) {
            die("ID siswa tidak ditemukan.");
        }

        // Koneksi ke database
        $conn = (new Database())->getConnection();

        // Ambil data absensi dengan join ke tabel siswa
        $stmt = $conn->prepare("SELECT absensi.*, siswa.nama_siswa 
                            FROM absensi 
                            LEFT JOIN siswa ON absensi.id_siswa = siswa.id_siswa 
                            WHERE absensi.id_siswa = ?");
        $stmt->execute([$id_siswa]);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Header Excel
        header("Content-Type: application/vnd-ms-excel");
        header("Content-Disposition: attachment; filename=absensi_siswa_{$id_siswa}.xls");

        echo "<table border='1'>";
        echo "<tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Nama</th>
            <th>Status</th>
            <th>Keterlambatan</th>
          </tr>";

        $no = 1;
        foreach ($data as $row) {
            echo "<tr>
                <td>{$no}</td>
                <td>{$row['tanggal']}</td>
                <td>{$row['nama_siswa']}</td>
                <td>{$row['status']}</td>
                <td>{$row['keterlambatan']}</td>
              </tr>";
            $no++;
        }
        echo "</table>";
    }
}
