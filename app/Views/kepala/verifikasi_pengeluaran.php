<?php include '../app/Views/template/header_kepala.php'; ?>
<?php include '../app/Views/template/sidebar_kepala.php'; ?>

<div class="min-h-screen ml-64 p-6">
    <h2 class="text-2xl font-bold mb-4">Verifikasi Pengeluaran</h2>

    <div class="overflow-x-auto">
        <table class="w-full text-sm border border-gray-300">
            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="border p-2">Tanggal</th>
                    <th class="border p-2">Jumlah</th>
                    <th class="border p-2">Keperluan</th>
                    <th class="border p-2">Keterangan</th>
                    <th class="border p-2">Diproses Oleh</th>
                    <th class="border p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($data) > 0): ?>
                    <?php foreach($data as $row): ?>
                        <tr>
                            <td class="border p-2"><?= $row['tanggal'] ?></td>
                            <td class="border p-2">Rp <?= number_format($row['jumlah'], 0, ',', '.') ?></td>
                            <td class="border p-2"><?= $row['keperluan'] ?></td>
                            <td class="border p-2"><?= $row['keterangan'] ?></td>
                            <td class="border p-2">
                                <?php 
                                if (strtolower($row['status']) === 'disetujui') {
                                    echo $row['nama_kepala'] ?: '-';
                                } elseif (strtolower($row['status']) === 'ditolak') {
                                    echo $row['nama_penolak'] ?: '-';
                                } else {
                                    echo '-';
                                }
                                ?>
                            </td>
                            <td class="border p-2 space-x-1">
                                <?php if (strtolower($row['status']) === 'pending'): ?>
                                    <a href="index.php?url=kepala/setujui&id=<?= $row['id_pengeluaran'] ?>"
                                       class="px-2 py-1 bg-green-500 text-xs text-white rounded"
                                       onclick="return confirm('Setujui pengeluaran ini?')">Setujui</a>
                                    <a href="index.php?url=kepala/tolak&id=<?= $row['id_pengeluaran'] ?>"
                                       class="px-2 py-1 bg-red-500 text-xs text-white rounded"
                                       onclick="return confirm('Tolak pengeluaran ini?')">Tolak</a>
                                <?php else: ?>
                                    <span class="px-2 py-1 rounded text-xs font-semibold
                                        <?= strtolower($row['status']) === 'disetujui' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                                        <?= $row['status'] ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="border p-4 text-center text-gray-500">
                            Tidak ada pengeluaran untuk diverifikasi.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <!-- Ringkasan Saldo -->
<div class="bg-gray-100 p-4 rounded shadow w-full md:w-1/2 mt-6">
    <h3 class="text-lg font-bold mb-2">Saldo Kas Saat Ini</h3>
    <div class="mb-1">
        <strong>Total Pemasukan:</strong> Rp <?= number_format($totalPemasukan, 0, ',', '.') ?>
    </div>
    <div class="mb-1">
        <strong>Total Pengeluaran:</strong> Rp <?= number_format($totalPengeluaran, 0, ',', '.') ?>
    </div>
    <div class="font-bold text-green-700">
        <strong>Saldo Akhir:</strong> Rp <?= number_format($saldoAkhir, 0, ',', '.') ?>
    </div>
</div>

    </div>
</div>

<?php include '../app/Views/template/footer.php'; ?>
