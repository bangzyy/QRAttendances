<?php include '../app/Views/template/header.php'; ?>
<?php include '../app/Views/template/sidebar_admin.php'; ?>

<div class="container ml-64 mt-20 w-full min-h-screen">
    <div class="flex justify-between items-center mb-6">
        <div class="flex items-center gap-4 flex-col">
            <h1 class="ml-12 text-2xl font-bold">Data Kartu Keluarga Tahun <?= $tahun ?></h1>
            <div class="grid grid-cols-2 gap-4">
                
                    <h2 class="text-lg font-semibold">Total KK</h2>
                    <p class="text-2xl"><?= count($dataKK); ?></p>
          
                    <h2 class="text-lg font-semibold">KK Aktif</h2>
                    <p class="text-2xl"><?= $kkAktif ?></p>
            
            </div>
        </div>

        <a href="index.php?url=admin/kk/create" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">+ Tambah KK</a>
    </div>

    <!-- Filter Tahun -->
    <form method="GET" action="index.php" class="ml-16 mb-4 flex items-center gap-2">
        <input type="hidden" name="url" value="admin/kartu-keluarga">
        <label for="tahun" class="font-semibold">Tampilkan Tahun:</label>
        <select name="tahun" id="tahun" onchange="this.form.submit()" class="border border-gray-300 rounded px-2 py-1">
            <?php foreach ($tahunList as $th): ?>
                <option value="<?= $th ?>" <?= $th == $tahun ? 'selected' : '' ?>><?= $th ?></option>
            <?php endforeach; ?>
        </select>
    </form>

    <!-- Tabel KK -->
    <div class="ml-16 w-full">
        <table class="min-w-full bg-white border rounded shadow">
            <thead class="bg-gray-200">
                <tr>
                    <th class="py-2 px-4 border">No KK</th>
                    <th class="py-2 px-4 border">Alamat</th>
                    <th class="py-2 px-4 border">RT/RW</th>
                    <th class="py-2 px-4 border">Dusun</th>
                    <th class="py-2 px-4 border">Nama Ayah</th>
                    <th class="py-2 px-4 border">Nama Ibu</th>
                    <th class="py-2 px-4 border text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($dataKK)): ?>
                    <?php foreach ($dataKK as $kk): ?>
                        <tr>
                            <td class="py-2 px-4 border"><?= $kk['no_kk']; ?></td>
                            <td class="py-2 px-4 border"><?= $kk['alamat']; ?></td>
                            <td class="py-2 px-4 border"><?= $kk['rt'] . '/' . $kk['rw']; ?></td>
                            <td class="py-2 px-4 border"><?= $kk['dusun']; ?></td>
                            <td class="py-2 px-4 border"><?= $kk['nama_ayah']; ?></td>
                            <td class="py-2 px-4 border"><?= $kk['nama_ibu']; ?></td>
                            <td class="py-2 px-4 border text-center">
                                <a href="index.php?url=admin/kk/details&no_kk=<?= $kk['no_kk']; ?>" class="bg-blue-500 hover:bg-yellow-600 text-white px-3 py-1 rounded transition">Detail</a> |
                                <a href="index.php?url=admin/kk/edit&no_kk=<?= $kk['no_kk']; ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded transition">Edit</a> |
                                <a href="index.php?url=admin/kk/delete&no_kk=<?= $kk['no_kk']; ?>" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded transition">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="py-4 px-4 border text-center text-gray-500">Tidak ada data KK.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div class="ml-16 mt-6 flex gap-2">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="index.php?url=admin/kk/index&tahun=<?= $tahun ?>&page=<?= $i ?>"
                class="px-3 py-1 rounded border <?= $i == $page ? 'bg-blue-500 text-white' : 'bg-white text-gray-800 hover:bg-gray-100' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>

<?php include '../app/Views/template/footer.php'; ?>
