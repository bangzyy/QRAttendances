<?php
require_once '../config/database.php';
require_once '../app/Models/KepalaSekolah.php';
require_once '../app/Models/Siswa.php';
require_once '../app/Models/Pengeluaran.php';
require_once '../app/Models/Pemasukan.php';
class KepalaController
{
    private $conn;
    private $pengeluaranModel;
    private $pemasukanModel; // Tambahkan properti
    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
        $this->pengeluaranModel = new Pengeluaran();
        $this->pemasukanModel = new Pemasukan(); // Inisialisasi
    }
    public function dashboard()
{
    $this->cekKepala();

    // Ambil total pemasukan dan pengeluaran
    $total_pemasukan = $this->pemasukanModel->getTotal();
    $total_pengeluaran = $this->pengeluaranModel->getTotal();
    $saldo = $total_pemasukan - $total_pengeluaran;

    // Ambil total data admin, guru, orang tua, siswa, bendahara
    require_once '../app/Models/Admin.php';
    require_once '../app/Models/Guru.php';
    require_once '../app/Models/OrangTua.php';
    require_once '../app/Models/Siswa.php';
    require_once '../app/Models/Bendahara.php';

    $adminModel = new Admin();
    $guruModel = new Guru();
    $ortuModel = new OrangTua();
    $siswaModel = new Siswa();
    $bendaharaModel = new Bendahara();

    $total_admin = count($adminModel->getAll());
    $total_guru = count($guruModel->getAll());
    $total_ortu = count($ortuModel->getAll());
    $total_siswa = count($siswaModel->getAll());
    $total_bendahara = count($bendaharaModel->getAll());

    // Kirim ke view
    require_once '../app/Views/kepala/dashboard.php';
}
public function profile()
{
    session_start();
    $this->cekKepala();

    $db = new Database();
    $conn = $db->getConnection();

    $stmt = $conn->prepare("SELECT * FROM kepala_sekolah WHERE username = ?");
    $stmt->execute([$_SESSION['username']]);
    $kepala = $stmt->fetch(PDO::FETCH_ASSOC);

    require_once '../app/Views/kepala/profile.php';
}


public function updateProfile()
{
    session_start();
    $this->cekKepala();

    $db = new Database();
    $conn = $db->getConnection();

    // Upload avatar
    $avatar = $_FILES['avatar']['name'];
    if ($avatar) {
        $target = "../public/uploads/" . basename($avatar);
        move_uploaded_file($_FILES['avatar']['tmp_name'], $target);
    } else {
        $stmt = $conn->prepare("SELECT avatar FROM kepala_sekolah WHERE username = ?");
        $stmt->execute([$_SESSION['username']]);
        $avatar = $stmt->fetch(PDO::FETCH_ASSOC)['avatar'];
    }

    // Update data
    $stmt = $conn->prepare("UPDATE kepala_sekolah SET nama=?, username=?, email=?, password=?, avatar=? WHERE username=?");
    $stmt->execute([
        $_POST['nama'],
        $_POST['username'],
        $_POST['email'],
        $_POST['password'], // kalau mau hash tambahin password_hash di sini
        $avatar,
        $_SESSION['username']
    ]);

    // Update session username kalau username diganti
    $_SESSION['username'] = $_POST['username'];
    header("Location: index.php?url=kepala/dashboard");
}


    public function dataSiswa()
    {
        $this->cekKepala();

        $siswaModel = new Siswa();

        $kelompok = isset($_GET['kelompok']) ? $_GET['kelompok'] : '';
        $jenis_kelamin = isset($_GET['jenis_kelamin']) ? $_GET['jenis_kelamin'] : '';
        $cari = isset($_GET['cari']) ? $_GET['cari'] : '';

        $data = $siswaModel->getFiltered($kelompok, $jenis_kelamin, $cari);

        include '../app/Views/kepala/data_siswa.php';
    }

    public function detailSiswa()
    {
        $this->cekKepala();

        if (!isset($_GET['id'])) {
            header("Location: index.php?url=kepala/dataSiswa");
            exit;
        }

        $siswaModel = new Siswa();
        $detail = $siswaModel->getById($_GET['id']);

        include '../app/Views/kepala/detail_siswa.php';
    }
    public function dataOrangTua()
{
    session_start();
    $this->cekKepala();

    require_once '../app/Models/OrangTua.php';
    $ortuModel = new OrangTua();

    $keyword = isset($_GET['cari']) ? $_GET['cari'] : null;
    $data = $ortuModel->getAll($keyword);

    include '../app/Views/kepala/data_orangtua.php';
}
public function dataAdmin()
{
    session_start();
    $this->cekKepala();

    require_once '../app/Models/Admin.php';
    $adminModel = new Admin();

    $data = $adminModel->getAll();

    include '../app/Views/kepala/data_admin.php';
}

