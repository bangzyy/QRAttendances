<?php
require_once '../app/Models/OrangTua.php';
$ortuModel = new OrangTua();
?>

<h2>Data Orang Tua</h2>
<table border="1" cellpadding="5" cellspacing="0" width="100%">
  <thead>
    <tr>
      <th>No</th>
      <th>Nama Orang Tua</th>
      <th>No KK</th>
      <th>NIK</th>
      <th>Tahun Lahir</th>
      <th>Pekerjaan</th>
      <th>Jumlah Anak</th>
      <th>Nama Anak</th>
    </tr>
  </thead>
  <tbody>
    <?php $no=1; foreach($data as $d): 
      $jumlah_anak = $ortuModel->cekAnak($d['no_kk']);
      $anak = $ortuModel->getAnakByNoKK($d['no_kk']);
      $list_anak = '';
      foreach($anak as $a){
          $list_anak .= $a['nama_siswa'].' ('.$a['nisn'].'), ';
      }
    ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= $d['nama_ortu'] ?></td>
      <td><?= $d['no_kk'] ?></td>
      <td><?= $d['nik'] ?></td>
      <td><?= $d['tahun_lahir'] ?></td>
      <td><?= $d['pekerjaan'] ?></td>
      <td><?= $jumlah_anak ?></td>
      <td><?= rtrim($list_anak, ', ') ?></td>
    </tr>
    <?php endforeach ?>
  </tbody>
</table>
