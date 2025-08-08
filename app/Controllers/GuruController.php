<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/database.php';
require_once '../app/Models/Siswa.php';
require_once '../app/Models/Absensi.php';
$db = new Database();
$conn = $db->getConnection();

// Contoh query
$query = $conn->prepare("SELECT * FROM guru");
$query->execute();
$data = $query->fetchAll(PDO::FETCH_ASSOC);

class GuruController
{
    public function cekGuru()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        // Cek apakah role guru login
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'guru') {
            header("Location: /project_akhir_admin_crud/public/login.php");
            exit;
        }
    }
    public function profile()
    {

        $this->cekGuru();

        $db = new Database();
        $conn = $db->getConnection();

        $stmt = $conn->prepare("SELECT * FROM guru WHERE username = ?");
        $stmt->execute([$_SESSION['username']]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        require_once '../app/Views/guru/profile.php';
    }
    public function updateProfile()
    {
        $this->cekGuru();

        $db = new Database();
        $conn = $db->getConnection();

        $username = $_SESSION['username'];

        // ambil data lama dulu
        $stmt = $conn->prepare("SELECT * FROM guru WHERE username = ?");
        $stmt->execute([$username]);
        $guru = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$guru) {
            echo "Data guru tidak ditemukan.";
            exit;
        }

        // ambil data dari POST
        $nama     = $_POST['nama'];
        $userbaru = $_POST['username'];
        $email    = $_POST['email'];
        $password = $_POST['password'];

        // upload avatar baru jika ada
        $avatarName = $guru['avatar'];
        if (!empty($_FILES['avatar']['name'])) {
            $uploadDir = '../public/uploads/';
            $avatarTmp = $_FILES['avatar']['tmp_name'];
            $avatarNew = time() . '_' . $_FILES['avatar']['name'];

            // pindahkan file ke folder uploads
            if (move_uploaded_file($avatarTmp, $uploadDir . $avatarNew)) {
                $avatarName = $avatarNew;
            }
        }

        // update ke database
        $stmt = $conn->prepare("UPDATE guru SET nama_guru = ?, username = ?, email = ?, password = ?, avatar = ? WHERE username = ?");
        $stmt->execute([$nama, $userbaru, $email, $password, $avatarName, $username]);

        // kalau username diubah, update session-nya
        $_SESSION['username'] = $userbaru;

        // redirect ke halaman profile
        header("Location: index.php?url=guru/profile");
        exit;
    }

   public function dashboard()
{
    $this->cekGuru();

    $kelompok = $_SESSION['kelompok'];
    $absensi = new Absensi();
    $siswa = new Siswa();

    // Jumlah siswa per kelompok
    $jumlah_siswa = count($siswa->getAllByKelompok($kelompok));

    // Total kehadiran
    $total_hadir = $absensi->getRekapAbsensiByKelompok($kelompok);

    // Hitung total per status
    $rekapStatus = ['Hadir' => 0, 'Sakit' => 0, 'Izin' => 0, 'Alpa' => 0];
    foreach ($total_hadir as $row) {
        $rekapStatus['Hadir'] += $row['hadir'];
        $rekapStatus['Sakit'] += $row['sakit'];
        $rekapStatus['Izin'] += $row['izin'];
        $rekapStatus['Alpa'] += $row['alpa'];
    }

    require_once '../app/Views/guru/dashboard.php';
}

  public function laporanAbsensi()
{
    $this->cekGuru();

    $absensi = new Absensi();
    $kelompok = $_SESSION['kelompok'];

    // Ambil data filter dari GET
    $tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : '';
    $jenis_kelamin = isset($_GET['jenis_kelamin']) ? $_GET['jenis_kelamin'] : '';
    $cari = isset($_GET['cari']) ? $_GET['cari'] : '';

    // Panggil model dengan filter
    $data = $absensi->getLaporanAbsensiByFilter($kelompok, $tanggal, $jenis_kelamin, $cari);

    include '../app/Views/guru/laporan/absensi.php';
}
public function absensiDetail()
{
    $this->cekGuru();

    $id_siswa = $_GET['id'];

    $db = new Database();
    $conn = $db->getConnection();

    // ambil data siswa
    $stmt = $conn->prepare("SELECT * FROM siswa WHERE id_siswa = ?");
    $stmt->execute([$id_siswa]);
    $siswa = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$siswa) {
        echo "Data siswa tidak ditemukan!";
        exit;
    }

    // ambil riwayat absensi
    $stmt = $conn->prepare("SELECT * FROM absensi WHERE id_siswa = ? ORDER BY tanggal DESC");
    $stmt->execute([$id_siswa]);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    include '../app/Views/guru/laporan/absensi-detail.php';
}

