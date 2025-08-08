<?php include '../app/Views/template/header_bendahara.php'; ?>
<?php include '../app/Views/template/sidebar_bendahara.php'; ?>

<div class="ml-64 p-6">
    <h2 class="text-2xl font-bold mb-4">Detail Tabungan: <?= $siswa['nama_siswa'] ?></h2>
    <a href="index.php?url=bendahara/kelola_tabungan" class="px-4 py-2 bg-gray-500 text-white rounded mb-4 inline-block">← Kembali</a>
    <a href="index.php?url=bendahara/tarik_tabungan&id_siswa=<?= $siswa['id_siswa'] ?>" 
       class="px-4 py-2 bg-red-500 text-white rounded mb-4 inline-block">+ Tarik Tabungan</a>

    <table class="w-full text-sm border">
        <thead>
            <tr class="bg-blue-100">
                <th class="border p-2">No</th>
                <th class="border p-2">Tanggal</th>
                <th class="border p-2">Jenis</th>
                <th class="border p-2">Jumlah</th>
                <th class="border p-2">Saldo</th>
                <th class="border p-2">Keterangan</th>
                <th class="border p-2">Aksi</th> <!-- Kolom aksi -->
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach($transaksi as $row): ?>
            <tr>
                <td class="border p-2"><?= $no++ ?></td>
                <td class="border p-2"><?= $row['tanggal'] ?></td>
                <td class="border p-2"><?= $row['jenis_transaksi'] ?></td>
                <td class="border p-2">Rp <?= number_format($row['jumlah']) ?></td>
                <td class="border p-2">Rp <?= number_format($row['saldo']) ?></td>
                <td class="border p-2"><?= $row['keterangan'] ?></td>
                <td class="border p-2 text-center">
                    <a href="index.php?url=bendahara/tabungan/edit_tabungan&id=<?= $row['id_tabungan'] ?>"
   class="px-2 py-1 bg-yellow-500 text-white rounded text-xs">Edit</a>

                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

<?php include '../app/Views/template/footer.php'; ?>
