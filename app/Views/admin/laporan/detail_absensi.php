<?php include '../app/Views/template/header.php'; ?>
<?php include '../app/Views/template/sidebar_admin.php'; ?>

<div class="ml-64 p-6 min-h-screen bg-gray-50 pt-16">
    <div class="bg-white p-6 rounded shadow-md">
        <h2 class="text-2xl font-bold mb-4">Detail Absensi: <?= $siswa['nama_siswa']; ?> (<?= $siswa['nisn']; ?>)</h2>

        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <a href="index.php?url=admin/export-semua-absensi&id_siswa=<?= $siswa['id_siswa'] ?>"
               class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Unduh Excel Siswa Ini
            </a>
        </div>

        <!-- Filter Form -->
        <form method="get" class="mb-6 flex flex-wrap items-center gap-4">
            <input type="hidden" name="url" value="admin/laporan/detail-absensi">
            <input type="hidden" name="id_siswa" value="<?= $siswa['id_siswa']; ?>">

            <div class="flex items-center gap-2">
                <label class="font-medium">Urutkan:</label>
                <select name="sort" onchange="this.form.submit()" class="border rounded p-2">
                    <option value="asc" <?= $sort == 'asc' ? 'selected' : ''; ?>>Terlama</option>
                    <option value="desc" <?= $sort == 'desc' ? 'selected' : ''; ?>>Terbaru</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <label class="font-medium">Range:</label>
                <select name="range" onchange="this.form.submit()" class="border rounded p-2">
                    <option value="all" <?= $range == 'all' ? 'selected' : ''; ?>>Semua</option>
                    <option value="harian" <?= $range == 'harian' ? 'selected' : ''; ?>>Per Tanggal</option>
                    <option value="mingguan" <?= $range == 'mingguan' ? 'selected' : ''; ?>>Per Minggu</option>
                    <option value="bulanan" <?= $range == 'bulanan' ? 'selected' : ''; ?>>Per Bulan</option>
                </select>
            </div>

            <input type="date" name="start_date" value="<?= $_GET['start_date'] ?? ''; ?>" class="border rounded p-2">
            <input type="date" name="end_date" value="<?= $_GET['end_date'] ?? ''; ?>" class="border rounded p-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Terapkan</button>
        </form>

        <!-- Tabel Absensi -->
        <div class="overflow-x-auto">
            <table class="w-full border border-collapse text-sm">
                <thead class="bg-blue-100">
                    <tr>
                        <th class="border px-4 py-2">Tanggal</th>
                        <th class="border px-4 py-2">Jam</th>
                        <th class="border px-4 py-2">Status</th>
                        <th class="border px-4 py-2">Keterlambatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dataAbsensi as $absensi) : ?>
                    <tr class="hover:bg-gray-50">
                        <td class="border px-4 py-2"><?= $absensi['tanggal']; ?></td>
                        <td class="border px-4 py-2"><?= $absensi['jam']; ?></td>
                        <td class="border px-4 py-2"><?= $absensi['status']; ?></td>
                        <td class="border px-4 py-2"><?= $absensi['keterlambatan']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Rekap -->
        <div class="mt-6 p-6 bg-gray-200 max-w-lg rounded">
            <h4 class="font-semibold mb-2">Rekap Kehadiran:</h4>
            <ul class="p-4 text-sm mb-3">
                <li><strong class="text-green-500 font-bold p-6">Hadir: </strong> <?= $rekap['Hadir']; ?> kali</li>
                <li><strong class="text-yellow-500 font-bold p-6">Sakit: </strong> <?= $rekap['Sakit']; ?> kali</li>
                <li><strong class="text-gold-500 font-bold p-6">Izin: </strong> <?= $rekap['Izin']; ?> kali</li>
                <li><strong class="text-red-500 font-bold p-6">Alpa: </strong> <?= $rekap['Alpa']; ?> kali</li>
            </ul>
        </div>

        <a href="index.php?url=admin/laporan/laporan-absensi"
           class="inline-block mt-6 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Kembali ke Laporan Absensi
        </a>
    </div>
</div>

<?php include '../app/Views/template/footer.php'; ?>
