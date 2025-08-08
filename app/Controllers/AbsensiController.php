<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['kelompok'])) {
    echo "<script>alert('Session belum ada, silakan login dulu.'); window.location.href='login.php';</script>";
    exit;
}
require_once '../app/Models/Absensi.php';
require_once '../app/Models/Siswa.php';
class AbsensiController
{
    public function absensiManual()
    {
        $siswaModel = new Siswa();
        $absensiModel = new Absensi();

        $kelompok = $_SESSION['kelompok'];
        $tanggal = date('Y-m-d');

        $semuaSiswa = $siswaModel->getAllByKelompok($kelompok);

        // Ambil hanya siswa yang belum absen hari ini
        $data = [];
        foreach ($semuaSiswa as $siswa) {
            if (!$absensiModel->cekSudahAbsen($siswa['id_siswa'], $tanggal)) {
                $data[] = $siswa;
            }
        }


        include '../app/Views/guru/absensi/absensi_manual.php';
    }
    public function simpanManual()
    {
        $absensi = new Absensi();
        date_default_timezone_set('Asia/Jakarta');

        $tanggal = date('Y-m-d');
        $jam = date('H:i:s');

        foreach ($_POST['absensi'] as $id_siswa => $status) {
            if ($status === 'Hadir') {
                $keterlambatan = ($jam > '07:00:00') ? 'Ya' : 'Tidak';
            } else {
                $keterlambatan = '-';
            }

            $data = [
                'id_siswa'      => $id_siswa,
                'tanggal'       => $tanggal,
                'jam'           => $jam,
                'status'        => $status,
                'keterlambatan' => $keterlambatan
            ];

            // ✅ Hindari duplikat absensi
            if (!$absensi->cekSudahAbsen($id_siswa, $tanggal)) {
                $absensi->insert($data);
            }
        }

        header("Location: index.php?url=guru/absensi/absensi_manual");
    }


 public function scanQR()
{
    date_default_timezone_set('Asia/Jakarta');
    $absensi = new Absensi();
    $siswaModel = new Siswa();
    $kelompok = $_SESSION['kelompok'];
    $tanggal = date('Y-m-d');
    $jam = date('H:i:s');
    $jam_masuk = '07:00:00';

    // Jika form manual dikirim
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nisn'], $_POST['status'])) {
        $nisn = $_POST['nisn'];
        $status = $_POST['status'];

        $siswa = $siswaModel->getByNISN($nisn);
        if (!$siswa || $siswa['kelompok'] !== $kelompok) {
            $_SESSION['pesan_absen'] = [
                'icon' => 'error',
                'title' => 'Gagal',
                'text' => 'Siswa tidak valid atau bukan dari kelompok Anda.'
            ];
            header("Location: index.php?url=guru/absensi/scan-qr");
            exit;
        }

        if ($absensi->cekSudahAbsen($siswa['id_siswa'], $tanggal)) {
            $_SESSION['pesan_absen'] = [
                'icon' => 'info',
                'title' => 'Info',
                'text' => 'Siswa ini sudah absen hari ini.'
            ];
            header("Location: index.php?url=guru/absensi/scan-qr");
            exit;
        }

        // Hitung keterlambatan jika Hadir
        $keterlambatan = 'siswa tidak hadir karena: '. $status;
        if ($status === 'Hadir') {
            $telat = strtotime($jam) - strtotime($jam_masuk);
            if ($telat <= 0) {
                $keterlambatan = 'Tidak Terlambat';
            } else {
                $menit = floor($telat / 60);
                if ($menit < 60) {
                    $keterlambatan = $menit . ' menit';
                } else {
                    $jamTelat = floor($menit / 60);
                    $sisaMenit = $menit % 60;
                    $keterlambatan = $jamTelat . ' jam ' . $sisaMenit . ' menit';
                }
            }
        }

        $data = [
            'id_siswa'      => $siswa['id_siswa'],
            'foto'          => $siswa['foto'], 
            'tanggal'       => $tanggal,
            'jam'           => $jam,
            'status'        => $status,
            'keterlambatan' => $keterlambatan
        ];

        $absensi->insert($data);

        $_SESSION['pesan_absen'] = [
            'icon' => 'success',
            'title' => 'Berhasil',
            'text' => 'Absensi manual disimpan untuk ' . $siswa['nama_siswa']
        ];
        header("Location: index.php?url=guru/absensi/scan-qr");
        exit;
    }

    // Ambil semua siswa & absensi hari ini
    $SemuaSiswa = $siswaModel->getAllByKelompok($kelompok);
    $dataAbsensi = $absensi->getByDateAndKelompok($tanggal, $kelompok);
    // Ambil ID siswa yang sudah absen
$sudahAbsenIds = array_column($dataAbsensi, 'id_siswa');

// Filter siswa yang belum absen
$SiswaBelumAbsen = array_filter($SemuaSiswa, function ($siswa) use ($sudahAbsenIds) {
    return !in_array($siswa['id_siswa'], $sudahAbsenIds);
});


