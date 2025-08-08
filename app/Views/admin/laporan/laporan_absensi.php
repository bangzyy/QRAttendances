<?php include '../app/Views/template/header.php'; ?>
<?php include '../app/Views/template/sidebar_admin.php'; ?>

<div class="min-h-screen pt-20 ml-64 p-6">
    <h2 class="text-2xl font-bold mb-4">Laporan Absensi Siswa</h2>

    <!-- Form Filter & Search -->
    <form method="GET" class="mb-4 flex gap-2">
        <input type="hidden" name="url" value="admin/laporan/laporan-absensi">

        <select name="kelompok" class="border p-2 rounded">
            <option value="">-- Semua Kelompok --</option>
            <option value="A" <?= (isset($_GET['kelompok']) && $_GET['kelompok'] == 'A') ? 'selected' : '' ?>>Kelompok A</option>
            <option value="B" <?= (isset($_GET['kelompok']) && $_GET['kelompok'] == 'B') ? 'selected' : '' ?>>Kelompok B</option>
        </select>

        <input type="text" name="cari" placeholder="Cari nama siswa..." value="<?= $_GET['cari'] ?? '' ?>" class="border p-2 rounded">

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Tampilkan</button>
    </form>
      <div class="mb-4 flex gap-2">
       <a href="index.php?url=admin/export-absensi" 
   class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
   Unduh Excel
</a>

    </div>

    <!-- Tabel Absensi -->
    <table class="table-auto w-full border border-gray-300">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-4 py-2">NISN</th>
                <th class="px-4 py-2">Nama Siswa</th>
                <th class="px-4 py-2">Kelompok</th>
                <th class="px-4 py-2">Total Hadir</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rekapAbsensi as $siswa) : ?>
            <tr>
                <td class="border px-4 py-2"><?= $siswa['nisn']; ?></td>
                <td class="border px-4 py-2">
                    <a href="index.php?url=admin/laporan/detail-absensi&id_siswa=<?= $siswa['id_siswa']; ?>" 
                       class="text-blue-600 hover:underline">
                       <?= $siswa['nama_siswa']; ?>
                    </a>
                </td>
                <td class="border px-4 py-2"><?= $siswa['kelompok']; ?></td>
                <td class="border px-4 py-2 text-center"><?= $siswa['total_hadir']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p class="mt-4 font-semibold">Total Kehadiran Keseluruhan: <?= $totalAbsensi['total']; ?> kali</p>
</div>
<?php include '../app/Views/template/footer.php'; ?>
