<?php
require_once '../app/Models/Tabungan.php';
require_once '../app/Models/Siswa.php';

class TabunganController
{
    public function kelolaTabungan()
    {
        $tabungan = new Tabungan();

        $keyword = isset($_GET['cari']) ? $_GET['cari'] : null;

        $data = $tabungan->getTransaksiTerakhir($keyword);
        $rekapSaldo = $tabungan->getRekapSaldo();

        include '../app/Views/bendahara/kelola_tabungan.php';
    }

    public function tambahTabungan()
    {
        $siswa = (new Siswa())->getAll();
        $formTitle = "Tambah Tabungan";
        $formAction = "index.php?url=bendahara/simpan_tabungan";
        include '../app/Views/bendahara/tabungan/tambah_tabungan.php';
    }

    public function simpanTabungan()
    {
        $model = new Tabungan();
        $saldo = $this->getSaldoTerakhir($_POST['id_siswa']);

        if ($_POST['jenis_transaksi'] == 'Tarik' && $_POST['jumlah'] > $saldo) {
            echo "<script>alert('Saldo siswa tidak mencukupi untuk penarikan');history.back();</script>";
            exit;
        }

        $saldoBaru = ($_POST['jenis_transaksi'] == 'Setor')
            ? ($saldo + $_POST['jumlah'])
            : ($saldo - $_POST['jumlah']);

        $data = [
            'id_siswa' => $_POST['id_siswa'],
            'tanggal'  => date('Y-m-d'),
            'jenis_transaksi' => $_POST['jenis_transaksi'],
            'jumlah'   => $_POST['jumlah'],
            'saldo'    => $saldoBaru,
            'keterangan' => $_POST['keterangan']
        ];
        $model->insert($data);
        header("Location: index.php?url=bendahara/kelola_tabungan");
    }


    public function editTabungan()
    {
        $id = $_GET['id'];
        $model = new Tabungan();
        $tabungan = $model->getById($id);
        $siswa = (new Siswa())->getAll();

        include '../app/Views/bendahara/tabungan/edit_tabungan.php';
    }


    public function updateTabungan()
    {
        $id = $_GET['id'];
        $model = new Tabungan();

        $dataLama = $model->getById($id);
        if (!$dataLama) {
            echo "<script>alert('Data tabungan tidak ditemukan');history.back();</script>";
            exit;
        }

        // Ambil semua transaksi sebelum transaksi yang sedang diedit
        $saldoSebelum = $model->getSaldoSebelumId($dataLama['id_siswa'], $id);

        // Hitung ulang saldo berdasarkan jenis_transaksi baru
        if ($_POST['jenis_transaksi'] == 'Tarik' && $_POST['jumlah'] > $saldoSebelum) {
            echo "<script>alert('Saldo siswa tidak mencukupi untuk penarikan');history.back();</script>";
            exit;
        }

        $saldoBaru = ($_POST['jenis_transaksi'] == 'Setor')
            ? ($saldoSebelum + $_POST['jumlah'])
            : ($saldoSebelum - $_POST['jumlah']);

        // Update data transaksi ini
        $data = [
            'id_siswa'        => $_POST['id_siswa'],
            'tanggal'         => $dataLama['tanggal'],
            'jenis_transaksi' => $_POST['jenis_transaksi'],
            'jumlah'          => $_POST['jumlah'],
            'saldo'           => $saldoBaru,
            'keterangan'      => $_POST['keterangan']
        ];

        $model->update($id, $data);

        // Perbarui ulang saldo semua transaksi setelah transaksi ini (jika ada)
        $model->recalculateSaldoSetelah($id, $_POST['id_siswa']);

        header("Location: index.php?url=bendahara/kelola_tabungan");
    }
    public function hapusTabungan()
    {
        $id = $_GET['id'];
        (new Tabungan())->delete($id);
        header("Location: index.php?url=bendahara/kelola_tabungan");
    }

    private function getSaldoTerakhir($id_siswa)
    {
        $model = new Tabungan();
        $data = $model->getSaldoTerakhir($id_siswa);
        return $data ? $data['saldo'] : 0;
    }
    public function laporanTabungan()
    {
        $tabungan = new Tabungan();
        $rekapSaldo = $tabungan->getRekapSaldo();
        $totalSaldo = $tabungan->getTotalSaldo();

        include '../app/Views/bendahara/laporan_tabungan.php';
    }
    public function edit_detail_tabungan()
    {
        $id = $_GET['id'];
        $model = new Tabungan();
        $tabungan = $model->getById($id);

        if (!$tabungan) {
            echo "<script>alert('Data tidak ditemukan');window.location='index.php?url=bendahara/kelola_tabungan';</script>";
            exit;
        }

        include '../app/Views/bendahara/tabungan/edit_detail_tabungan.php';
    }

