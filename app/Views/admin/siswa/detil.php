<?php include '../app/Views/template/header.php'; ?>
<?php include '../app/Views/template/sidebar_admin.php'; ?>

<div class="pt-20 ml-64 p-6">
  <h2 class="text-2xl font-bold mb-4">Detail Siswa <?= $data['nama_siswa']; ?> </h2>
    <a href="index.php?url=admin/siswa" class="mt-2 inline-block bg-blue-600 text-white px-4 py-2 rounded">&laquo; Kembali</a>

  <div class="flex mb-8 justify-center">
    <img src="<?= !empty($data['foto']) ? '../public/uploads/' . $data['foto'] : '../public/uploads/default-avatar.png'; ?>"
      alt="Foto Siswa" class="w-40 h-42 object-cover rounded-xl border border-gray-800 shadow-2xl">
  </div>
  <hr class="h-1 mb-8 bg-gray-800 w-full">

  <div class="grid grid-cols-3 gap-12">
    <div class="bg-blue-300 pt-4 rounded-lg shadow-xl pr-4 pl-4 transition-all hover:bg-blue-400 hover:shadow-2xl hover:scale-105">
      <h3 class="text-lg font-semibold text-center mb-6">Informasi Siswa🧑🏻‍🎓</h3>
      <div class="grid grid-cols-2 gap-4">
        <div class="">
          <p class="mb-1"><strong>NISN:</strong> <?= $data['nisn']; ?></p>
          <p class="mb-1"><strong>NIK:</strong> <?= $data['nik']; ?></p>
          <p class="mb-1"><strong>Nama:</strong> <?= $data['nama_siswa']; ?></p>
          <p class="mb-1"><strong>Angkatan:</strong> <?= $data['angkatan']; ?></p>
          <p class="mb-1"><strong>Status:</strong> <?= $data['status']; ?></p>
          <p class="mb-1"><strong>Jenis Kelamin:</strong> <?= $data['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></p>
          <p class="mb-1"><strong>Agama:</strong> <?= $data['agama']; ?></p>
        </div>
        <div>
          <p class="mb-1"><strong>Tempat Lahir:</strong> <?= $data['tempat_lahir']; ?></p>
          <p class="mb-1"><strong>Tanggal Lahir:</strong> <?= $data['tgl_lahir']; ?></p>
          <p class="mb-1"><strong>Kelompok:</strong> <?= $data['kelompok']; ?></p>
          <p class="mb-1"><strong>Berat Badan:</strong> <?= $data['berat_badan']; ?> kg</p>
          <p class="mb-1"><strong>Tinggi Badan:</strong> <?= $data['tinggi_badan']; ?> cm</p>
        </div>
      </div>

    </div>
    <div class="bg-green-300 pt-4 rounded-lg shadow-xl pr-4 pl-4 transition-all hover:bg-green-400 hover:shadow-2xl hover:scale-105">
      <h3 class="text-lg font-semibold mb-6 text-center">Alamat📌</h3>
      <p class="mb-1"><strong>Alamat:</strong> <?= $data['alamat']; ?></p>
      <p class="mb-1"><strong>RT/RW:</strong> <?= $data['rt']; ?> / <?= $data['rw']; ?></p>
      <p class="mb-1"><strong>Dusun:</strong> <?= $data['dusun']; ?></p>
      <p class="mb-1"><strong>Kecamatan:</strong> <?= $data['kecamatan']; ?></p>
      <p class="mb-1"><strong>Kode Pos:</strong> <?= $data['kode_pos']; ?></p>
    </div>
    <div class="bg-lime-300 pt-4 rounded-lg shadow-xl pr-4 pl-4 transition-all hover:bg-lime-400 hover:shadow-2xl hover:scale-105">
      <h3 class="text-lg font-semibold mb-6 text-center">Keluarga🧑🏼‍🧑‍🧒</h3>
      <div class="grid grid-cols-2 gap-12 pl-4 pr-4 mb-12">
        <div>
          <p class="mb-1"><strong>Jumlah Saudara:</strong> <?= $data['jumlah_saudara']; ?></p>
          <p class="mb-1"><strong>Jenis Tinggal:</strong> <?= $data['jenis_tinggal']; ?></p>
          <p class="mb-1"><strong>Alat Transportasi:</strong> <?= $data['alat_transportasi']; ?></p>
          <p class="mb-1"><strong>Anak ke-:</strong> <?= $data['anak_ke']; ?></p>
          <p class="mb-1"><strong>Nama Orang Tua:</strong> <?= $data['nama_ortu']; ?></p>
        </div>
        <div>
          <p class="mb-1"><strong>No KK:</strong> <?= $data['no_kk']; ?></p>
          <p class="mb-1"><strong>NIK Orang Tua:</strong> <?= $data['nik']; ?></p>
        </div>
      </div>


    </div>
    <div class="col-start-2 pb-12 bg-red-300 flex flex-col justify-center items-center pt-4 rounded-lg shadow-xl pr-4 pl-4 transition-all hover:bg-red-400 hover:shadow-2xl hover:scale-105">
      <p class="mb-1"><strong>QR Code:</strong></p>
      <img src="<?= $data['qr_code']; ?>" class="w-32 mb-2 rounded-xl" alt="QR Code Siswa">
      <a href="<?= $data['qr_code']; ?>" download class="inline-block bg-green-600 text-white px-3 py-1 rounded">
        Unduh QR
      </a>
    </div>
  </div>
</div>
<?php include '../app/Views/template/footer.php'; ?>