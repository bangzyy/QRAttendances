<?php include '../app/Views/template/header_ortu.php'; ?>
<?php include '../app/Views/template/sidebar_ortu.php'; ?>

<div class="flex flex-col min-h-screen bg-gray-50">
  <main class="flex-1 p-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">📧 Kontak Wali Kelompok Anak</h1>

    <?php if (!empty($siswaList)) : ?>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($siswaList as $siswa) : ?>
          <?php $guru = $guruList[$siswa['id_guru']]; ?>
          <div class="p-4 bg-white rounded-xl shadow hover:shadow-lg transition duration-300 border border-blue-100">
            <h2 class="text-xl font-semibold text-blue-700 mb-4">
              👧 <?= $siswa['nama_siswa']; ?> <span class="text-sm text-gray-500">(Kelompok <?= $siswa['kelompok']; ?>)</span>
            </h2>

            <!-- Guru Info -->
            <div class="flex items-center space-x-4 mb-4">
              <!-- Avatar -->
              <?php if (!empty($guru['avatar']) && file_exists("../public/uploads/" . $guru['avatar'])) : ?>
                <img src="/project_tk/public/uploads/<?= $guru['avatar']; ?>" alt="<?= $guru['nama_guru']; ?>" class="w-16 h-16 rounded-full object-cover border-2 border-blue-500 shadow">
              <?php else : ?>
                <div class="w-16 h-16 flex items-center justify-center rounded-full bg-blue-100 text-blue-600 font-bold text-2xl">
                  <?= strtoupper(substr($guru['nama_guru'], 0, 1)); ?>
                </div>
              <?php endif; ?>

              <!-- Nama dan Role -->
              <div>
                <p class="text-lg font-bold text-blue-800"><?= $guru['nama_guru']; ?></p>
                <p class="text-sm text-gray-500">Wali Kelompok</p>
              </div>
            </div>

            <!-- Kontak Info -->
            <div class="text-sm space-y-2 text-gray-700">
              <p class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 16 16">
                  <path d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592"/>
                </svg>
                <a href="https://wa.me/62<?= ltrim($guru['no_hp'], '0'); ?>" target="_blank" class="text-blue-600 hover:underline">
                  <?= $guru['no_hp']; ?>
                </a>
              </p>
              <p><strong>Email:</strong> <?= $guru['email']; ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <div class="text-center text-gray-500 bg-white p-6 rounded shadow">Belum ada data anak terdaftar.</div>
    <?php endif; ?>

    <!-- Tombol kembali -->
    <div class="mt-8">
      <a href="index.php?url=orangtua/dashboard" class="inline-block bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition">← Kembali ke Dashboard</a>
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-slate-200 text-black text-center text-sm py-4">
    &copy; <?= date('Y'); ?> TK Negeri Sagarahiang. Hak Cipta Dilindungi.
  </footer>
</div>