public function dataGuru()
{
    session_start();
    $this->cekKepala();

    require_once '../app/Models/Guru.php';
    $guruModel = new Guru();

    $data = $guruModel->getAll();

    include '../app/Views/kepala/data_guru.php';
}
public function exportGuruPDF()
{
    require_once '../vendor/autoload.php';
    require_once '../app/Models/Guru.php';

    $guruModel = new Guru();
    $data = $guruModel->getAll();

    $mpdf = new \Mpdf\Mpdf();
    $html = '<h2>Data Guru Lengkap</h2>';
    $html .= '<table border="1" cellpadding="5" cellspacing="0" width="100%">
    <thead>
      <tr>
        <th>No</th>
        <th>NIP</th>
        <th>Nama</th>
        <th>Kelompok</th>
        <th>Username</th>
        <th>Email</th>
        <th>No HP</th>
        <th>Jenis Kelamin</th>
        <th>Alamat</th>
        <th>RT</th>
        <th>RW</th>
        <th>Kecamatan</th>
        <th>Kode Pos</th>
      </tr>
    </thead>
    <tbody>';

    $no = 1;
    foreach ($data as $d) {
        $html .= "<tr>
          <td>{$no}</td>
          <td>{$d['nip']}</td>
          <td>{$d['nama_guru']}</td>
          <td>{$d['kelompok']}</td>
          <td>{$d['username']}</td>
          <td>{$d['email']}</td>
          <td>{$d['no_hp']}</td>
          <td>{$d['jenis_kelamin']}</td>
          <td>{$d['alamat']}</td>
          <td>{$d['rt']}</td>
          <td>{$d['rw']}</td>
          <td>{$d['kecamatan']}</td>
          <td>{$d['kode_pos']}</td>
        </tr>";
        $no++;
    }

    $html .= '</tbody></table>';
    $mpdf->WriteHTML($html);
    $mpdf->Output("Data-Guru.pdf", "D");
}
public function exportGuruExcel()
{
    require_once '../vendor/autoload.php';
    require_once '../app/Models/Guru.php';

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $guruModel = new Guru();
    $data = $guruModel->getAll();

    $headers = ['No', 'NIP', 'Nama Guru', 'Kelompok', 'Username', 'Email', 'No HP', 'Jenis Kelamin', 'Alamat', 'RT', 'RW', 'Kecamatan', 'Kode Pos'];
    $sheet->fromArray($headers, NULL, 'A1');

    $no = 1;
    $row = 2;
    foreach ($data as $d) {
        $sheet->setCellValue('A' . $row, $no++);
        $sheet->setCellValue('B' . $row, $d['nip']);
        $sheet->setCellValue('C' . $row, $d['nama_guru']);
        $sheet->setCellValue('D' . $row, $d['kelompok']);
        $sheet->setCellValue('E' . $row, $d['username']);
        $sheet->setCellValue('F' . $row, $d['email']);
        $sheet->setCellValue('G' . $row, $d['no_hp']);
        $sheet->setCellValue('H' . $row, $d['jenis_kelamin']);
        $sheet->setCellValue('I' . $row, $d['alamat']);
        $sheet->setCellValue('J' . $row, $d['rt']);
        $sheet->setCellValue('K' . $row, $d['rw']);
        $sheet->setCellValue('L' . $row, $d['kecamatan']);
        $sheet->setCellValue('M' . $row, $d['kode_pos']);
        $row++;
    }

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="Data-Guru.xlsx"');
    header('Cache-Control: max-age=0');

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');
}
public function dataBendahara()
{
    session_start();
    $this->cekKepala();

    require_once '../app/Models/Bendahara.php';
    $bendaharaModel = new Bendahara();

    $data = $bendaharaModel->getAll();

    include '../app/Views/kepala/data_bendahara.php';
}