public function rekapAbsensi()
{
    $this->cekGuru();

    $absensi = new Absensi();
    $kelompok = $_SESSION['kelompok'];
    $cari = isset($_GET['cari']) ? $_GET['cari'] : '';

    $data = $absensi->getRekapAbsensiByKelompokSearch($kelompok, $cari);

    include '../app/Views/guru/laporan/rekap.php';
}



   public function dataSiswa() {
    $this->cekGuru();
    $siswa = new Siswa();

    $kelompok = $_SESSION['kelompok'];
    $cari = isset($_GET['cari']) ? $_GET['cari'] : '';

    if (!empty($cari)) {
        $data = $siswa->searchByKelompok($kelompok, $cari);
    } else {
        $data = $siswa->getAllByKelompok($kelompok);
    }

    include '../app/Views/guru/data_siswa.php';
}

    public function detail()
    {
        $id = $_GET['id'];
        $db = new Database();
        $conn = $db->getConnection();

        $stmt = $conn->prepare("SELECT siswa.*, orangtua.nama_ortu, orangtua.no_kk, orangtua.nik
                        FROM siswa 
                        LEFT JOIN orangtua ON siswa.no_kk = orangtua.no_kk 
                        WHERE id_siswa = ?");

        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            echo "Data siswa tidak ditemukan!";
            exit;
        }

        include '../app/Views/guru/detail.php';
    }
    public function edit()
    {
        $this->cekGuru();
        $id = $_GET['id'];
        $siswa = new Siswa();
        $data = $siswa->getById($id);
        include '../app/Views/guru/edit_siswa.php';
    }
    public function update()
    {
        $this->cekGuru();
        $siswa = new Siswa();

        $id = $_POST['id_siswa']; // ambil id siswa dari form
        $siswa->update($id, $_POST); // kirim 2 parameter: $id & $_POST

        header("Location: index.php?url=guru/data-siswa");
        exit;
    }
   public function delete()
{
    $this->cekGuru();
    $id = $_GET['id'];

    $siswa = new Siswa();
    $siswa->delete($id);

    header("Location: index.php?url=guru/data-siswa");
    exit;
}
public function exportRekapExcel()
{
    require_once '../vendor/autoload.php';
    require_once '../app/Models/Absensi.php';

    $model = new Absensi();
    $data = $model->getrekapAbsensiByKelompok($_SESSION['kelompok']); // sesuaikan model

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $headers = ['No', 'NISN', 'Nama', 'Jenis Kelamin', 'Hadir', 'Sakit', 'Izin', 'Alpa'];
    $sheet->fromArray($headers, NULL, 'A1');

    $row = 2;
    $no = 1;
    foreach ($data as $d) {
        $sheet->setCellValue('A' . $row, $no++);
        $sheet->setCellValue('B' . $row, $d['nisn']);
        $sheet->setCellValue('C' . $row, $d['nama_siswa']);
        $sheet->setCellValue('D' . $row, $d['jenis_kelamin']);
        $sheet->setCellValue('E' . $row, $d['hadir']);
        $sheet->setCellValue('F' . $row, $d['sakit']);
        $sheet->setCellValue('G' . $row, $d['izin']);
        $sheet->setCellValue('H' . $row, $d['alpa']);
        $row++;
    }

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="Rekap-Absensi.xlsx"');
    header('Cache-Control: max-age=0');

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');
}
public function exportRekapPDF()
{
    require_once '../vendor/autoload.php';
    require_once '../app/Models/Absensi.php';

    $model = new Absensi();
    $data = $model->getrekapAbsensiByKelompok($_SESSION['kelompok']); // sesuaikan model

    $mpdf = new \Mpdf\Mpdf();
    $html = '<h2>Rekap Absensi Siswa</h2>';
    $html .= '<table border="1" cellpadding="6" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>NISN</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Hadir</th>
                <th>Sakit</th>
                <th>Izin</th>
                <th>Alpa</th>
            </tr>
        </thead>
        <tbody>';

    $no = 1;
    foreach ($data as $d) {
        $html .= "<tr>
            <td>{$no}</td>
            <td>{$d['nisn']}</td>
            <td>{$d['nama_siswa']}</td>
            <td>{$d['jenis_kelamin']}</td>
            <td>{$d['hadir']}</td>
            <td>{$d['sakit']}</td>
            <td>{$d['izin']}</td>
            <td>{$d['alpa']}</td>
        </tr>";
        $no++;
    }

    $html .= '</tbody></table>';
    $mpdf->WriteHTML($html);
    $mpdf->Output('Rekap-Absensi.pdf', 'D');
}

}
