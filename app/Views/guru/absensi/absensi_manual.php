<?php include '../app/Views/template/header_guru.php'; ?>
<?php include '../app/Views/template/sidebar_guru.php'; ?>

<div class="pt-12 min-h-screen ml-64 p-6">
    <h2 class="text-2xl font-bold mb-4">Absensi Manual Hari Ini</h2>

    <form action="index.php?url=guru/absensi/absensi_manual/simpan" method="POST">
        <table class="table-auto w-full border border-gray-300 mb-4">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-2 py-2">NISN</th>
                    <th class="px-2 py-2">Nama</th>
                    <th class="px-2 py-2">Kelompok</th>
                    <th class="px-2 py-2">Absensi</th>
                </tr>
            </thead>
           <tbody>
<?php if (!empty($data)) : ?>
    <?php foreach ($data as $siswa): ?>
    <tr class="text-center">
        <td class="border px-2 py-1"><?= $siswa['nisn'] ?></td>
        <td class="border px-2 py-1"><?= $siswa['nama_siswa'] ?></td>
        <td class="border px-2 py-1"><?= $siswa['kelompok'] ?></td>
        <td class="border px-2 py-1">
            <select name="absensi[<?= $siswa['id_siswa'] ?>]" class="border p-1">
                <option value="Hadir">Hadir</option>
                <option value="Izin">Izin</option>
                <option value="Sakit">Sakit</option>
                <option value="Alpa">Alpa</option>
            </select>
        </td>
    </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="4" class="text-center p-4">Semua siswa sudah absen hari ini.</td>
    </tr>
<?php endif; ?>
</tbody>

        </table>

<?php if (!empty($data)) : ?>
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan Absensi</button>
<?php endif; ?>
    </form>
</div>

<?php include '../app/Views/template/footer_guru.php'; ?>
