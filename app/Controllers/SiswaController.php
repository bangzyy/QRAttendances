<?php
require_once '../app/Models/Siswa.php';
require_once '../app/Models/Guru.php';
require_once '../app/Models/OrangTua.php';
require_once '../config/database.php';

class SiswaController
{
    public function index()
    {
        $siswa = new Siswa();

        // ambil filter jika ada
        $kelompok = isset($_GET['kelompok']) ? $_GET['kelompok'] : '';
        $jenis_kelamin = isset($_GET['jenis_kelamin']) ? $_GET['jenis_kelamin'] : '';
        $cari = isset($_GET['cari']) ? $_GET['cari'] : '';

        $data = $siswa->getFiltered($kelompok, $jenis_kelamin, $cari);

        include '../app/Views/admin/siswa/index.php';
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

        include '../app/Views/admin/siswa/detil.php';
    }

    public function create()
    {
        $db = new Database();
        $conn = $db->getConnection();
        $guru = new Guru();
        $dataGuru = $guru->getAll();
        $ortu = new OrangTua();
        $dataOrtu = $ortu->getAll();
        $stmt = $conn->query("SELECT * FROM orangtua");
        $dataKK = $stmt->fetchAll(PDO::FETCH_ASSOC);
        include '../app/Views/admin/siswa/create.php';
    }
public function searchKK()
{
     $model = new OrangTua();
        $model->getOrangTua();
}
public function getKKDetail()
{
    $noKK = $_GET['no_kk'] ?? '';
    if (!$noKK) {
        echo json_encode(['error' => 'no_kk not provided']);
        return;
    }

    $db = new Database();
    $conn = $db->getConnection();

    $stmt = $conn->prepare("SELECT * FROM kartu_keluarga WHERE no_kk = :no_kk LIMIT 1");
    $stmt->bindValue(':no_kk', $noKK);
    $stmt->execute();
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    header('Content-Type: application/json');
    echo json_encode($data);
}

    public function simpan()
    {
        $siswa = new Siswa();

        $nisn = $_POST['nisn'];
        $qrFile = $this->generateQR($nisn);

        // upload foto
        $foto = $_FILES['foto']['name'];
        if ($foto) {
            $target = "../public/uploads/" . basename($foto);
            move_uploaded_file($_FILES['foto']['tmp_name'], $target);
        } else {
            $foto = null;
        }

        $data = [
            'nisn'              => $nisn,
            'nama_siswa'        => $_POST['nama_siswa'],
            'angkatan'          => $_POST['angkatan'],    
            'jenis_kelamin'     => $_POST['jenis_kelamin'],
            'agama'             => $_POST['agama'],
            'nik'               => $_POST['nik'],
            'tempat_lahir'      => $_POST['tempat_lahir'],
            'tgl_lahir'         => $_POST['tgl_lahir'],
            'alamat'            => $_POST['alamat'],
            'rt'                => $_POST['rt'],
            'rw'                => $_POST['rw'],
            'dusun'             => $_POST['dusun'],
            'kecamatan'         => $_POST['kecamatan'],
            'kode_pos'          => $_POST['kode_pos'],
            'jenis_tinggal'     => $_POST['jenis_tinggal'],
            'alat_transportasi' => $_POST['alat_transportasi'],
            'anak_ke'           => $_POST['anak_ke'],
            'berat_badan'       => $_POST['berat_badan'],
            'tinggi_badan'      => $_POST['tinggi_badan'],
            'jumlah_saudara'    => $_POST['jumlah_saudara'],
            'kelompok'          => $_POST['kelompok'],
            'id_guru'           => $_POST['id_guru'],
            'no_kk'             => $_POST['no_kk'],
            'qr_code'           => $qrFile,
            'foto'              => $foto,
        ];

        $siswa->insert($data);
        header("Location: index.php?url=admin/siswa");
    }

    public function edit()
    {
        $id = $_GET['id'];
        $siswa = new Siswa();
        $data = $siswa->getById($id);

        $guru = new Guru();
        $dataGuru = $guru->getAll();

        include '../app/Views/admin/siswa/edit.php';
    }

