<?php include '../app/Views/template/header_bendahara.php'; ?>
<?php include '../app/Views/template/sidebar_bendahara.php'; ?>

<div class="min-h-screen ml-64 p-6">
    <h2 class="text-2xl font-bold mb-4">Rekap Saldo Tabungan Siswa</h2>

    <table class="w-full text-sm border mb-6">
        <thead>
            <tr class="bg-green-100">
                <th class="border p-2">No</th>
                <th class="border p-2">Nama Siswa</th>
                <th class="border p-2">Saldo Terakhir</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach($rekapSaldo as $row): ?>
            <tr>
                <td class="border p-2"><?= $no++ ?></td>
                <td class="border p-2"><?= $row['nama_siswa'] ?></td>
                <td class="border p-2">Rp <?= number_format($row['saldo_akhir']) ?></td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>

    <div class="text-lg font-bold bg-blue-100 p-4 rounded">
        Total Seluruh Saldo Tabungan: Rp <?= number_format($totalSaldo['total']) ?>
    </div>
</div>

<?php include '../app/Views/template/footer.php'; ?>
