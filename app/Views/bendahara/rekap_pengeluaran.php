<?php include '../app/Views/template/header_bendahara.php'; ?>
<?php include '../app/Views/template/sidebar_bendahara.php'; ?>

<div class="min-h-screen ml-64 p-6">
    <h2 class="text-2xl font-bold mb-4">Rekap Pengeluaran</h2>

    <a href="index.php?url=bendahara/pengeluaran/tambah" 
       class="px-4 py-2 bg-red-500 text-white rounded mb-4 inline-block">+ Tambah Pengeluaran</a>

    <div class="overflow-x-auto mb-6">
        <table class="w-full text-sm border border-gray-300">
            <thead>
                <tr class="bg-red-100 text-left">
                    <th class="border p-2">No</th>
                    <th class="border p-2">Tanggal</th>
                    <th class="border p-2">Jumlah</th>
                    <th class="border p-2">Keperluan</th>
                    <th class="border p-2">Keterangan</th>
                    <th class="border p-2">Status</th>
                    <th class="border p-2">Diproses Oleh</th>
                    <th class="border p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($data) > 0): ?>
                    <?php $no=1; foreach($data as $row): ?>
                    <tr>
                        <td class="border p-2"><?= $no++ ?></td>
                        <td class="border p-2"><?= $row['tanggal'] ?></td>
                        <td class="border p-2">Rp <?= number_format($row['jumlah'], 0, ',', '.') ?></td>
                        <td class="border p-2"><?= $row['keperluan'] ?></td>
                        <td class="border p-2"><?= $row['keterangan'] ?></td>
                        <td class="border p-2">
                            <span class="
                                <?php 
                                if(strtolower($row['status']) == 'disetujui') echo 'bg-green-100 text-green-700';
                                elseif(strtolower($row['status']) == 'ditolak') echo 'bg-red-100 text-red-700';
                                else echo 'bg-yellow-100 text-yellow-700';
                                ?>
                                px-2 py-1 rounded text-xs font-semibold">
                                <?= $row['status'] ?>
                            </span>
                        </td>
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
                       <td class="border p-2 flex space-x-1">
    <?php if(strtolower($row['status']) === 'pending'): ?>
        <a href="index.php?url=bendahara/pengeluaran/edit&id=<?= $row['id_pengeluaran'] ?>" 
           class="px-2 py-1 bg-yellow-300 text-xs rounded">Edit</a>
        <a href="index.php?url=bendahara/pengeluaran/delete&id=<?= $row['id_pengeluaran'] ?>" 
           class="px-2 py-1 bg-red-400 text-xs rounded"
           onclick="return confirm('Yakin hapus?')">Hapus</a>
    <?php else: ?>
        <span class="text-gray-400 text-xs italic">Tidak bisa diedit</span>
    <?php endif; ?>
</td>

                    </tr>
                    <?php endforeach ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="border p-4 text-center text-gray-500">
                            Tidak ada data pengeluaran.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Ringkasan Saldo -->
    <div class="bg-gray-100 p-4 rounded shadow w-full md:w-1/2">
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

<?php include '../app/Views/template/footer.php'; ?>
