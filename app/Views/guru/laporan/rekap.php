<?php include '../app/Views/template/header_guru.php'; ?>
<?php include '../app/Views/template/sidebar_guru.php'; ?>

<div class="min-h-screen ml-64 p-6">
    <h2 class="text-2xl font-bold mb-4">Rekap Absensi Siswa Kelompok <?= $_SESSION['kelompok']; ?></h2>
    <form method="GET" action="index.php" class="mb-4 flex space-x-2 items-center">
        <input type="hidden" name="url" value="guru/rekap-absensi">
        <input type="text" name="cari" placeholder="Cari NISN / Nama siswa..." value="<?= isset($_GET['cari']) ? $_GET['cari'] : ''; ?>" class="border p-2" />
        <button type="submit" class="bg-blue-600 text-white px-3 py-2 rounded">Cari</button>
        <a href="index.php?url=guru/rekap-absensi" class="bg-gray-500 text-white px-3 py-2 rounded">Reset</a>
    </form>
<div class="flex space-x-2 mb-4">
    <a href="index.php?url=guru/export-rekap-excel" class="bg-green-600 text-white px-3 py-2 rounded hover:bg-green-700">Export Excel</a>
    <a href="index.php?url=guru/export-rekap-pdf" class="bg-red-600 text-white px-3 py-2 rounded hover:bg-red-700">Export PDF</a>
</div>

    <table class="table-auto border-collapse border border-gray-300 w-full text-left">
        <thead>
            <tr class="bg-gray-200">
                <th class="border px-4 py-2">No</th>
                <th class="border px-4 py-2">NISN</th>
                <th class="border px-4 py-2">Nama</th>
                <th class="border px-4 py-2">Jenis Kelamin</th>
                <th class="border px-4 py-2">Hadir</th>
                <th class="border px-4 py-2">Sakit</th>
                <th class="border px-4 py-2">Izin</th>
                <th class="border px-4 py-2">Alpa</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($data)) : ?>
                <?php $no = 1;
                foreach ($data as $siswa) : ?>
                    <tr>
                        <td class="border px-4 py-2"><?= $no++; ?></td>
                        <td class="border px-4 py-2"><?= $siswa['nisn']; ?></td>
                        <td class="border px-4 py-2">
                            <a href="index.php?url=guru/laporan/absensi-detail&id=<?= $siswa['id_siswa']; ?>" class="text-blue-600 hover:underline">
                                <?= $siswa['nama_siswa']; ?>
                            </a>
                        </td>
                        <td class="border px-4 py-2"><?= $siswa['jenis_kelamin']; ?></td>
                        <td class="border px-4 py-2"><?= $siswa['hadir']; ?></td>
                        <td class="border px-4 py-2"><?= $siswa['sakit']; ?></td>
                        <td class="border px-4 py-2"><?= $siswa['izin']; ?></td>
                        <td class="border px-4 py-2"><?= $siswa['alpa']; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="8" class="border px-4 py-4 text-center text-gray-500">Tidak ada data.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="index.php?url=guru/dashboard" class="mt-6 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">← Kembali</a>
</div>
<?php include '../app/Views/template/footer_guru.php'; ?>