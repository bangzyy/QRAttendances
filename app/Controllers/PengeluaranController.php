<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../app/Models/Pengeluaran.php';
require_once '../app/Models/Pemasukan.php';

class PengeluaranController {

    public function rekapPengeluaran() {
        $pengeluaranModel = new Pengeluaran();
        $pemasukanModel   = new Pemasukan();

        $data = $pengeluaranModel->getAll();

        $totalPemasukan   = $pemasukanModel->getTotal();
        $totalPengeluaran = $pengeluaranModel->getTotal();
        $saldoAkhir       = $totalPemasukan - $totalPengeluaran;

        include '../app/Views/bendahara/rekap_pengeluaran.php';
    }

    public function tambahPengeluaran() {
        include '../app/Views/bendahara/pengeluaran/tambah.php';
    }

    public function simpanPengeluaran() {
        $model = new Pengeluaran();
        $data = [
            'tanggal'    => $_POST['tanggal'],
            'jumlah'     => $_POST['jumlah'],
            'keperluan'  => $_POST['keperluan'],
            'keterangan' => $_POST['keterangan'],
            'status'     => 'pending', // default status saat simpan
            'disetujui_oleh' => null
        ];
        $model->insert($data);
        header("Location: index.php?url=bendahara/rekap_pengeluaran");
    }

    public function editPengeluaran() {
        $id = $_GET['id'];
        $model = new Pengeluaran();
        $pengeluaran = $model->getById($id);

        if (!$pengeluaran) {
            echo "<script>alert('Data tidak ditemukan');history.back();</script>";
            exit;
        }

        include '../app/Views/bendahara/pengeluaran/edit.php';
    }

    public function updatePengeluaran() {
        $id = $_GET['id'];
        $model = new Pengeluaran();
        $data = [
            'tanggal'    => $_POST['tanggal'],
            'jumlah'     => $_POST['jumlah'],
            'keperluan'  => $_POST['keperluan'],
            'keterangan' => $_POST['keterangan']
            // status tetap mengikuti yg lama
        ];
        $model->update($id, $data);
        header("Location: index.php?url=bendahara/rekap_pengeluaran");
    }

    public function hapusPengeluaran() {
        $id = $_GET['id'];
        (new Pengeluaran())->delete($id);
        header("Location: index.php?url=bendahara/rekap_pengeluaran");
    }
}
?>