public function exportBendaharaPDF()
{
    require_once '../vendor/autoload.php';
    require_once '../app/Models/Bendahara.php';

    $bendaharaModel = new Bendahara();
    $data = $bendaharaModel->getAll();

    $mpdf = new \Mpdf\Mpdf();
    $html = '<h2>Data Bendahara</h2>';
    $html .= '<table border="1" cellpadding="5" cellspacing="0" width="100%">
    <thead>
      <tr>
        <th>No</th>
        <th>Nama Bendahara</th>
        <th>Username</th>
        <th>Email</th>
      </tr>
    </thead>
    <tbody>';

    $no = 1;
    foreach ($data as $d) {
        $html .= "<tr>
          <td>{$no}</td>
          <td>{$d['nama_bendahara']}</td>
          <td>{$d['username']}</td>
          <td>{$d['email']}</td>
        </tr>";
        $no++;
    }

    $html .= '</tbody></table>';
    $mpdf->WriteHTML($html);
    $mpdf->Output("Data-Bendahara.pdf", "D");
}
public function exportBendaharaExcel()
{
    require_once '../vendor/autoload.php';
    require_once '../app/Models/Bendahara.php';

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $bendaharaModel = new Bendahara();
    $data = $bendaharaModel->getAll();

    $headers = ['No', 'Nama Bendahara', 'Username', 'Email'];
    $sheet->fromArray($headers, NULL, 'A1');

    $no = 1;
    $row = 2;
    foreach ($data as $d) {
        $sheet->setCellValue('A' . $row, $no++);
        $sheet->setCellValue('B' . $row, $d['nama_bendahara']);
        $sheet->setCellValue('C' . $row, $d['username']);
        $sheet->setCellValue('D' . $row, $d['email']);
        $row++;
    }

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="Data-Bendahara.xlsx"');
    header('Cache-Control: max-age=0');

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');
}