    include '../app/Views/guru/absensi/scan_qr.php';
}


    public function simpanQR()
    {
        date_default_timezone_set('Asia/Jakarta');

        if (!isset($_GET['nisn'])) {
            $_SESSION['pesan_absen'] = [
                'icon'  => 'error',
                'title' => 'Oops!',
                'text'  => 'NISN tidak ditemukan!'
            ];
            header("Location: index.php?url=guru/absensi/scan-qr");
            exit;
        }

        $nisn = $_GET['nisn'];

        $siswaModel = new Siswa();
        $siswa = $siswaModel->getByNISN($nisn);

        if (!$siswa) {
            $_SESSION['pesan_absen'] = [
                'icon'  => 'error',
                'title' => 'Oops!',
                'text'  => 'Siswa dengan NISN ini tidak ditemukan!'
            ];
            header("Location: index.php?url=guru/absensi/scan-qr");
            exit;
        }

        if ($siswa['kelompok'] !== $_SESSION['kelompok']) {
            $_SESSION['pesan_absen'] = [
                'icon'  => 'error',
                'title' => 'Tidak bisa!',
                'text'  => 'Siswa ini bukan dari kelompok Anda.'
            ];
            header("Location: index.php?url=guru/absensi/scan-qr");
            exit;
        }

        $id_siswa = $siswa['id_siswa'];
        $tanggal  = date('Y-m-d');
        $jam      = date('H:i:s');
        $jam_masuk = '07:00:00';

        $absensi = new Absensi();

        if ($absensi->cekSudahAbsen($id_siswa, $tanggal)) {
            $_SESSION['pesan_absen'] = [
                'icon'  => 'info',
                'title' => 'Info',
                'text'  => 'Siswa ini sudah absen hari ini.'
            ];
            header("Location: index.php?url=guru/absensi/scan-qr");
            exit;
        }

        // Hitung keterlambatan
        $telat = strtotime($jam) - strtotime($jam_masuk);
        if ($telat <= 0) {
            $keterlambatan = 'Tidak Terlambat';
        } else {
            $menit = floor($telat / 60);
            if ($menit < 60) {
                $keterlambatan = $menit . ' menit';
            } else {
                $jamTelat = floor($menit / 60);
                $sisaMenit = $menit % 60;
                $keterlambatan = $jamTelat . ' jam ' . $sisaMenit . ' menit';
            }
        }

        // Simpan ke database
        $data = [
            'id_siswa'      => $id_siswa,
            'tanggal'       => $tanggal,
            'jam'           => $jam,
            'status'        => 'Hadir',
            'keterlambatan' => $keterlambatan
        ];

        $absensi->insert($data);

        $_SESSION['pesan_absen'] = [
            'icon'  => 'success',
            'title' => 'Berhasil!',
            'text'  => 'Absensi berhasil dicatat untuk ' . $siswa['nama_siswa']
        ];

        header("Location: index.php?url=guru/absensi/scan-qr");
        exit;
    }
    public function laporanAbsensiAdmin()
    {
        $absensi = new Absensi();
        $rekapAbsensi = $absensi->getRekapAbsensi();
        $totalAbsensi = $absensi->getTotalKehadiran();

        include '../app/Views/admin/laporan_absensi.php';
    }
 public function exportAbsensi()
{
       require_once '../vendor/autoload.php';
    $absensi = new Absensi();
    $tanggal = date('Y-m-d');
    $kelompok = $_SESSION['kelompok'];

    $data = $absensi->getByDateAndKelompok($tanggal, $kelompok);

    // Create Spreadsheet
    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Logo
    $logoPath = __DIR__ . '../../public/assets/img/logotk.png';

if (file_exists($logoPath)) {
    $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
    $drawing->setName('Logo');
    $drawing->setDescription('Logo Sekolah');
    $drawing->setPath($logoPath); // .png, .jpg, .gif only
    $drawing->setHeight(60);
    $drawing->setCoordinates('A1');
    $drawing->setOffsetX(10);
    $drawing->setOffsetY(5);
    $drawing->setWorksheet($sheet);

    $sheet->getRowDimension(1)->setRowHeight(60); // Biar logo terlihat
}


    // Judul
    $sheet->getRowDimension(1)->setRowHeight(60); // beri ruang logo
    $sheet->mergeCells('A5:F5');
    $sheet->setCellValue('A5', 'Absensi TKN SAGARAHIANG Tanggal ' . $tanggal);
    $sheet->getStyle('A5')->getFont()->setBold(true)->setSize(14);
    $sheet->getRowDimension(5)->setRowHeight(25);

    // Header tabel
    $headers = ['No', 'NISN', 'Nama', 'Jam', 'Status', 'Keterlambatan'];
    $sheet->fromArray($headers, null, 'A7');

    // Bold header
    $sheet->getStyle('A7:F7')->getFont()->setBold(true);
    $sheet->getStyle('A7:F7')->getAlignment()->setHorizontal('center');

    // Isi data
    $rowIndex = 8;
    $no = 1;
    foreach ($data as $row) {
        $sheet->setCellValue('A' . $rowIndex, $no++);
        $sheet->setCellValue('B' . $rowIndex, $row['nisn']);
        $sheet->setCellValue('C' . $rowIndex, $row['nama_siswa']);
        $sheet->setCellValue('D' . $rowIndex, $row['jam']);
        $sheet->setCellValue('E' . $rowIndex, $row['status']);
        $sheet->setCellValue('F' . $rowIndex, $row['keterlambatan']);
        $rowIndex++;
    }

    // Autofit column width
    foreach (range('A', 'F') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    // Set header response untuk Excel
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="absensi_' . $tanggal . '.xlsx"');
    header('Cache-Control: max-age=0');

    // Output
    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
}


}
