<?php include '../app/Views/template/header.php'; ?>
<?php include '../app/Views/template/sidebar_admin.php'; ?>

<div class="min-h-screen flex flex-col bg-gray-100 pt-16">
  <!-- Konten Utama -->
  <main class="flex-1 ml-64 p-6 ">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Detail Guru</h2>

    <div class="flex items-center justify-center flex-col gap-6 mb-8">
      <?php if ($data['avatar'] && file_exists("../public/uploads/" . $data['avatar'])): ?>
        <img src="/project_tk/public/uploads/<?php echo $data['avatar']; ?>"
          alt="Foto Guru" class="w-40 h-40 object-cover rounded-lg border shadow">
      <?php else: ?>
        <div class="w-40 h-40 flex items-center justify-center bg-blue-600 text-white rounded-lg text-5xl font-bold shadow text-center">
          <?php echo strtoupper(substr($data['nama_guru'], 0, 1)); ?>
        </div>
      <?php endif; ?>
      <div>
        <p class="text-lg font-semibold text-center"><?= $data['nama_guru']; ?></p>
        <p class="text-sm text-gray-600">Kelompok: <?= $data['kelompok']; ?></p>
      </div>
    </div>

  <hr class="h-1 mb-8  mt-10 bg-gray-800 w-full">
    <div class="grid grid-cols-3 gap-8 mb-32 pt-10 justify-center items-center">
      <div class="max-w-lg items-center justify-center bg-blue-400 text-white p-4 rounded-xl shadow-xl hover:bg-blue-300 transition hover:scale-105">
        <div class="text-gray-800">
          <p class="mb-1 ">NIP: <strong><?= $data['nip']; ?></strong></p>
          <p class="mb-1 ">Username: <strong><?= $data['username']; ?></strong></p>
          <p class="mb-1">Email: <strong><?= $data['email']; ?></strong></p>
        </div>
      </div>
      <div class="max-w-lg items-center justify-center bg-lime-400 text-white p-4 rounded-xl shadow-xl hover:bg-lime-300 transition hover:scale-105">
        <div class="text-gray-800">
          <p class="mb-1 text-base">No HP: <strong><?= $data['no_hp']; ?></strong></p>
          <p class="mb-1 text-base">Jenis Kelamin: <strong><?= $data['jenis_kelamin']; ?></strong></p>
          <p class="mb-1 text-base">Alamat: <strong><?= $data['alamat']; ?></strong></p>
      </div>
      </div>
      <div class="max-w-lg items-center justify-center bg-yellow-400 text-white p-4 rounded-xl shadow-xl hover:bg-yellow-300 transition hover:scale-105">
        <div class="text-gray-800">

          <p class="mb-1 text-base">RT / RW: <strong><?= $data['rt']; ?> / <?= $data['rw']; ?></strong></p>
          <p class="mb-1 text-base">Kecamatan: <strong><?= $data['kecamatan']; ?></strong></p>
          <p class="mb-1 text-base">Kode Pos: <strong><?= $data['kode_pos']; ?></strong></p>
        </div>
      </div>
    </div>


    <a href="index.php?url=admin/kelola-guru"
      class="mt-6 inline-block bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">
      ← Kembali
    </a>
  </main>

  <?php include '../app/Views/template/footer.php'; ?>
</div>