public function exportOrangTuaPDF()
{
    require_once '../vendor/autoload.php';
    require_once '../app/Models/OrangTua.php';

    $ortuModel = new OrangTua();
    $data = $ortuModel->getAll();

    ob_start();
    include '../app/Views/kepala/export_orangtua_pdf.php';
    $html = ob_get_clean();

    $mpdf = new \Mpdf\Mpdf();
    $mpdf->WriteHTML($html);
    $mpdf->Output("Data-Orang-Tua.pdf", "D");
}
public function exportOrangTuaExcel()
{
    require_once '../vendor/autoload.php';
    require_once '../app/Models/OrangTua.php';

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $ortuModel = new OrangTua();
    $data = $ortuModel->getAll();

    // Header
    $headers = ['No', 'Nama Orang Tua', 'No KK', 'NIK', 'Tahun Lahir', 'Pekerjaan', 'Jumlah Anak', 'Nama Anak'];
    $sheet->fromArray($headers, NULL, 'A1');

    $row = 2;
    $no = 1;
    foreach ($data as $d) {
        $jumlah_anak = $ortuModel->cekAnak($d['no_kk']);
        $anak = $ortuModel->getAnakByNoKK($d['no_kk']);
        $list_anak = '';
        foreach($anak as $a){
            $list_anak .= $a['nama_siswa'].' ('.$a['nisn'].'), ';
        }

        $sheet->setCellValue('A' . $row, $no++);
        $sheet->setCellValue('B' . $row, $d['nama_ortu']);
        $sheet->setCellValue('C' . $row, $d['no_kk']);
        $sheet->setCellValue('D' . $row, $d['nik']);
        $sheet->setCellValue('E' . $row, $d['tahun_lahir']);
        $sheet->setCellValue('F' . $row, $d['pekerjaan']);
        $sheet->setCellValue('G' . $row, $jumlah_anak);
        $sheet->setCellValue('H' . $row, rtrim($list_anak, ', '));
        $row++;
    }

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="Data-Orang-Tua.xlsx"');
    header('Cache-Control: max-age=0');

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');
}

    public function rekapPemasukan()
    {
        session_start();
        $this->cekKepala();
        $pemasukan = $this->pemasukanModel->getAll(); // ambil semua data pemasukan
        $total_pemasukan = $this->pemasukanModel->getTotal();
        $total_pengeluaran = $this->pengeluaranModel->getTotal(); // ambil total pengeluaran
        require_once '../app/Views/kepala/rekap_pemasukkan.php';
    }
    // Tampilkan daftar pengeluaran untuk verifikasi
    public function verifikasiPengeluaran()
    {
        session_start();
        $this->cekKepala();
        $data = $this->pengeluaranModel->getAllVerifikasi();
        // ambil total pemasukan dan pengeluaran untuk ringkasan saldo
        require_once '../app/Models/Pemasukan.php';
        $pemasukanModel = new Pemasukan();
        $totalPemasukan = $pemasukanModel->getTotal();
        $totalPengeluaran = $this->pengeluaranModel->getTotal();
        $saldoAkhir = $totalPemasukan - $totalPengeluaran;
        include '../app/Views/kepala/verifikasi_pengeluaran.php';
    }
    // Proses setujui pengeluaran
    public function setujui()
    {
        session_start();
        $this->cekKepala();
        if (!isset($_GET['id'])) {
            header("Location: index.php?url=kepala/verifikasiPengeluaran");
            exit;
        }
        $id = $_GET['id'];
        $kepala_username = $_SESSION['username'];
        $this->pengeluaranModel->setujui($id, $kepala_username);
        header("Location: index.php?url=kepala/verifikasiPengeluaran");
    }
    public function tolak()
    {
        session_start();
        $this->cekKepala();
        if (!isset($_GET['id'])) {
            header("Location: index.php?url=kepala/verifikasiPengeluaran");
            exit;
        }
        $id = $_GET['id'];
        $kepala_username = $_SESSION['username'];
        $this->pengeluaranModel->tolak($id, $kepala_username);
        header("Location: index.php?url=kepala/verifikasiPengeluaran");
    }
    // ========== UTILITIES ==========
    private function cekKepala()
    {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'kepala') {
            header("Location: ../public/login.php");
            exit;
        }
    }
    public function exportSiswaPDF()
{
    require_once '../vendor/autoload.php';
    $siswaModel = new Siswa();
    $data = $siswaModel->getAll();

    ob_start();
    include '../app/Views/kepala/export_siswa_pdf.php';
    $html = ob_get_clean();

    $mpdf = new \Mpdf\Mpdf();
    $mpdf->WriteHTML($html);
    $mpdf->Output("Data-Siswa.pdf", "D");
}