    public function update()
    {
        $id = $_POST['id_siswa'];
        $siswa = new Siswa();

        $nisn = $_POST['nisn'];
        $qrFile = $this->generateQR($nisn);

        // upload foto baru
        $foto = $_FILES['foto']['name'];
        if ($foto) {
            $target = "../public/uploads/" . basename($foto);
            move_uploaded_file($_FILES['foto']['tmp_name'], $target);
        } else {
            // kalau ga upload, pakai foto lama
            $dataLama = $siswa->getById($id);
            $foto = $dataLama['foto'];
        }

        $data = [
            'nisn'              => $nisn,
            'nama_siswa'        => $_POST['nama_siswa'],
            'angkatan'          => $_POST['angkatan'],    
            'jenis_kelamin'     => $_POST['jenis_kelamin'],
            'agama'             => $_POST['agama'],
            'nik'               => $_POST['nik'],
            'tempat_lahir'      => $_POST['tempat_lahir'],
            'tgl_lahir'         => $_POST['tgl_lahir'],
            'alamat'            => $_POST['alamat'],
            'rt'                => $_POST['rt'],
            'rw'                => $_POST['rw'],
            'dusun'             => $_POST['dusun'],
            'kecamatan'         => $_POST['kecamatan'],
            'kode_pos'          => $_POST['kode_pos'],
            'jenis_tinggal'     => $_POST['jenis_tinggal'],
            'alat_transportasi' => $_POST['alat_transportasi'],
            'anak_ke'           => $_POST['anak_ke'],
            'berat_badan'       => $_POST['berat_badan'],
            'tinggi_badan'      => $_POST['tinggi_badan'],
            'jumlah_saudara'    => $_POST['jumlah_saudara'],
            'kelompok'          => $_POST['kelompok'],
            'id_guru'           => $_POST['id_guru'],
            'no_kk'             => $_POST['no_kk'],
            'qr_code'           => $qrFile,
            'foto'              => $foto,
        ];

        $siswa->update($id, $data);
        header("Location: index.php?url=admin/siswa");
    }

    public function delete()
    {
        $id = $_GET['id'];
        $siswa = new Siswa();
        $siswa->delete($id);
        header("Location: index.php?url=admin/siswa");
    }

    public function generateQR($nisn)
    {
        include '../vendor/phpqrcode/qrlib.php';
        $file = '../public/uploads/qrcode/' . $nisn . '.png';
        QRcode::png($nisn, $file, QR_ECLEVEL_H, 10, 2);
        return $file;
    }
   public function ubahStatus()
{
    require_once '../app/Models/Siswa.php';
    require_once '../app/Models/Alumni.php';
    require_once '../app/Models/OrangTua.php'; // Tambahkan ini

    $siswaModel = new Siswa();
    $alumniModel = new Alumni();
    $ortuModel = new OrangTua(); // Tambahkan ini

    $id = $_POST['id_siswa'];
    $status = $_POST['status'];

    // Ambil data siswa
    $siswa = $siswaModel->getById($id);
    $no_kk = $siswa['no_kk'];

    // Jika status = lulus, pindahkan ke tabel alumni
    if ($status === 'lulus' && $siswa) {
        $alumniData = [
            'id_siswa' => $siswa['id_siswa'],
            'nama_siswa' => $siswa['nama_siswa'],
            'angkatan' => $siswa['angkatan'] ?? date('Y'),
            'saldo' => $siswa['saldo'] ?? 0,
            'melanjutkan_ke' => $_POST['melanjutkan_ke'] ?? 'Belum Diisi'
        ];

        $alumniModel->insertFromSiswa($alumniData);
    }

    // Update status siswa
    $siswaModel->updateStatus($id, $status);

    // 🔁 Cek apakah masih ada anak aktif di KK yang sama
    $anakAktif = $ortuModel->getAnakByNoKK($no_kk, true); // true = hanya yang aktif

    if (empty($anakAktif)) {
        // Kalau tidak ada, nonaktifkan ortu
        $stmt = $ortuModel->aktifkanOrangtua($no_kk); // method ini bisa kamu ubah jadi support aktif/nonaktif
        $conn = (new Database())->getConnection();
        $conn->prepare("UPDATE orangtua SET status_ortu = 'nonaktif' WHERE no_kk = ?")->execute([$no_kk]);
    }

    header('Location: index.php?url=admin/siswa');
}


}
