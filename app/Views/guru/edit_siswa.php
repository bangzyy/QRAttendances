<?php include '../app/Views/template/header_guru.php'; ?>
<?php include '../app/Views/template/sidebar_guru.php'; ?>

<div class="min-h-screen ml-64 p-6">
    <h2 class="text-2xl font-bold mb-6">Edit Data Siswa</h2>

    <form action="index.php?url=guru/data-siswa/update" method="POST" enctype="multipart/form-data" class="space-y-4">
        <input type="hidden" name="id_siswa" value="<?= $data['id_siswa']; ?>">

        <div>
            <label class="block font-semibold">NISN:</label>
            <input type="text" name="nisn" value="<?= $data['nisn']; ?>" class="border p-2 w-full" required>
        </div>

        <div>
            <label class="block font-semibold">Nama Siswa:</label>
            <input type="text" name="nama_siswa" value="<?= $data['nama_siswa']; ?>" class="border p-2 w-full" required>
        </div>

        <div>
            <label class="block font-semibold">Jenis Kelamin:</label>
            <select name="jenis_kelamin" class="border p-2 w-full" required>
                <option value="L" <?= $data['jenis_kelamin'] == 'L' ? 'selected' : ''; ?>>Laki-laki</option>
                <option value="P" <?= $data['jenis_kelamin'] == 'P' ? 'selected' : ''; ?>>Perempuan</option>
            </select>
        </div>

        <div>
            <label class="block font-semibold">Tempat Lahir:</label>
            <input type="text" name="tempat_lahir" value="<?= $data['tempat_lahir']; ?>" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">Tanggal Lahir:</label>
            <input type="date" name="tgl_lahir" value="<?= $data['tgl_lahir']; ?>" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">Alamat:</label>
            <textarea name="alamat" class="border p-2 w-full"><?= $data['alamat']; ?></textarea>
        </div>

        <div>
            <label class="block font-semibold">Kelompok:</label>
            <select name="kelompok" class="border p-2 w-full" required>
                <option value="A" <?= $data['kelompok'] == 'A' ? 'selected' : ''; ?>>A</option>
                <option value="B" <?= $data['kelompok'] == 'B' ? 'selected' : ''; ?>>B</option>
            </select>
        </div>
        <div>
            <label class="block font-semibold">Foto Profil Saat Ini:</label><br>
            <?php if (!empty($data['foto']) && file_exists("../public/uploads/" . $data['foto'])): ?>
                <img src="/project_tk/public/uploads/<?= $data['foto']; ?>" class="w-24 h-24 rounded object-cover">
            <?php else: ?>
                <p class="text-gray-500 italic">Belum ada foto</p>
            <?php endif; ?>
        </div>

        <div>
            <label class="block font-semibold">Upload Foto Baru (Opsional):</label>
            <input type="file" name="foto" class="border p-2 w-full">
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan Perubahan</button>
            <a href="index.php?url=guru/data-siswa" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
        </div>
    </form>
</div>

<?php include '../app/Views/template/footer_guru.php'; ?>