public function exportSiswaExcel()
{
    require_once '../vendor/autoload.php';
    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $siswaModel = new Siswa();
    $data = $siswaModel->getAll();

    // Header kolom
    $headers = ['No', 'NISN', 'Nama', 'Jenis Kelamin', 'Agama', 'NIK', 'Tempat Lahir', 'Tanggal Lahir', 'Alamat', 'RT', 'RW', 'Dusun', 'Kecamatan', 'Kode Pos', 'Jenis Tinggal', 'Alat Transportasi', 'Anak Ke', 'Berat Badan', 'Tinggi Badan', 'Jumlah Saudara', 'Kelompok', 'ID Guru', 'No KK'];
    $sheet->fromArray($headers, NULL, 'A1');

    // Isi datanya
    $no = 1;
    $row = 2;
    foreach ($data as $d) {
        $sheet->setCellValue('A' . $row, $no++);
        $sheet->setCellValue('B' . $row, $d['nisn']);
        $sheet->setCellValue('C' . $row, $d['nama_siswa']);
        $sheet->setCellValue('D' . $row, $d['jenis_kelamin']);
        $sheet->setCellValue('E' . $row, $d['agama']);
        $sheet->setCellValue('F' . $row, $d['nik']);
        $sheet->setCellValue('G' . $row, $d['tempat_lahir']);
        $sheet->setCellValue('H' . $row, $d['tgl_lahir']);
        $sheet->setCellValue('I' . $row, $d['alamat']);
        $sheet->setCellValue('J' . $row, $d['rt']);
        $sheet->setCellValue('K' . $row, $d['rw']);
        $sheet->setCellValue('L' . $row, $d['dusun']);
        $sheet->setCellValue('M' . $row, $d['kecamatan']);
        $sheet->setCellValue('N' . $row, $d['kode_pos']);
        $sheet->setCellValue('O' . $row, $d['jenis_tinggal']);
        $sheet->setCellValue('P' . $row, $d['alat_transportasi']);
        $sheet->setCellValue('Q' . $row, $d['anak_ke']);
        $sheet->setCellValue('R' . $row, $d['berat_badan']);
        $sheet->setCellValue('S' . $row, $d['tinggi_badan']);
        $sheet->setCellValue('T' . $row, $d['jumlah_saudara']);
        $sheet->setCellValue('U' . $row, $d['kelompok']);
        $sheet->setCellValue('V' . $row, $d['id_guru']);
        $sheet->setCellValue('W' . $row, $d['no_kk']);
        $row++;
    }

    // Download Excel-nya
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="Data-Siswa.xlsx"');
    header('Cache-Control: max-age=0');

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');
}
    public function exportDetailSiswaPDF()
{
    require_once '../vendor/autoload.php';
    $siswaModel = new Siswa();

    if (!isset($_GET['id'])) {
        header("Location: index.php?url=kepala/dataSiswa");
        exit;
    }

    $detail = $siswaModel->getById($_GET['id']);

    // Bikin HTML-nya langsung
    $html = "<h2>Detail Data Siswa</h2>";
    $html .= "<table border='1' cellpadding='5' cellspacing='0' width='100%'>";
    foreach ($detail as $key => $value) {
        $html .= "<tr><td><b>$key</b></td><td>$value</td></tr>";
    }
    $html .= "</table>";

    $mpdf = new \Mpdf\Mpdf();
    $mpdf->WriteHTML($html);
    $mpdf->Output("Detail-Siswa-{$detail['nisn']}.pdf", "I");
}
    public function exportDetailSiswaExcel()
{
    require_once '../vendor/autoload.php';
    $siswaModel = new Siswa();

    if (!isset($_GET['id'])) {
        header("Location: index.php?url=kepala/dataSiswa");
        exit;
    }

    $detail = $siswaModel->getById($_GET['id']);

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Header kolom
    $sheet->setCellValue('A1', 'Field');
    $sheet->setCellValue('B1', 'Data');

    // Data per baris
    $row = 2;
    foreach ($detail as $key => $value) {
        $sheet->setCellValue('A' . $row, $key);
        $sheet->setCellValue('B' . $row, $value);
        $row++;
    }

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment;filename=Detail-Siswa-{$detail['nisn']}.xlsx");
    header('Cache-Control: max-age=0');

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');
}

}
