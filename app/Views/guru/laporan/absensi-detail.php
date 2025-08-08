<?php include '../app/Views/template/header_guru.php'; ?>
<?php include '../app/Views/template/sidebar_guru.php'; ?>

<div class="min-h-screen ml-64 p-6">
    <h2 class="text-2xl font-bold mb-4">Riwayat Absensi : <?= $siswa['nama_siswa']; ?> (<?= $siswa['nisn']; ?>)</h2>

    <table class="table-auto border-collapse border border-gray-300 w-full text-left">
        <thead>
            <tr class="bg-gray-200">
                <th class="border px-4 py-2">No</th>
                <th class="border px-4 py-2">Tanggal</th>
                <th class="border px-4 py-2">Jam</th>
                <th class="border px-4 py-2">Status</th>
                <th class="border px-4 py-2">Keterlambatan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($data)) : ?>
                <?php $no = 1; foreach ($data as $absen) : ?>
                <tr>
                    <td class="border px-4 py-2"><?= $no++; ?></td>
                    <td class="border px-4 py-2"><?= $absen['tanggal']; ?></td>
                    <td class="border px-4 py-2"><?= $absen['jam']; ?></td>
                    <td class="border px-4 py-2"><?= $absen['status']; ?></td>
                    <td class="border px-4 py-2"><?= $absen['keterlambatan']; ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="5" class="border px-4 py-4 text-center text-gray-500">Belum ada riwayat absensi.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="index.php?url=guru/rekap-absensi" class="mt-6 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">← Kembali</a>
</div>
<?php include '../app/Views/template/footer_guru.php'; ?>
