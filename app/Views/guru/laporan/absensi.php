<?php include '../app/Views/template/header_guru.php'; ?>
<?php include '../app/Views/template/sidebar_guru.php'; ?>

<div class="min-h-screen ml-64 p-6">
    <h2 class="text-2xl font-bold mb-4">Laporan Absensi Siswa Hari Ini</h2>

    <!-- Form Filter -->
    <form method="GET" action="index.php" class="flex flex-wrap items-center space-x-2 mb-6">
        <input type="hidden" name="url" value="guru/laporan/absensi">

        <label>Tanggal:</label>
        <input type="date" name="tanggal" value="<?= isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d'); ?>" class="border p-2">

        <label>Jenis Kelamin:</label>
        <select name="jenis_kelamin" class="border p-2">
            <option value="">Semua</option>
            <option value="L" <?= (isset($_GET['jenis_kelamin']) && $_GET['jenis_kelamin'] == 'L') ? 'selected' : ''; ?>>Laki-Laki</option>
            <option value="P" <?= (isset($_GET['jenis_kelamin']) && $_GET['jenis_kelamin'] == 'P') ? 'selected' : ''; ?>>Perempuan</option>
        </select>

        <input type="text" name="cari" placeholder="Cari NISN / Nama..." value="<?= isset($_GET['cari']) ? $_GET['cari'] : ''; ?>" class="border p-2">

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Filter</button>
        <a href="index.php?url=guru/laporan-absensi" class="bg-gray-500 text-white px-4 py-2 rounded">Reset</a>
    </form>

    <table class="table-auto border-collapse border border-gray-300 w-full text-left">
        <thead>
            <tr class="bg-gray-200">
                <th class="border px-4 py-2">No</th>
                <th class="border px-4 py-2">Tanggal</th>
                <th class="border px-4 py-2">Jam</th>
                <th class="border px-4 py-2">NISN</th>
                <th class="border px-4 py-2">Nama Siswa</th>
                <th class="border px-4 py-2">Jenis Kelamin</th>
                <th class="border px-4 py-2">Status</th>
                <th class="border px-4 py-2">Keterlambatan</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (!empty($data)) :
                $no = 1;
                foreach ($data as $absen) :
            ?>
            <tr>
                <td class="border px-4 py-2"><?= $no++; ?></td>
                <td class="border px-4 py-2"><?= $absen['tanggal']; ?></td>
                <td class="border px-4 py-2"><?= $absen['jam']; ?></td>
                <td class="border px-4 py-2"><?= $absen['nisn']; ?></td>
                <td class="border px-4 py-2">
                    <a href="index.php?url=guru/laporan/absensi-detail&id=<?= $absen['id_siswa']; ?>" class="text-blue-600 hover:underline">
                        <?= $absen['nama_siswa']; ?>
                    </a>
                </td>
                <td class="border px-4 py-2"><?= $absen['jenis_kelamin']; ?></td>
                <td class="border px-4 py-2"><?= $absen['status']; ?></td>
                <td class="border px-4 py-2"><?= $absen['keterlambatan']; ?></td>
            </tr>
            <?php 
                endforeach;
            else :
            ?>
            <tr>
                <td colspan="8" class="border px-4 py-4 text-center text-gray-500">Belum ada data absensi.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="index.php?url=guru/dashboard" class="mt-6 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">← Kembali</a>
</div>
<?php include '../app/Views/template/footer_guru.php'; ?>
