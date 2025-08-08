<?php include '../app/Views/template/header.php'; ?>
<?php include '../app/Views/template/sidebar_admin.php'; ?>

<div class="pt-20 min-h-screen ml-64 p-6">
    <h2 class="text-2xl font-bold mb-4">Kelola Bendahara</h2>
    <a href="index.php?url=admin/bendahara/create" class="bg-blue-600 text-white px-4 py-2 rounded">+ Tambah Bendahara</a>

    <table class="table-auto w-full mt-4 border">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-2 py-2">Nama</th>
                <th class="px-2 py-2">Username</th>
                <th class="px-2 py-2">Email</th>
                <th class="px-2 py-2">Avatar</th>
                <th class="px-2 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data as $b): ?>
                <tr>
                    <td class="border px-2 py-1"><?= $b['nama_bendahara']; ?></td>
                    <td class="border px-2 py-1"><?= $b['username']; ?></td>
                    <td class="border px-2 py-1"><?= $b['email']; ?></td>
                    <td class="border px-2 py-1">
                        <?php if (!empty($b['avatar'])): ?>
                            <img src="/project_tk/public/uploads/<?= $b['avatar']; ?>" width="50">
                        <?php else: ?>-<?php endif; ?>
                    </td>
                    <td class="border px-2 py-1">
                        <a href="index.php?url=admin/bendahara/edit&id=<?= $b['id_bendahara']; ?>" class="bg-yellow-600 text-white px-3 py-1 rounded">Edit</a>
                        <a href="index.php?url=admin/bendahara/delete&id=<?= $b['id_bendahara']; ?>" onclick="return confirm('Hapus bendahara ini?')" class="bg-red-600 text-white px-3 py-1 rounded">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../app/Views/template/footer.php'; ?>
