<?php include '../app/Views/template/header.php'; ?>
<?php include '../app/Views/template/sidebar_admin.php'; ?>

<div class="pt-20 min-h-screen ml-64 p-6">
    <h2 class="text-2xl font-bold mb-4">Edit Bendahara</h2>

    <form action="index.php?url=admin/bendahara/update" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id_bendahara" value="<?= $data['id_bendahara']; ?>">
        <input type="hidden" name="old_avatar" value="<?= $data['avatar']; ?>">

        <input type="text" name="nama_bendahara" value="<?= $data['nama_bendahara']; ?>" class="border p-2 w-full mb-2" required>
        <input type="text" name="username" value="<?= $data['username']; ?>" class="border p-2 w-full mb-2" required>
        <input type="password" name="password" placeholder="(Kosongkan jika tidak diganti)" class="border p-2 w-full mb-2">
        <input type="email" name="email" value="<?= $data['email']; ?>" class="border p-2 w-full mb-2" required>
        <input type="file" name="avatar" class="border p-2 w-full mb-2">

        <?php if (!empty($data['avatar'])): ?>
            <img src="/project_tk/public/uploads/<?= $data['avatar']; ?>" width="80" class="mb-2">
        <?php endif; ?>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
    </form>
</div>

<?php include '../app/Views/template/footer.php'; ?>
