<?php include '../app/Views/template/header.php'; ?>
<?php include '../app/Views/template/sidebar_admin.php'; ?>

<div class="ml-64 p-6">
    <h2 class="text-3xl font-bold mb-6">Edit Data Guru</h2>

    <form action="index.php?url=admin/update-guru" method="POST" enctype="multipart/form-data" class="space-y-4">
        <input type="hidden" name="id_guru" value="<?php echo $data['id_guru']; ?>">

        <div>
            <label class="block font-semibold">NIP:</label>
            <input type="text" name="nip" value="<?php echo $data['nip']; ?>" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">Nama Guru:</label>
            <input type="text" name="nama_guru" value="<?php echo $data['nama_guru']; ?>" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">Kelompok:</label>
            <select name="kelompok" class="border p-2 w-full">
                <option value="A" <?php if($data['kelompok'] == 'A') echo 'selected'; ?>>Kelompok A</option>
                <option value="B" <?php if($data['kelompok'] == 'B') echo 'selected'; ?>>Kelompok B</option>
            </select>
        </div>

        <div>
            <label class="block font-semibold">Username:</label>
            <input type="text" name="username" value="<?php echo $data['username']; ?>" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">Password:</label>
            <input type="text" name="password" value="<?php echo $data['password']; ?>" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">Email:</label>
            <input type="email" name="email" value="<?php echo $data['email']; ?>" class="border p-2 w-full">
        </div>

        <!-- No HP -->
        <div>
            <label class="block font-semibold">No HP:</label>
            <input type="text" name="no_hp" value="<?php echo $data['no_hp']; ?>" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">Alamat:</label>
            <textarea name="alamat" class="border p-2 w-full"><?php echo $data['alamat']; ?></textarea>
        </div>

        <div class="flex space-x-4">
            <div class="w-1/3">
                <label class="block font-semibold">RT:</label>
                <input type="text" name="rt" value="<?php echo $data['rt']; ?>" class="border p-2 w-full">
            </div>
            <div class="w-1/3">
                <label class="block font-semibold">RW:</label>
                <input type="text" name="rw" value="<?php echo $data['rw']; ?>" class="border p-2 w-full">
            </div>
            <div class="w-1/3">
                <label class="block font-semibold">Kode Pos:</label>
                <input type="text" name="kode_pos" value="<?php echo $data['kode_pos']; ?>" class="border p-2 w-full">
            </div>
        </div>

        <div>
            <label class="block font-semibold">Kecamatan:</label>
            <input type="text" name="kecamatan" value="<?php echo $data['kecamatan']; ?>" class="border p-2 w-full">
        </div>

        <div>
            <label class="block font-semibold">Jenis Kelamin:</label>
            <select name="jenis_kelamin" class="border p-2 w-full">
                <option value="Laki-laki" <?php if($data['jenis_kelamin'] == 'Laki-laki') echo 'selected'; ?>>Laki-laki</option>
                <option value="Perempuan" <?php if($data['jenis_kelamin'] == 'Perempuan') echo 'selected'; ?>>Perempuan</option>
            </select>
        </div>

        <div>
            <label class="block font-semibold">Avatar Saat Ini:</label><br>
            <?php if ($data['avatar'] && file_exists("../public/uploads/" . $data['avatar'])) : ?>
                <img src="/project_TK/public/uploads/<?php echo $data['avatar']; ?>" class="w-24 h-24 rounded-full object-cover">
            <?php else : ?>
                <p class="text-gray-500 italic">Belum ada avatar</p>
            <?php endif; ?>
        </div>

        <div>
            <label class="block font-semibold">Upload Avatar Baru (Opsional):</label>
            <input type="file" name="avatar" class="border p-2 w-full">
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan Perubahan</button>
            <a href="index.php?url=admin/kelola-guru" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Kembali</a>
        </div>
    </form>
</div>

<?php include '../app/Views/template/footer.php'; ?>
