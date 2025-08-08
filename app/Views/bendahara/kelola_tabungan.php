<?php include '../app/Views/template/header_bendahara.php'; ?>
<?php include '../app/Views/template/sidebar_bendahara.php'; ?>

<div class="min-h-screen ml-64 p-6">
    <h2 class="text-2xl font-bold mb-4">Kelola Tabungan</h2>

    <!-- Form Search -->
    <form method="GET" action="kelola_tabungan" class="mb-4 flex space-x-2">
        <input type="hidden" name="url" value="bendahara/kelola_tabungan">
        <input type="text" name="cari" placeholder="Cari Nama Siswa..." value="<?= isset($_GET['cari']) ? $_GET['cari'] : '' ?>" 
               class="border p-2 rounded w-64">
        <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded">Cari</button>
        <a href="index.php?url=bendahara/kelola_tabungan" class="px-4 py-2 bg-gray-300 text-black rounded">Reset</a>
    </form>

    <a href="index.php?url=bendahara/tabungan/tambah_tabungan" 
       class="px-4 py-2 bg-blue-500 text-white rounded mb-4 inline-block">+ Tambah Tabungan</a>

    <table class="w-full text-sm border">
        <thead>
            <tr class="bg-blue-100">
                <th class="border p-2">No</th>
                <th class="border p-2">Nama Siswa</th>
                <th class="border p-2">Tanggal</th>
                <th class="border p-2">Jenis</th>
                <th class="border p-2">Jumlah</th>
                <th class="border p-2">Saldo</th>
                <th class="border p-2">Keterangan</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach($data as $row): ?>
            <tr>
                <td class="border p-2"><?= $no++ ?></td>
                <td class="border p-2">
                    <a href="index.php?url=bendahara/tabungan/detail_tabungan&id_siswa=<?= $row['id_siswa'] ?>" 
                       class="text-blue-600 underline">
                        <?= $row['nama_siswa'] ?>
                    </a>
                </td>
                <td class="border p-2"><?= $row['tanggal'] ?></td>
                <td class="border p-2"><?= $row['jenis_transaksi'] ?></td>
                <td class="border p-2">Rp <?= number_format($row['jumlah']) ?></td>
                <td class="border p-2">Rp <?= number_format($row['saldo']) ?></td>
                <td class="border p-2"><?= $row['keterangan'] ?></td>
                <td class="border p-2 flex space-x-1">
                    <a href="index.php?url=bendahara/tabungan/edit_tabungan&id=<?= $row['id_tabungan'] ?>" 
                       class="px-2 py-1 bg-yellow-300 text-xs rounded">Edit</a>
                    <a href="index.php?url=bendahara/hapus_tabungan&id=<?= $row['id_tabungan'] ?>" 
                       class="px-2 py-1 bg-red-400 text-xs rounded" 
                       onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

<?php include '../app/Views/template/footer.php'; ?>
