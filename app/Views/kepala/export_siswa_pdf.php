<h2>Data Siswa Lengkap</h2>
<table border="1" cellpadding="5" cellspacing="0" width="100%">
<thead>
<tr>
  <th>No</th>
  <th>NISN</th>
  <th>Nama</th>
  <th>Jenis Kelamin</th>
  <th>Agama</th>
  <th>NIK</th>
  <th>Tempat, Tgl Lahir</th>
  <th>Alamat</th>
  <th>RT</th>
  <th>RW</th>
  <th>Dusun</th>
  <th>Kecamatan</th>
  <th>Kode Pos</th>
  <th>Jenis Tinggal</th>
  <th>Transportasi</th>
  <th>Anak Ke</th>
  <th>BB</th>
  <th>TB</th>
  <th>Jml Saudara</th>
  <th>Kelompok</th>
  <th>ID Guru</th>
  <th>No KK</th>
</tr>
</thead>
<tbody>
<?php $no = 1; foreach ($data as $d): ?>
<tr>
  <td><?= $no++ ?></td>
  <td><?= $d['nisn'] ?></td>
  <td><?= $d['nama_siswa'] ?></td>
  <td><?= $d['jenis_kelamin'] ?></td>
  <td><?= $d['agama'] ?></td>
  <td><?= $d['nik'] ?></td>
  <td><?= $d['tempat_lahir'] ?>, <?= $d['tgl_lahir'] ?></td>
  <td><?= $d['alamat'] ?></td>
  <td><?= $d['rt'] ?></td>
  <td><?= $d['rw'] ?></td>
  <td><?= $d['dusun'] ?></td>
  <td><?= $d['kecamatan'] ?></td>
  <td><?= $d['kode_pos'] ?></td>
  <td><?= $d['jenis_tinggal'] ?></td>
  <td><?= $d['alat_transportasi'] ?></td>
  <td><?= $d['anak_ke'] ?></td>
  <td><?= $d['berat_badan'] ?></td>
  <td><?= $d['tinggi_badan'] ?></td>
  <td><?= $d['jumlah_saudara'] ?></td>
  <td><?= $d['kelompok'] ?></td>
  <td><?= $d['id_guru'] ?></td>
  <td><?= $d['no_kk'] ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
