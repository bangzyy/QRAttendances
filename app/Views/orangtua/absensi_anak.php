<?php include '../app/Views/template/header_ortu.php'; ?>
<?php include '../app/Views/template/sidebar_ortu.php'; ?>

<!-- Layout wrapper -->
<div class="flex flex-col min-h-screen bg-gray-50">

  <!-- Konten utama -->
  <main class="flex-1 p-6">
    <div class="flex flex-col bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 mb-6 bg-white shadow-sm rounded-lg p-4">
      <h2 class="text-2xl font-semibold text-gray-800">👨‍👩‍👧‍👦 Selamat Datang, <?= $orangtua['nama_ortu']; ?>!</h2>
     <p class="text-gray-600 font-semibold">Berikut adalah informasi absensi anak Anda.</p>
     <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
       <?php foreach ($absensiList as $absensi): ?>
  <div class="bg-white p-4 rounded shadow">
    <h3 class="text-lg font-semibold text-gray-800"><?= htmlspecialchars($absensi['nama_siswa']); ?></h3>
<p class="text-gray-600">Status: <?= ucfirst($absensi['status']); ?></p>

  </div>
<?php endforeach; ?>

       
      
     </div>

    </div>
    <h1 class="text-3xl font-bold text-gray-800 mb-6">📅 Absensi Anak</h1>

    <!-- Filter & Sort Section -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 bg-white shadow-sm rounded-lg p-4">
      <form method="GET" action="index.php" class="flex items-center gap-2">
        <input type="hidden" name="url" value="orangtua/absensi">
        <label class="text-sm text-gray-600 font-medium">Pilih Tanggal:</label>
        <input type="date" name="tanggal" value="<?php echo $_GET['tanggal'] ?? ''; ?>" class="border border-gray-300 p-2 rounded focus:ring-2 focus:ring-blue-400">
        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded text-sm font-medium transition">🔍 Cari</button>
      </form>

      <div class="flex gap-2">
        <a href="index.php?url=orangtua/absensi&order=ASC<?php echo isset($_GET['tanggal']) ? '&tanggal=' . $_GET['tanggal'] : ''; ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded text-sm font-medium transition">
          ↑ Tanggal Terlama
        </a>
        <a href="index.php?url=orangtua/absensi&order=DESC<?php echo isset($_GET['tanggal']) ? '&tanggal=' . $_GET['tanggal'] : ''; ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded text-sm font-medium transition">
          ↓ Tanggal Terbaru
        </a>
      </div>
    </div>

    <!-- Tabel Absensi -->
    <div class="overflow-x-auto rounded shadow">
      <table class="w-full min-w-[600px] text-sm text-left bg-white border border-gray-200">
        <thead class="bg-blue-100 text-gray-800">
          <tr>
            <th class="p-3 border">📆 Tanggal</th>
            <th class="p-3 border">⏰ Jam</th>
            <th class="p-3 border">👧 Nama Anak</th>
            <th class="p-3 border">✅ Status</th>
            <th class="p-3 border">⏱ Keterlambatan</th>
          </tr>
        </thead>
        <tbody class="text-gray-700">
          <?php if (!empty($absensiList)) : ?>
            <?php foreach ($absensiList as $absensi) : ?>
              <tr class="hover:bg-gray-50 transition">
                <td class="p-3 border"><?= $absensi['tanggal']; ?></td>
                <td class="p-3 border"><?= $absensi['jam']; ?></td>
                <td class="p-3 border"><?= $absensi['nama_siswa']; ?></td>
                <td class="p-3 border">
                  <span class="px-2 py-1 rounded text-white text-xs font-semibold
                    <?php
                      switch (strtolower($absensi['status'])) {
                        case 'hadir': echo 'bg-green-600'; break;
                        case 'sakit': echo 'bg-yellow-400'; break;
                        case 'izin': echo 'bg-blue-500'; break;
                        case 'alpa': echo 'bg-red-500'; break;
                        default: echo 'bg-gray-500';
                      }
                    ?>">
                    <?= ucfirst($absensi['status']); ?>
                  </span>
                </td>
                <td class="p-3 border text-center">
                  <?= !empty($absensi['keterlambatan']) ? "<span class='text-red-600 font-medium'>{$absensi['keterlambatan']}</span>" : '-' ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else : ?>
            <tr>
              <td colspan="5" class="p-4 text-center text-gray-500">📭 Belum ada data absensi yang tersedia.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-slate-200 text-black text-center text-sm py-4">
    &copy; <?= date('Y'); ?> TK Negeri Sagarahiang. Hak Cipta Dilindungi.
  </footer>

</div>
