<?php include '../app/Views/template/header_kepala.php'; ?>
<?php include '../app/Views/template/sidebar_kepala.php'; ?>

<div class="min-h-screen ml-64 p-6">
  <h2 class="text-2xl font-bold mb-4">Data Siswa</h2>
<div class="flex gap-2 mb-4">
  <a href="index.php?url=kepala/exportSiswaPDF" class="px-4 py-1 bg-red-600 text-white rounded">Export PDF</a>
  <a href="index.php?url=kepala/exportSiswaExcel" class="px-4 py-1 bg-green-600 text-white rounded">Export Excel</a>
</div>

  <form method="get" class="mb-4 flex gap-2">
    <input type="hidden" name="url" value="kepala/dataSiswa">
    <input type="text" name="cari" placeholder="Cari nama siswa..." value="<?= $_GET['cari'] ?? '' ?>" class="border rounded p-1">
    <select name="kelompok" class="border rounded p-1">
      <option value="">Semua Kelompok</option>
      <option value="A" <?= ($_GET['kelompok'] ?? '') == 'A' ? 'selected' : '' ?>>Kelompok A</option>
      <option value="B" <?= ($_GET['kelompok'] ?? '') == 'B' ? 'selected' : '' ?>>Kelompok B</option>
    </select>
    <select name="jenis_kelamin" class="border rounded p-1">
      <option value="">Semua Gender</option>
      <option value="L" <?= ($_GET['jenis_kelamin'] ?? '') == 'L' ? 'selected' : '' ?>>Laki-laki</option>
      <option value="P" <?= ($_GET['jenis_kelamin'] ?? '') == 'P' ? 'selected' : '' ?>>Perempuan</option>
    </select>
    <button type="submit" class="px-4 py-1 bg-blue-500 text-white rounded">Cari</button>
  </form>

  <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <?php foreach($data as $row): ?>
      <div class="border rounded shadow p-2 text-center">
        <img src="../public/uploads/<?= $row['foto'] ?>" class="w-24 h-24 object-cover mx-auto rounded-full mb-2">
        <div class="font-bold"><?= $row['nama_siswa'] ?></div>
        <div class="text-sm text-gray-600">NISN: <?= $row['nisn'] ?></div>
        <a href="index.php?url=kepala/detailSiswa&id=<?= $row['id_siswa'] ?>"
           class="inline-block mt-2 px-3 py-1 bg-blue-500 text-white text-xs rounded">Detail</a>
      </div>
    <?php endforeach ?>
  </div>

</div>

<?php include '../app/Views/template/footer.php'; ?>