    public function updateDetailTabungan()
    {
        $id = $_POST['id_tabungan'];
        $model = new Tabungan();

        $dataLama = $model->getById($id);
        if (!$dataLama) {
            echo "<script>alert('Data tabungan tidak ditemukan');history.back();</script>";
            exit;
        }

        // Ambil saldo sebelum transaksi ini
        $saldoSebelum = $model->getSaldoSebelumId($dataLama['id_siswa'], $id);

        if ($_POST['jenis_transaksi'] == 'Tarik' && $_POST['jumlah'] > $saldoSebelum) {
            echo "<script>alert('Saldo siswa tidak mencukupi untuk penarikan');history.back();</script>";
            exit;
        }

        $saldoBaru = ($_POST['jenis_transaksi'] == 'Setor')
            ? ($saldoSebelum + $_POST['jumlah'])
            : ($saldoSebelum - $_POST['jumlah']);

        $data = [
            'id_siswa'        => $_POST['id_siswa'],
            'tanggal'         => $_POST['tanggal'],
            'jenis_transaksi' => $_POST['jenis_transaksi'],
            'jumlah'          => $_POST['jumlah'],
            'saldo'           => $saldoBaru,
            'keterangan'      => $_POST['keterangan']
        ];

        $model->update($id, $data);
        $model->recalculateSaldoSetelah($id, $_POST['id_siswa']);
        $id_siswa = $_POST['id_siswa'];

        // Redirect ke halaman detail tabungan siswa
        echo "<script>alert('Data berhasil diupdate');window.location='index.php?url=bendahara/tabungan/detail_tabungan&id_siswa=$id_siswa';</script>";

        exit;
    }
    public function detailTabungan()
    {
        $id_siswa = $_GET['id_siswa'];
        $model = new Tabungan();

        $transaksi = $model->getBySiswa($id_siswa);
        $siswa = (new Siswa())->getById($id_siswa);

        include '../app/Views/bendahara/tabungan/detail_tabungan.php';
    }
    // ✅ Menu Tarik Tabungan
    public function tarikTabungan()
    {
        $id_siswa = $_GET['id_siswa'];
        $model = new Tabungan();

        $siswa = (new Siswa())->getById($id_siswa);
        $saldoSekarang = $this->getSaldoTerakhir($id_siswa);

        include '../app/Views/bendahara/tabungan/tarik_tabungan.php';
    }

    // ✅ Proses Simpan Tarik Tabungan
    public function simpanTarikTabungan()
    {
        $model = new Tabungan();
        $id_siswa = $_POST['id_siswa'];
        $saldo = $this->getSaldoTerakhir($id_siswa);
        $jumlah = $_POST['jumlah'];

        if ($jumlah > $saldo) {
            echo "<script>alert('Saldo tidak mencukupi!');history.back();</script>";
            exit;
        }

        $saldoBaru = $saldo - $jumlah;

        $data = [
            'id_siswa' => $id_siswa,
            'tanggal'  => date('Y-m-d'),
            'jenis_transaksi' => 'Tarik',
            'jumlah'   => $jumlah,
            'saldo'    => $saldoBaru,
            'keterangan' => $_POST['keterangan']
        ];

        $model->insert($data);
        header("Location: index.php?url=bendahara/tabungan/detail_tabungan&id_siswa=$id_siswa");
    }
    public function laporanTabunganAdmin()
    {
        $tabungan = new Tabungan();
        $rekapSaldo = $tabungan->getRekapSaldo();  // semua siswa, bukan per kelompok
        $totalSaldo = $tabungan->getTotalSaldo();

        include '../app/Views/admin/laporan_tabungan.php';
    }
    public function laporanKetertarikanTabungan() {
    $tabungan = new Tabungan();
    $persentase = $tabungan->getPersentaseMenabungPerAngkatan();

    include '../app/Views/bendahara/laporan_ketertarikan_tabungan.php';
}

}
