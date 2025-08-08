<?php
require_once '../app/Models/Bendahara.php';

class BendaharaController
{
     private function cekBendahara()
    {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'bendahara') {
            header("Location: ../public/login.php");
            exit;
        }
    }

    public function dashboard()
{
 
    $this->cekBendahara();

    $db = new Database();
    $conn = $db->getConnection();

    require_once '../app/Models/Pengeluaran.php';
    $pengeluaranModel = new Pengeluaran();

    // Jumlah Siswa
    $stmt = $conn->query("SELECT COUNT(*) FROM siswa");
    $jumlah_siswa = $stmt->fetchColumn() ?? 0;

    // Total Tabungan
    $stmt = $conn->query("SELECT SUM(saldo) FROM tabungan");
    $total_tabungan = $stmt->fetchColumn() ?? 0;

    // Total Pengeluaran Disetujui via Model
    $total_pengeluaran = $pengeluaranModel->getTotal();

    // Total Pemasukan (Setoran)
    $stmt = $conn->query("SELECT SUM(jumlah) FROM tabungan WHERE jenis_transaksi = 'Setor'");
    $total_pemasukan = $stmt->fetchColumn() ?? 0;

    // Total Transaksi Tabungan (Setor + Tarik)
    $stmt = $conn->query("SELECT COUNT(*) FROM tabungan");
    $total_transaksi = $stmt->fetchColumn() ?? 0;

    // Total Setor & Tarik
    $stmt = $conn->query("SELECT SUM(jumlah) FROM tabungan WHERE jenis_transaksi = 'Setor'");
    $total_setor = $stmt->fetchColumn() ?? 0;

    $stmt = $conn->query("SELECT SUM(jumlah) FROM tabungan WHERE jenis_transaksi = 'Tarik'");
    $total_tarik = $stmt->fetchColumn() ?? 0;

    require '../app/Views/bendahara/dashboard.php';
}

     public function profile()
    {
   
    $this->cekBendahara();

    $db = new Database();
    $conn = $db->getConnection();

    $stmt = $conn->prepare("SELECT * FROM bendahara WHERE username = ?");
    $stmt->execute([$_SESSION['username']]);
    $bendahara = $stmt->fetch(PDO::FETCH_ASSOC);

    require_once '../app/Views/bendahara/profile.php';
    }
  public function updateProfile()
{
  
    $this->cekBendahara();

    $db = new Database();
    $conn = $db->getConnection();

    $username = $_SESSION['username'];

    // Ambil data lama
    $stmt = $conn->prepare("SELECT * FROM bendahara WHERE username = ?");
    $stmt->execute([$username]);
    $bendahara = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$bendahara) {
        echo "Data Bendahara tidak ditemukan.";
        exit;
    }

    // Ambil input dari form
    $nama     = $_POST['nama_bendahara'];
    $userbaru = $_POST['username'];
    $email    = $_POST['email'];

    // Default pakai password lama
    $password = $bendahara['password'];

    // Jika password baru diisi → hash dan simpan
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    }

    // Avatar handling
    $avatarName = $bendahara['avatar'];
    if (!empty($_FILES['avatar']['name'])) {
        $uploadDir = '../public/uploads/';
        $avatarTmp = $_FILES['avatar']['tmp_name'];
        $avatarNew = time() . '_' . $_FILES['avatar']['name'];

        if (move_uploaded_file($avatarTmp, $uploadDir . $avatarNew)) {
            // Hapus avatar lama kalau perlu
            if ($avatarName && file_exists($uploadDir . $avatarName)) {
                unlink($uploadDir . $avatarName);
            }
            $avatarName = $avatarNew;
        }
    }

    // Update ke DB
    $stmt = $conn->prepare("UPDATE bendahara SET nama_bendahara = ?, username = ?, email = ?, password = ?, avatar = ? WHERE username = ?");
    $stmt->execute([$nama, $userbaru, $email, $password, $avatarName, $username]);

    // Update session jika username diganti
    $_SESSION['username'] = $userbaru;

    // Redirect kembali ke profil
    header("Location: index.php?url=bendahara/dashboard");
}
    public function index()
    {
        $model = new Bendahara();
        $data = $model->getAll();
        require_once '../app/Views/admin/bendahara/index.php';
    }

    public function create()
    {
        include '../app/Views/admin/bendahara/create.php';
    }

    public function simpan()
    {
        $model = new Bendahara();

        // Upload avatar
        $avatarName = null;
        if (!empty($_FILES['avatar']['name'])) {
            $avatarName = time() . '_' . $_FILES['avatar']['name'];
            move_uploaded_file($_FILES['avatar']['tmp_name'], '../public/uploads/' . $avatarName);
        }

        $data = [
            'nama_bendahara' => $_POST['nama_bendahara'],
            'username'       => $_POST['username'],
            'password'       => $_POST['password'],
            'email'          => $_POST['email'],
            'avatar'         => $avatarName
        ];

        $model->insert($data);
        header("Location: index.php?url=admin/bendahara");
    }

    public function edit()
    {
        $id = $_GET['id'];
        $model = new Bendahara();
        $data = $model->getById($id);
        include '../app/Views/admin/bendahara/edit.php';
    }

    public function update()
    {
        $id = $_POST['id_bendahara'];
        $model = new Bendahara();

        // Upload avatar jika ada
        $avatarName = $_POST['old_avatar'];
        if (!empty($_FILES['avatar']['name'])) {
            $avatarName = time() . '_' . $_FILES['avatar']['name'];
            move_uploaded_file($_FILES['avatar']['tmp_name'], '../public/uploads/' . $avatarName);
        }

        $data = [
            'nama_bendahara' => $_POST['nama_bendahara'],
            'username'       => $_POST['username'],
            'password'       => $_POST['password'],
            'email'          => $_POST['email'],
            'avatar'         => $avatarName
        ];

        $model->update($id, $data);
        header("Location: index.php?url=admin/bendahara");
    }

    public function delete()
    {
        $id = $_GET['id'];
        $model = new Bendahara();
        $model->delete($id);
        header("Location: index.php?url=admin/bendahara");
    }
}
