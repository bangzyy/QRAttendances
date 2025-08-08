<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../app/Models/Pemasukan.php';
require_once '../app/Models/Pengeluaran.php';

class PemasukkanController {
     public function index() {
    $pemasukanModel   = new Pemasukan();
    $pengeluaranModel = new Pengeluaran();

    $data = $pemasukanModel->getAll();

    // Hitung total realtime
    $totalPemasukan   = $pemasukanModel->getTotal();
    $totalPengeluaran = $pengeluaranModel->getTotal();
    $saldoAkhir       = $totalPemasukan - $totalPengeluaran;

    include '../app/Views/bendahara/rekap_pemasukan.php';
}


    public function tambah() {
        include '../app/Views/bendahara/pemasukan/tambah.php';
    }

    public function simpan() {
        $model = new Pemasukan();
        $data = [
            'tanggal' => $_POST['tanggal'],
            'jumlah' => $_POST['jumlah'],
            'sumber' => $_POST['sumber'],
            'keterangan' => $_POST['keterangan']
        ];
        $model->insert($data);
        header("Location: index.php?url=bendahara/rekap_pemasukan");
    }

    public function edit() {
        $id = $_GET['id'];
        $model = new Pemasukan();
        $pemasukan = $model->getById($id);
        include '../app/Views/bendahara/pemasukan/edit.php';
    }

    public function update() {
        $id = $_GET['id'];
        $model = new Pemasukan();
        $data = [
            'tanggal' => $_POST['tanggal'],
            'jumlah' => $_POST['jumlah'],
            'sumber' => $_POST['sumber'],
            'keterangan' => $_POST['keterangan']
        ];
        $model->update($id, $data);
        header("Location: index.php?url=bendahara/rekap_pemasukan");
    }

    public function hapus() {
        $id = $_GET['id'];
        $model = new Pemasukan();
        $model->delete($id);
        header("Location: index.php?url=bendahara/rekap_pemasukan");
    }
}
?>
