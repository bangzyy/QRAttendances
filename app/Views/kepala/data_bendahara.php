<?php include '../app/Views/template/header_kepala.php'; ?>
<?php include '../app/Views/template/sidebar_kepala.php'; ?>

<div class="min-h-screen ml-64 p-6">
  <h2 class="text-2xl font-bold mb-4">Data Bendahara</h2>

  <div class="mb-4 flex gap-2">
    <a href="index.php?url=kepala/exportBendaharaPDF" class="px-4 py-1 bg-red-500 text-white rounded">📄 Export PDF</a>
    <a href="index.php?url=kepala/exportBendaharaExcel" class="px-4 py-1 bg-green-500 text-white rounded">📊 Export Excel</a>
  </div>

  <table class="w-full text-sm border">
    <thead>
      <tr class="bg-gray-100">
        <th class="border p-2">No</th>
        <th class="border p-2">Nama Bendahara</th>
        <th class="border p-2">Username</th>
        <th class="border p-2">Email</th>
        <th class="border p-2">Avatar</th>
      </tr>
    </thead>
    <tbody>
      <?php 
      require_once '../app/Models/Bendahara.php';
      $bendaharaModel = new Bendahara();
      $no = 1;
      foreach($data as $d): 
      ?>
        <tr>
          <td class="border p-2"><?= $no++ ?></td>
          <td class="border p-2"><?= $d['nama_bendahara'] ?></td>
          <td class="border p-2"><?= $d['username'] ?></td>
          <td class="border p-2"><?= $d['email'] ?></td>
          <td class="border p-2">
            <img src="http://localhost/project_tk/public/uploads/<?= $d['avatar'] ?>" class="w-12 h-12 object-cover rounded">
          </td>
        </tr>
      <?php endforeach ?>
    </tbody>
  </table>
</div>

<?php include '../app/Views/template/footer.php'; ?>
