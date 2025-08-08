<?php include '../app/Views/template/header_ortu.php'; ?>
<?php include '../app/Views/template/sidebar_ortu.php'; ?>

<div class="p-6 min-h-screen flex flex-col bg-gray-100">
  <div class="flex justify-between items-center mb-6 md:flex-row flex-col">

    <h1 class="text-3xl font-bold mb-6">Detail Anak</h1>
    <a href="index.php?url=orangtua/dashboard" class="inline-block bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition">← Kembali ke Dashboard</a>
  </div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center justify-center mt-8 mb-6">
  <!-- Foto Anak -->
  <div class="flex justify-center">
    <?php if (!empty($siswa['foto']) && file_exists("../public/uploads/" . $siswa['foto'])) : ?>
      <img src="../public/uploads/<?= $siswa['foto']; ?>" width="140px" height="140px" class="object-cover rounded-xl border border-black shadow-lg">
    <?php else : ?>
      <div class="w-28 h-28 bg-blue-100 text-blue-700 flex items-center justify-center rounded-lg font-bold text-3xl">
        <?= strtoupper(substr($siswa['nama_siswa'], 0, 1)); ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- QR Code -->
  <div class="flex flex-col items-center p-4">
    <h3 class="text-lg font-semibold mb-2">QR Code</h3>
    <?php
    $qrPath = "uploads/qrcode/" . $siswa['nisn'] . ".png";
    if (!empty($siswa['nisn']) && file_exists("../public/" . $qrPath)) : ?>
      <img src="../public/<?= $qrPath; ?>" width="140px" height="140px" class="w-28 h-28 mb-2 border rounded-lg shadow-lg">
      <a href="../public/<?= $qrPath; ?>" download class="inline-block bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">Unduh QR</a>
    <?php else : ?>
      <p class="text-gray-500">QR Code belum tersedia</p>
    <?php endif; ?>
  </div>
</div>
<hr class="my-6 p-2 border-gray-600">
  <h2 class="text-center">Data Siswa <strong><?= $siswa['nama_siswa']; ?></strong></h2>
  <h1 class="text-center p-6">Siswa Sudah <span class="bg-blue-500 p-2 rounded-lg shadow-md uppercase font-bold text-xl"><?= $siswa['status']; ?></span> </h1>
  <div class="grid grid-cols-2 md:grid-cols-2 gap-6 mb-2 mt-4 p-10">
  <div>
    <div class="mb-3">
      <label class="font-bold block">Nama Siswa:</label>
      <input type="text" value="<?= $siswa['nama_siswa']; ?>" class="border p-2 w-full rounded-lg border-gray-600" readonly>
    </div>
    <div class="mb-3">
      <label class="font-bold block">NISN:</label>
      <input type="text" value="<?= $siswa['nisn']; ?>" class="border p-2 w-full rounded-lg border-gray-600" readonly>
    </div>
    <div class="mb-3">
      <label class="font-bold block">Kelompok:</label>
      <input type="text" value="<?= $siswa['kelompok']; ?>" class="border p-2 w-full rounded-lg border-gray-600" readonly>
    </div>
    <div class="mb-3">
      <label class="font-bold block">Jenis Kelamin:</label>
      <input type="text" value="<?= $siswa['jenis_kelamin']; ?>" class="border p-2 w-full rounded-lg border-gray-600" readonly>
    </div>
    <div class="mb-3">
      <label class="font-bold block">Agama:</label>
      <input type="text" value="<?= $siswa['agama']; ?>" class="border p-2 w-full rounded-lg border-gray-600" readonly>
    </div>
     <div class="mb-3">
      <label class="font-bold block">NIK:</label>
      <input type="text" value="<?= $siswa['nik']; ?>" class="border p-2 w-full rounded-lg border-gray-600" readonly>
    </div>
  </div>
  <div>
    <div class="mb-3">
      <label class="font-bold block">Tempat Lahir:</label>
      <input type="text" value="<?= $siswa['tempat_lahir']; ?>" class="border p-2 w-full rounded-lg border-gray-600" readonly>
    </div>
    <div class="mb-3">
      <label class="font-bold block">Alamat:</label>
      <input type="text" value="<?= $siswa['alamat']; ?>" class="border p-2 w-full rounded-lg border-gray-600" readonly>
    </div>
    <div class="mb-3">
      <label class="font-bold block">RT / RW:</label>
      <input type="text" value="<?= $siswa['rt']; ?> / <?= $siswa['rw']; ?>" class="border p-2 w-full rounded-lg border-gray-600" readonly>
    </div>
    <div class="mb-3">
      <label class="font-bold block">Dusun:</label>
      <input type="text" value="<?= $siswa['dusun']; ?>" class="border p-2 w-full rounded-lg border-gray-600" readonly>
    </div>
    <div class="mb-3">
      <label class="font-bold block">Kecamatan:</label>
      <input type="text" value="<?= $siswa['kecamatan']; ?>" class="border p-2 w-full rounded-lg border-gray-600" readonly>
    </div>
  </div>
</div>
    
</div>

<?php include '../app/Views/template/footer.php'; ?>