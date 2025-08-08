<?php include '../app/Views/template/header_kepala.php'; ?>
<?php include '../app/Views/template/sidebar_kepala.php'; ?>

<div class="min-h-screen ml-64 p-6">
  <h2 class="text-2xl font-bold mb-4">Data Admin</h2>

  <table class="w-full text-sm border">
    <thead>
      <tr class="bg-gray-100">
        <th class="border p-2">No</th>
        <th class="border p-2">Nama</th>
        <th class="border p-2">Username</th>
        <th class="border p-2">Email</th>
        <th class="border p-2">Avatar</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1; foreach($data as $d): ?>
        <tr>
          <td class="border p-2"><?= $no++ ?></td>
          <td class="border p-2"><?= $d['nama'] ?></td>
          <td class="border p-2"><?= $d['username'] ?></td>
          <td class="border p-2"><?= $d['email'] ?></td>
          <td class="border p-2">
            <?php if (!empty($d['avatar'])): ?>
              <img src="http://localhost/project_tk/public/uploads/<?= $d['avatar'] ?>" class="w-12 h-12 object-cover rounded">
            <?php else: ?>
              <span class="text-gray-500">-</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach ?>
    </tbody>
  </table>

</div>

<?php include '../app/Views/template/footer.php'; ?>
