<?php
require_once '../config/database.php';
require_once '../app/Models/KartuKeluarga.php';

class KartuKeluargaController {
    private $model;

    public function __construct() {
        $this->model = new KartuKeluarga();
    }

    private function cekAdmin() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header("Location: /project_akhir_admin_crud/public/login.php");
            exit;
        }
    }

public function index()
{
    $this->cekAdmin();

    $db = new Database();
    $conn = $db->getConnection();

    // Ambil filter tahun dari query string (default: tahun sekarang)
// Ambil tahun terbaru dari database sebagai default
$tahun = isset($_GET['tahun']) ? (int) $_GET['tahun'] :
         (int) $conn->query("SELECT MAX(YEAR(created_at)) FROM kartu_keluarga")->fetchColumn();
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $perPage = 10;
    $offset = ($page - 1) * $perPage;

    // Ambil semua tahun unik dari created_at untuk dropdown
    $tahunList = $conn->query("SELECT DISTINCT YEAR(created_at) as tahun FROM kartu_keluarga ORDER BY tahun DESC")
                     ->fetchAll(PDO::FETCH_COLUMN);

    // Ambil data KK yang hanya dari tahun tertentu + pagination
    $stmt = $conn->prepare("SELECT * FROM kartu_keluarga WHERE YEAR(created_at) = :tahun LIMIT :offset, :limit");
    $stmt->bindValue(':tahun', $tahun, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->execute();
    $dataKK = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Hitung total data untuk pagination
    $countStmt = $conn->prepare("SELECT COUNT(*) FROM kartu_keluarga WHERE YEAR(created_at) = :tahun");
    $countStmt->bindValue(':tahun', $tahun, PDO::PARAM_INT);
    $countStmt->execute();
    $totalRows = $countStmt->fetchColumn();
    $totalPages = ceil($totalRows / $perPage);
$page = $page;
$totalPages = $totalPages;
 
$kkAktif = $conn->query("SELECT COUNT(*) FROM orangtua WHERE status_ortu = 'aktif'")->fetchColumn();
    // Include view
    include '../app/Views/admin/kk/index.php';
}



    public function create() {
        $this->cekAdmin();

        include '../app/Views/admin/kk/create.php';
    }

    public function store() {
         $this->cekAdmin();

    if ($this->model->cekNoKK($_POST['no_kk'])) {
        echo "<script>alert('No KK sudah terdaftar!');history.back();</script>";
        exit;
    }

        $data = [
            'no_kk'          => $_POST['no_kk'],
            'alamat'         => $_POST['alamat'],
            'rt'             => $_POST['rt'],
            'rw'             => $_POST['rw'],
            'dusun'          => $_POST['dusun'],
            'kecamatan'      => $_POST['kecamatan'],
            'kode_pos'       => $_POST['kode_pos'],
            'nama_ayah'      => $_POST['nama_ayah'],
            'nik_ayah'      => $_POST['nik_ayah'],
            'usia_ayah'      => $_POST['usia_ayah'],
            'nama_ibu'       => $_POST['nama_ibu'],
            'nik_ibu'       => $_POST['nik_ibu'],
            'usia_ibu'       => $_POST['usia_ibu'],
            'pekerjaan_ayah' => $_POST['pekerjaan_ayah'],
            'pekerjaan_ibu'  => $_POST['pekerjaan_ibu'],
            'jumlah_saudara' => $_POST['jumlah_saudara'],
        ];

       $result = $this->model->insert($data);

    if ($result) {
        header("Location: index.php?url=admin/kartu-keluarga&status=success");
    } else {
        header("Location: index.php?url=admin/kartu-keluarga&status=error");
    }
    }

    public function edit() {
        $this->cekAdmin();

        $no_kk = $_GET['no_kk'];
        $data = $this->model->getById($no_kk);

 include '../app/Views/admin/kk/edit.php';    
}

   public function update() {
    $this->cekAdmin();

    $data = $_POST;
    $no_kk_lama = $data['no_kk_lama']; // ambil no_kk lama dari form

    $this->model->update($no_kk_lama, $data); // kirim ke model: (lama, data)

    header("Location: index.php?url=admin/kartu-keluarga&status=updated");
    exit;
}

    public function delete() {
        $this->cekAdmin();

        $no_kk = $_GET['no_kk'];
        $this->model->delete($no_kk);

         header("Location: index.php?url=admin/kartu-keluarga");    
        }
        public function details(){
        $this->cekAdmin();
        $no_kk = $_GET['no_kk'];
        $data = $this->model->getById($no_kk);
        include '../app/Views/admin/kk/detail.php';
        }
}
