<?php include '../app/Views/template/header_guru.php'; ?>
<?php include '../app/Views/template/sidebar_guru.php'; ?>

<div class="min-h-screen ml-64 p-6">
    <h2 class="text-2xl font-bold mb-4">Data Siswa Kelompok <?php echo $_SESSION['kelompok']; ?></h2>

    <!-- Form Pencarian -->
    <form method="GET" action="index.php" class="mb-4 flex space-x-2 items-center">
        <input type="hidden" name="url" value="guru/data-siswa">
        <input type="text" name="cari" placeholder="Cari nama siswa..." value="<?= isset($_GET['cari']) ? $_GET['cari'] : ''; ?>" class="border p-2" />
        <button type="submit" class="bg-blue-600 text-white px-3 py-2 rounded">Cari</button>
        <a href="index.php?url=guru/data-siswa" class="bg-gray-500 text-white px-3 py-2 rounded">Reset</a>
    </form>

    <table class="table-auto border-collapse border border-gray-300 w-full">
        <thead>
            <tr class="bg-gray-200 text-center">
                <th class="border px-4 py-2">No</th>
                <th class="border px-4 py-2">NISN</th>
                <th class="border px-4 py-2">Nama</th>
                <th class="border px-4 py-2">Jenis Kelamin</th>
                <th class="border px-4 py-2">Kelompok</th>
                <th class="border px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($data)) : ?>
                <?php $no = 1; foreach($data as $siswa): ?>
                <tr class="text-center">
                    <td class="border px-4 py-2"><?php echo $no++; ?></td>
                    <td class="border px-4 py-2"><?php echo $siswa['nisn']; ?></td>
                    <td class="border px-4 py-2"><?php echo $siswa['nama_siswa']; ?></td>
                    <td class="border px-4 py-2"><?php echo $siswa['jenis_kelamin']; ?></td>
                    <td class="border px-4 py-2"><?php echo $siswa['kelompok']; ?></td>
                    <td class="border px-4 py-2 space-x-1">
                        <a href="index.php?url=guru/data-siswa/detail&id=<?php echo $siswa['id_siswa']; ?>" class="bg-green-600 text-white px-2 py-1 rounded">Detail</a>
                        <a href="index.php?url=guru/data-siswa/edit&id=<?php echo $siswa['id_siswa']; ?>" class="bg-yellow-600 text-white px-2 py-1 rounded">Edit</a>
                        <a href="index.php?url=guru/data-siswa/delete&id=<?php echo $siswa['id_siswa']; ?>" onclick="return confirm('Yakin hapus siswa ini?')" class="bg-red-600 text-white px-2 py-1 rounded">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="border px-4 py-4 text-center text-gray-500">Data tidak ditemukan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include '../app/Views/template/footer_guru.php'; ?>
