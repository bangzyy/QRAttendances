<?php include '../app/Views/template/header_bendahara.php'; ?>
<?php include '../app/Views/template/sidebar_bendahara.php'; ?>

<div class="min-h-screen ml-64 p-6">
    <h2 class="text-2xl font-bold mb-4">Rekap Pemasukan</h2>

    <a href="index.php?url=bendahara/pemasukan/tambah" 
       class="px-4 py-2 bg-green-500 text-white rounded mb-4 inline-block">+ Tambah Pemasukan</a>

    <table class="w-full text-sm border mb-6">
        <thead>
            <tr class="bg-green-100">
                <th class="border p-2">No</th>
                <th class="border p-2">Tanggal</th>
                <th class="border p-2">Jumlah</th>
                <th class="border p-2">Sumber</th>
                <th class="border p-2">Keterangan</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach($data as $row): ?>
            <tr>
                <td class="border p-2"><?= $no++ ?></td>
                <td class="border p-2"><?= $row['tanggal'] ?></td>
                <td class="border p-2">Rp <?= number_format($row['jumlah']) ?></td>
                <td class="border p-2"><?= $row['sumber'] ?></td>
                <td class="border p-2"><?= $row['keterangan'] ?></td>
                <td class="border p-2 flex space-x-1">
                    <a href="index.php?url=bendahara/pemasukan/edit&id=<?= $row['id_pemasukan'] ?>" class="px-2 py-1 bg-yellow-300 text-xs rounded">Edit</a>
                    <a href="index.php?url=bendahara/pemasukan/hapus&id=<?= $row['id_pemasukan'] ?>" class="px-2 py-1 bg-red-400 text-xs rounded" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>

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
