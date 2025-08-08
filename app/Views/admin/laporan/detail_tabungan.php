<?php include '../app/Views/template/header.php'; ?>
<?php include '../app/Views/template/sidebar_admin.php'; ?>

<div class="ml-64 p-6 mt-16 bg-gray-50 min-h-screen">
    <!-- Judul Halaman -->
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-800">
            Detail Tabungan Siswa
        </h2>
        <p class="text-gray-600 mt-1">
            <?= $siswa['nama_siswa']; ?> (NISN: <?= $siswa['nisn']; ?>)
        </p>
    </div>

    <!-- Tabel Transaksi Tabungan -->
    <div class="overflow-x-auto rounded-lg shadow-md bg-white">
        <table class="w-full text-sm text-left text-gray-700">
            <thead class="text-xs uppercase bg-blue-600 text-white">
                <tr>
                    <th class="px-6 py-3">Tanggal</th>
                    <th class="px-6 py-3">Jenis Transaksi</th>
                    <th class="px-6 py-3">Jumlah</th>
                    <th class="px-6 py-3">Saldo</th>
                    <th class="px-6 py-3">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($transaksi)) : ?>
                    <?php foreach ($transaksi as $t) : ?>
                        <tr class="border-b hover:bg-gray-100">
                            <td class="px-6 py-4"><?= date('d-m-Y', strtotime($t['tanggal'])); ?></td>
                            <td class="px-6 py-4"><?= $t['jenis_transaksi']; ?></td>
                            <td class="px-6 py-4 text-green-700 font-semibold">
                                Rp <?= number_format($t['jumlah'], 0, ',', '.'); ?>
                            </td>
                            <td class="px-6 py-4 text-blue-700">
                                Rp <?= number_format($t['saldo'], 0, ',', '.'); ?>
                            </td>
                            <td class="px-6 py-4"><?= $t['keterangan']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="5" class="text-center px-6 py-4 text-gray-500 italic">Belum ada transaksi tabungan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Ringkasan Saldo -->
    <div class="mt-10 flex ">
        <div class="bg-white w-full max-w-lg p-6 rounded-lg shadow-lg">
            <h3 class="text-xl font-bold text-gray-700 mb-4">
                Ringkasan Tabungan
            </h3>
            <ul class="space-y-2 text-gray-800">
                <li class="flex justify-between">
                    <span class="font-medium">Saldo Akhir:</span>
                    <span class="text-blue-700 font-semibold">Rp <?= number_format($data['saldo'], 0, ',', '.'); ?></span>
                </li>
                <li class="flex justify-between">
                    <span class="font-medium">Total Setoran:</span>
                    <span class="text-green-700 font-semibold">Rp <?= number_format($total_setor, 0, ',', '.'); ?></span>
                </li>
                <li class="flex justify-between">
                    <span class="font-medium">Total Penarikan:</span>
                    <span class="text-red-700 font-semibold">Rp <?= number_format($total_tarik, 0, ',', '.'); ?></span>
                </li>
            </ul>
        </div>
    </div>

    <!-- Tombol Kembali -->
    <div class="mt-8">
        <a href="index.php?url=admin/laporan/laporan-tabungan" class="inline-block bg-blue-600 text-white px-5 py-2 rounded-lg shadow hover:bg-blue-700 transition">
            ⬅ Kembali ke Laporan Tabungan
        </a>
    </div>
</div>
<?php include '../app/Views/template/footer.php'; ?>