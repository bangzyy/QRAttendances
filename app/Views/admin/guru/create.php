<?php include '../app/Views/template/header.php'; ?>
<?php include '../app/Views/template/sidebar_admin.php'; ?>

<div class="ml-64 p-6">
    <h2 class="text-2xl font-bold mb-4">Tambah Guru</h2>

    <form action="index.php?url=admin/simpan-guru" method="POST" enctype="multipart/form-data" class="space-y-4">
        <input type="text" name="nip" placeholder="NIP" required class="border p-2 w-full">
        <input type="text" name="nama_guru" placeholder="Nama Guru" required class="border p-2 w-full">

        <select name="kelompok" required class="border p-2 w-full">
            <option value="A">Kelompok A</option>
            <option value="B">Kelompok B</option>
        </select>

        <input type="text" name="username" placeholder="Username" required class="border p-2 w-full">
        <input type="password" name="password" placeholder="Password" required class="border p-2 w-full">
        <input type="email" name="email" placeholder="Email" required class="border p-2 w-full">
        
        <!-- Input No HP -->
        <input type="text" name="no_hp" placeholder="No HP" required class="border p-2 w-full">

        <label class="block">Alamat</label>
        <textarea name="alamat" placeholder="Alamat" required class="border p-2 w-full"></textarea>

        <div class="flex space-x-4">
            <input type="text" name="rt" placeholder="RT" required class="border p-2 w-1/3">
            <input type="text" name="rw" placeholder="RW" required class="border p-2 w-1/3">
            <input type="text" name="kode_pos" placeholder="Kode Pos" required class="border p-2 w-1/3">
        </div>

        <input type="text" name="kecamatan" placeholder="Kecamatan" required class="border p-2 w-full">

        <select name="jenis_kelamin" required class="border p-2 w-full">
            <option value="">Pilih Jenis Kelamin</option>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select>

        <label class="block">Avatar</label>
        <input type="file" name="avatar" class="border p-2 w-full mb-4">

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
    </form>
</div>
