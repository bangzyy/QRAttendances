<?php include '../app/Views/template/header.php'; ?>
<?php include '../app/Views/template/sidebar_admin.php'; ?>

<div class="ml-64 p-6">
    <h2 class="text-2xl font-bold mb-4">Tambah Bendahara</h2>

    <form action="index.php?url=admin/bendahara/simpan" method="POST" enctype="multipart/form-data">
        <input type="text" name="nama_bendahara" placeholder="Nama" class="border p-2 w-full mb-2" required>
        <input type="text" name="username" placeholder="Username" class="border p-2 w-full mb-2" required>
        <input type="password" name="password" placeholder="Password" class="border p-2 w-full mb-2" required>
        <input type="email" name="email" placeholder="Email" class="border p-2 w-full mb-2" required>
        <input type="file" name="avatar" class="border p-2 w-full mb-2">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
    </form>
</div>

<?php include '../app/Views/template/footer.php'; ?>
