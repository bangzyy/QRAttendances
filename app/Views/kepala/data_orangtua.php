<?php include '../app/Views/template/header_kepala.php'; ?>
<?php include '../app/Views/template/sidebar_kepala.php'; ?>

<div class="min-h-screen ml-64 p-6">
  <h2 class="text-2xl font-bold mb-4">Data Orang Tua</h2>

  <div class="mb-4 flex gap-2">
    <a href="index.php?url=kepala/exportOrangTuaPDF" class="px-4 py-1 bg-red-500 text-white rounded">📄 Export PDF</a>
    <a href="index.php?url=kepala/exportOrangTuaExcel" class="px-4 py-1 bg-green-500 text-white rounded">📊 Export Excel</a>
  </div>

  <form method="get" class="mb-4 flex gap-2">
    <input type="hidden" name="url" value="kepala/dataOrangTua">
    <input type="text" name="cari" placeholder="Cari nama orang tua, no KK, atau username..." value="<?= $_GET['cari'] ?? '' ?>" class="border rounded p-1">
    <button type="submit" class="px-4 py-1 bg-blue-500 text-white rounded">Cari</button>
  </form>

  <table class="w-full text-sm border">
    <thead>
      <tr class="bg-gray-100">
        <th class="border p-2">No</th>
        <th class="border p-2">Nama Orang Tua</th>
        <th class="border p-2">No KK</th>
        <th class="border p-2">NIK</th>
        <th class="border p-2">Tahun Lahir</th>
        <th class="border p-2">Pekerjaan</th>
        <th class="border p-2">Jumlah Anak</th>
        <th class="border p-2">Nama Anak</th>
      </tr>
    </thead>
    <tbody>
      <?php 
      require_once '../app/Models/OrangTua.php';
      $ortuModel = new OrangTua();
      $no = 1;
      foreach($data as $d): 
        $jumlah_anak = $ortuModel->cekAnak($d['no_kk']);
        $anakList = $ortuModel->getAnakByNoKK($d['no_kk']);
        $listAnak = '';
        foreach($anakList as $anak){
            $listAnak .= $anak['nama_siswa'].' ('.$anak['nisn'].'), ';
        }
      ?>
        <tr>
          <td class="border p-2"><?= $no++ ?></td>
          <td class="border p-2"><?= $d['nama_ortu'] ?></td>
          <td class="border p-2"><?= $d['no_kk'] ?></td>
          <td class="border p-2"><?= $d['nik'] ?></td>
          <td class="border p-2"><?= $d['tahun_lahir'] ?></td>
          <td class="border p-2"><?= $d['pekerjaan'] ?></td>
          <td class="border p-2"><?= $jumlah_anak ?></td>
          <td class="border p-2"><?= !empty($listAnak) ? rtrim($listAnak, ', ') : '<span class="text-gray-400 italic">Belum ada</span>' ?></td>
        </tr>
      <?php endforeach ?>
    </tbody>
  </table>

</div>

<?php include '../app/Views/template/footer.php'; ?>
