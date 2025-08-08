<?php
require_once '../app/Models/OrangTua.php';
require_once '../app/Models/Siswa.php';
require_once '../app/Models/KartuKeluarga.php';
class OrangTuaController
{
    private function cekOrtu()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        // Cek apakah role guru login
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'orangtua') {
            header("Location: /project_akhir_admin_crud/public/login.php");
            exit;
        }
    }
    public function dashboard()
    {

        $this->cekOrtu();
        require_once '../config/database.php';
        require_once '../app/Models/Siswa.php';
        $no_kk = $_SESSION['no_kk'];
        $db = new Database();
        $conn = $db->getConnection();
        // Ambil data anak berdasarkan no_kk
        $siswaModel = new Siswa($conn);
        $siswaList = $siswaModel->getByNoKK($no_kk);
        require_once '../app/Models/Absensi.php';
        $absensiModel = new Absensi($conn);
        require_once '../app/Models/Tabungan.php';
        $tabunganModel = new Tabungan($conn);
        foreach ($siswaList as $key => $siswa) {
            $rekapAbsensi = $absensiModel->getRekapByIdSiswa($siswa['id_siswa']);
            $rekapTabungan = $tabunganModel->getRekapByIdSiswa($siswa['id_siswa']);
            $siswaList[$key]['rekap_absensi'] = $rekapAbsensi;
            $siswaList[$key]['rekap_tabungan'] = $rekapTabungan;
        }
        // Tambah rekap ke tiap siswa
        foreach ($siswaList as $key => $siswa) {
            $rekap = $absensiModel->getRekapByIdSiswa($siswa['id_siswa']);
            $siswaList[$key]['rekap_absensi'] = $rekap;
        }
        // lempar ke view
        require_once '../app/Views/orangtua/dashboard.php';
    }

    public function detailAnak()
    {

        $this->cekOrtu();
        $db = new Database();
        $conn = $db->getConnection();
        require_once '../app/Models/Siswa.php';
        $siswaModel = new Siswa($conn);
        $id_siswa = $_GET['id']; // ambil dari parameter URL
        $siswa = $siswaModel->getById($id_siswa);
        if (!$siswa) {
            echo "<script>alert('Data siswa tidak ditemukan');history.back();</script>";
            exit;
        }
        require_once '../app/Views/orangtua/detail_anak.php';
    }
    public function profile()
    {
        session_start();
        $this->cekOrtu();
        $db = new Database();
        $conn = $db->getConnection();
        $stmt = $conn->prepare("SELECT * FROM orangtua WHERE username = ?");
        $stmt->execute([$_SESSION['username']]);
        $ortu = $stmt->fetch(PDO::FETCH_ASSOC);
        require_once '../app/Views/orangtua/profile.php';
    }
    public function editProfile()
    {
        session_start();
        $this->cekOrtu();
        $db = new Database();
        $conn = $db->getConnection();
        $stmt = $conn->prepare("SELECT * FROM orangtua WHERE username = ?");
        $stmt->execute([$_SESSION['username']]);
        $ortu = $stmt->fetch(PDO::FETCH_ASSOC);
        require_once '../app/Views/orangtua/edit_profile.php'; // nanti isinya form edit kayak yang tadi saya buatkan
    }
    public function updateProfile()
    {
        session_start();
        $this->cekOrtu();
        $db = new Database();
        $conn = $db->getConnection();
        // Ambil data lama
        $stmt = $conn->prepare("SELECT * FROM orangtua WHERE username = ?");
        $stmt->execute([$_SESSION['username']]);
        $dataLama = $stmt->fetch(PDO::FETCH_ASSOC);
        // Proses upload avatar
        $avatar = $dataLama['avatar'];
        if (!empty($_FILES['avatar']['name'])) {
            $fileName = time() . '_' . $_FILES['avatar']['name'];
            $targetDir = "../public/uploads/";
            move_uploaded_file($_FILES['avatar']['tmp_name'], $targetDir . $fileName);
            $avatar = $fileName;
        }
        // Password hash kalau diisi
        $passwordBaru = $dataLama['password'];
        if (!empty($_POST['password'])) {
            $passwordBaru = password_hash($_POST['password'], PASSWORD_DEFAULT);
        }
        // Update semua data ortu
        $stmt = $conn->prepare("UPDATE orangtua SET 
        nama_ortu=?, 
        tahun_lahir=?, 
        jenjang_pendidikan=?, 
        pekerjaan=?, 
        penghasilan=?, 
        no_kk=?, 
        nik=?, 
        username=?, 
        email=?, 
        password=?, 
        avatar=? 
        WHERE id_ortu=?");
        $stmt->execute([
            $_POST['nama_ortu'],
            $_POST['tahun_lahir'],
            $_POST['jenjang_pendidikan'],
            $_POST['pekerjaan'],
            $_POST['penghasilan'],
            $_POST['no_kk'],
            $_POST['nik'],
            $_POST['username'],
            $_POST['email'],
            $passwordBaru,
            $avatar,
            $_POST['id_ortu']
        ]);
        // Update session username kalau diganti
        $_SESSION['username'] = $_POST['username'];
        header("Location: index.php?url=ortu/profile&success=1");
    }
    public function absensiAnak()
    {
        $this->cekOrtu();
        $db = new Database();
        $conn = $db->getConnection();
        require_once '../app/Models/Absensi.php';
        $absensiModel = new Absensi($conn);
        $no_kk = $_SESSION['no_kk'];
        // Ambil order ASC/DESC dari query string
        $order = isset($_GET['order']) && $_GET['order'] === 'ASC' ? 'ASC' : 'DESC';
        // Cek apakah ada parameter tanggal
        $tanggal = isset($_GET['tanggal']) && !empty($_GET['tanggal']) ? $_GET['tanggal'] : null;
        // Ambil data absensi sesuai no_kk dan tanggal (kalau ada)
        $absensiList = $absensiModel->getByNoKKAndTanggal($no_kk, $tanggal, $order);
        
    require_once '../app/Models/OrangTua.php';
    $orangtuaModel = new Orangtua($conn);
 $orangtua = $orangtuaModel->getByNoKK($no_kk); 
        require_once '../app/Views/orangtua/absensi_anak.php';
    }
  public function tabunganAnak()
{
    $this->cekOrtu();
    $db = new Database();
    $conn = $db->getConnection();
    
    require_once '../app/Models/Tabungan.php';
    $tabunganModel = new Tabungan($conn);

    $no_kk = $_SESSION['no_kk'];
    $order = isset($_GET['order']) && $_GET['order'] === 'ASC';
    $tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : null;
    $tabunganList = $tabunganModel->getByNoKK($no_kk, $order, $tanggal);

    require_once '../app/Models/OrangTua.php';
    $orangtuaModel = new Orangtua($conn);
 $orangtua = $orangtuaModel->getByNoKK($no_kk); 
    require_once '../app/Views/orangtua/tabungan_anak.php';
}

    public function kontakGuru()
    {
        session_start();
        $this->cekOrtu();
        $db = new Database();
        $conn = $db->getConnection();
        require_once '../app/Models/Siswa.php';
        require_once '../app/Models/Guru.php';
        $no_kk = $_SESSION['no_kk'];
        $siswaModel = new Siswa($conn);
        $guruModel  = new Guru($conn);
        // Ambil data anak berdasarkan no KK
        $siswaList = $siswaModel->getByNoKK($no_kk);
        // Siapkan array untuk data guru berdasarkan id_guru
        $guruList = [];
        foreach ($siswaList as $siswa) {
            if (!isset($guruList[$siswa['id_guru']])) {
                $guruList[$siswa['id_guru']] = $guruModel->getById($siswa['id_guru']);
            }
        }
        require_once '../app/Views/orangtua/kontak_guru.php';
    }
    public function index()
    {
        $db = new Database();
        $conn = $db->getConnection();

        $keyword = $_GET['cari'] ?? null;

        if ($keyword) {
            $query = "SELECT * FROM orangtua 
                  WHERE status_ortu = 'aktif' AND 
                  (nama_ortu LIKE :keyword OR no_kk LIKE :keyword OR username LIKE :keyword)";
            $stmt = $conn->prepare($query);
            $stmt->bindValue(':keyword', '%' . $keyword . '%');
        } else {
            $query = "SELECT * FROM orangtua WHERE status_ortu = 'aktif'";
            $stmt = $conn->prepare($query);
        }

        $stmt->execute();
        $orangtuaList = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $data = [];
        foreach ($orangtuaList as $ortu) {
            $no_kk = $ortu['no_kk'];

            // Ambil semua anak aktif berdasarkan no_kk
            $queryAnak = "SELECT * FROM siswa WHERE no_kk = :no_kk";
            $stmtAnak = $conn->prepare($queryAnak);
            $stmtAnak->bindParam(':no_kk', $no_kk);
            $stmtAnak->execute();
            $anakList = $stmtAnak->fetchAll(PDO::FETCH_ASSOC);

            // Filter anak aktif
            $anakAktif = array_filter($anakList, fn($anak) => $anak['status'] === 'aktif');

            // $anakAktif = array_filter($anakList, function ($anak) {
            //     return $anak['status'] === 'aktif';
            // });

            if (count($anakAktif) > 0) {
                $ortu['anak'] = $anakAktif;
                $data[] = $ortu;
            } elseif (count($anakList) === 0) {
                $ortu['anak'] = [];
                $ortu['keterangan'] = 'belum_ada_anak';
                $data[] = $ortu;
            } elseif (count($anakAktif) === 0 && count($anakList) > 0) {
                $ortu['anak'] = [];
                $ortu['keterangan'] = 'belum_ada_anak';
                $data[] = $ortu;
            }
        }

        include '../app/Views/admin/orangtua/index.php';
    }

    public function detail()
    {
        $id = $_GET['id'];
        $db = new Database();
        $conn = $db->getConnection();
        $stmt = $conn->prepare("SELECT 
                                orangtua.*,
                                siswa.nama_siswa
                            FROM orangtua 
                            LEFT JOIN siswa ON orangtua.no_kk = siswa.no_kk
                            WHERE orangtua.id_ortu = ?
                            LIMIT 1");
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$data) {
            echo "Data orang tua tidak ditemukan!";
            exit;
        }
        include '../app/Views/admin/orangtua/detail.php';
    }
    public function create()
    {
        $db = new Database();
        $conn = $db->getConnection();
        $kkModel = new KartuKeluarga();
        // Ambil semua no_kk yang sudah dipakai di tabel orangtua
        $digunakan = $conn->query("SELECT no_kk FROM orangtua")->fetchAll(PDO::FETCH_COLUMN);
        // Ambil daftar no_kk yang belum digunakan
        $noKKs = $kkModel->getKKBelumDipakai();
        include '../app/Views/admin/orangtua/create.php';
    }
    public function tambah()
    {
        $kartuKeluargaModel = new KartuKeluarga();
        $noKKs = $kartuKeluargaModel->getKKBelumDipakai();
        include '../app/Views/admin/orangtua/tambah.php';
    }


    public function simpan()
    {
        $ortu = new OrangTua();

        // Cek apakah KK sudah ada di database
        $dataLama = $ortu->getByNoKK($_POST['no_kk']);
        if ($dataLama) {
            // jika statusnya nonaktif, aktifkan kembali
            if ($dataLama['status_ortu'] === 'nonaktif') {
                $ortu->aktifkanOrtu($_POST['no_kk']);
                echo "<script>alert('Data orang tua sudah ada sebelumnya dan telah diaktifkan kembali.'); window.location.href='index.php?url=admin/orangtua';</script>";
                exit;
            }

            // kalau status aktif, tolak
            echo "<script>alert('No KK sudah terdaftar sebagai orang tua. Jika ingin menambahkan anak baru, silakan lewat menu pendaftaran siswa.');history.back();</script>";
            exit;
        }

        // Cek username unik
        $cekUsername = $ortu->cekUsername($_POST['username']);
        if ($cekUsername) {
            echo "<script>alert('Username sudah digunakan!');history.back();</script>";
            exit;
        }

        $data = [
            'nama_ortu'         => $_POST['nama_ortu'],
            'no_kk'             => $_POST['no_kk'],
            'nik'               => $_POST['nik'],
            'tahun_lahir'       => $_POST['tahun_lahir'],
            'jenjang_pendidikan' => $_POST['jenjang_pendidikan'],
            'pekerjaan'         => $_POST['pekerjaan'],
            'penghasilan'       => $_POST['penghasilan'],
            'username'          => $_POST['username'],
            'password'          => password_hash($_POST['password'], PASSWORD_DEFAULT),
            'email'             => $_POST['email']
        ];

        $ortu->insert($data);
        header("Location: index.php?url=admin/orangtua");
    }

    public function edit()
    {
        $kartuKeluargaModel = new KartuKeluarga();
        // Ambil semua no_kk yang sudah dipakai di tabel orangtua (kecuali yang sedang diedit)
        $id = $_GET['id'];
        $ortuModel = new OrangTua();
        $data = $ortuModel->getById($id);
        $conn = (new Database())->getConnection();
        $digunakan = $conn->query("SELECT no_kk FROM orangtua WHERE id_ortu != $id")->fetchAll(PDO::FETCH_COLUMN);
        // Ambil daftar no_kk yang belum digunakan, tambahkan KK milik ortu ini
        $noKKs = $kartuKeluargaModel->getAvailableKK($digunakan);
        $noKKs[] = [
            'no_kk' => $data['no_kk'],
            'nama_ayah' => $data['nama_ortu'],
            'pekerjaan_ayah' => $data['pekerjaan'],
            'nik_ayah' => $data['nik'],
            'tanggal_lahir' => $data['tahun_lahir'] . '-01-01'
        ];
        include '../app/Views/admin/orangtua/edit.php';
    }
    public function update()
    {
        $id = $_POST['id_ortu'];
        $ortu = new OrangTua();
        // Ambil data lama
        $dataLama = $ortu->getById($id);
        // Cek password, hash hanya jika ada input baru
        $passwordInput = $_POST['password'];
        if (!empty($passwordInput)) {
            $passwordBaru = password_hash($passwordInput, PASSWORD_DEFAULT);
        } else {
            $passwordBaru = $dataLama['password'];
        }
        $data = [
            'nama_ortu'          => $_POST['nama_ortu'],
            'no_kk'              => $_POST['no_kk'],
            'nik'                => $_POST['nik'],
            'tahun_lahir'        => $_POST['tahun_lahir'],
            'jenjang_pendidikan' => $_POST['jenjang_pendidikan'],
            'pekerjaan'          => $_POST['pekerjaan'],
            'penghasilan'        => $_POST['penghasilan'],
            'username'           => $_POST['username'],
            'password'           => $passwordBaru,
            'email'              => $_POST['email']
        ];
        $ortu->update($id, $data);
        header("Location: index.php?url=admin/orangtua&status=updated");
    }
    public function delete()
    {
        if (!isset($_GET['id'])) {
            header("Location: index.php?url=admin/orangtua");
            exit;
        }

        $id = $_GET['id'];
        $ortu = new OrangTua();
        $data = $ortu->getById($id);

        if (!$data) {
            echo "<script>alert('Data orang tua tidak ditemukan.');window.location.href='index.php?url=admin/orangtua';</script>";
            exit;
        }

        $jumlahAnak = $ortu->cekAnak($data['no_kk']);

        if ($jumlahAnak > 0) {
            echo "<script>alert('Orang Tua ini masih memiliki data anak. Hapus dulu data anaknya!');window.location.href='index.php?url=admin/orangtua';</script>";
            exit;
        }

        $ortu->delete($id);
        echo "<script>alert('Data orang tua berhasil dihapus.');window.location.href='index.php?url=admin/orangtua';</script>";
    }

    public function getDataKK()
    {
        $db = new Database();
        $conn = $db->getConnection();
        $kkModel = new KartuKeluarga($conn);
        $no_kk = $_POST['no_kk'];
        $data = $kkModel->findByNoKK($no_kk);
        echo json_encode($data);
    }
}
