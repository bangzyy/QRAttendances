<?php include '../app/Views/template/header.php'; ?>
<?php include '../app/Views/template/sidebar_admin.php'; ?>

<div class="ml-64 p-6 pt-20 min-h-screen bg-gray-100">
    <h2 class="text-3xl font-bold mb-6 text-gray-800">Data Alumni</h2>

<form method="GET" action="index.php" class="flex flex-wrap md:flex-nowrap gap-4 mb-6 items-center">
    <input type="hidden" name="url" value="admin/alumni/index">

    <input type="text" name="search" placeholder="Cari nama / NISN..."
        value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
        class="px-4 py-2 border border-gray-300 rounded-lg w-full md:w-1/3 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">

    <select name="sort"
        class="px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        <option disabled <?= empty($_GET['sort']) ? 'selected' : '' ?>>-- Urutkan Berdasarkan --</option>
        <option value="angkatan" <?= ($_GET['sort'] ?? '') === 'angkatan' ? 'selected' : '' ?>>Angkatan</option>
        <option value="tahun_keluar" <?= ($_GET['sort'] ?? '') === 'tahun_keluar' ? 'selected' : '' ?>>Tahun Keluar</option>
    </select>

    <button type="submit"
        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg transition duration-200">
        Terapkan
    </button>
</form>




    <div class="overflow-x-auto bg-white rounded-xl shadow p-4">
        <table class="min-w-full text-sm text-left text-gray-700">
            <thead class="bg-blue-600 text-white text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3">NISN</th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Jenis Kelamin</th>
                    <th class="px-4 py-3">Kelompok</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Tahun Keluar</th>
                    <th class="px-4 py-3">Melanjutkan Ke</th>
                    <th class="px-4 py-3 text-right">Saldo Terakhir</th>
                    <th class="px-4 py-3">Angkatan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data)): ?>
                    <?php foreach ($data as $s): ?>
                        <tr class="border-b hover:bg-blue-50">
                            <td class="px-4 py-3"><?= htmlspecialchars($s['nisn'] ?? '-') ?></td>
                            <td class="px-4 py-3"><?= htmlspecialchars($s['nama_siswa'] ?? '-') ?></td>
                            <td class="px-4 py-3"><?= htmlspecialchars($s['jenis_kelamin'] ?? '-') ?></td>
                            <td class="px-4 py-3"><?= htmlspecialchars($s['kelompok'] ?? '-') ?></td>
                            <td class="px-4 py-3 font-semibold text-green-600"><?= htmlspecialchars($s['status'] ?? '-') ?></td>
                            <td class="px-4 py-3"><?= htmlspecialchars($s['tahun_keluar'] ?? '-') ?></td>
                            <td class="px-4 py-3"><?= htmlspecialchars($s['melanjutkan_ke'] ?? '-') ?></td>
                            <td class="px-4 py-3 text-right">Rp <?= number_format($s['saldo_terakhir'] ?? 0, 0, ',', '.') ?></td>
                            <td class="px-4 py-3"><?= htmlspecialchars($s['angkatan'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="px-4 py-6 text-center text-gray-500">Tidak ada data alumni.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="mt-6 flex justify-end items-center gap-2">
            <?php for ($i = 1; $i <= $totalPage; $i++): ?>
                <a href="index.php?url=admin/alumni/index&page=<?= $i ?>&search=<?= urlencode($keyword) ?>&sort=<?= urlencode($sort) ?>"
                   class="px-3 py-1 rounded-md border <?= ($i == $currentPage) ? 'bg-blue-600 text-white font-semibold' : 'text-blue-600 hover:bg-blue-100 border-blue-300' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    </div>
</div>

<?php include '../app/Views/template/footer.php'; ?>
