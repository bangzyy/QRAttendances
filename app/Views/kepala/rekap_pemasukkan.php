<?php include '../app/Views/template/header_kepala.php'; ?>
<?php include '../app/Views/template/sidebar_kepala.php'; ?>

<div class="min-h-screen ml-64 p-6">


<h1 class="text-2xl font-bold mb-4">Rekap Pemasukan</h1>

<table class="w-full border border-collapse">
    <thead class="bg-blue-600 text-white">
        <tr>
            <th class="border p-2">Tanggal</th>
            <th class="border p-2">Sumber</th>
            <th class="border p-2">Jumlah</th>
            <th class="border p-2">Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($pemasukan as $row): ?>
            <tr class="hover:bg-gray-100">
                <td class="border p-2"><?= htmlspecialchars($row['tanggal']) ?></td>
                <td class="border p-2"><?= htmlspecialchars($row['sumber']) ?></td>
                <td class="border p-2">Rp <?= number_format($row['jumlah'], 0, ',', '.') ?></td>
                <td class="border p-2"><?= htmlspecialchars($row['keterangan']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr class="bg-gray-200 font-bold">
            <td colspan="2" class="border p-2 text-right">Total Pemasukan</td>
            <td colspan="2" class="border p-2">Rp <?= number_format($total_pemasukan, 0, ',', '.') ?></td>
        </tr>
    </tfoot>
</table>

<!-- Tambahkan Total Pengeluaran di bawah tabel -->
<div class="mt-6 p-4 bg-gray-100 rounded shadow">
    <h2 class="text-lg font-semibold mb-2">💸 Total Pengeluaran</h2>
    <p class="text-xl font-bold text-red-600">Rp <?= number_format($total_pengeluaran, 0, ',', '.') ?></p>
</div>
<div class="mt-4 p-4 bg-green-100 rounded shadow">
    <h2 class="text-lg font-semibold mb-2">💰 Sisa Saldo</h2>
    <p class="text-xl font-bold text-green-700">Rp <?= number_format($total_pemasukan - $total_pengeluaran, 0, ',', '.') ?></p>
</div>

</div>