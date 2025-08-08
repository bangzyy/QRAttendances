<?php include '../app/Views/template/header_ortu.php'; ?>
<?php include '../app/Views/template/sidebar_ortu.php'; ?>

<!-- Wrapper Flex Layout -->
<div class="flex flex-col min-h-screen bg-gray-50">

  <!-- Konten utama -->
  <main class="flex-1 p-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">💰 Tabungan Anak</h1>

    <!-- Filter dan Sorting -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 bg-white shadow rounded-lg p-4">
      <form method="GET" action="index.php" class="flex items-center gap-2">
        <input type="hidden" name="url" value="orangtua/tabungan">
        <label class="text-sm text-gray-600 font-medium">Tanggal:</label>
        <input type="date" name="tanggal" value="<?= $_GET['tanggal'] ?? ''; ?>" class="border border-gray-300 p-2 rounded focus:ring-2 focus:ring-blue-400">
        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded text-sm font-medium transition">🔍 Cari</button>
      </form>

      <div class="flex gap-2">
        <a href="index.php?url=orangtua/tabungan&order=ASC<?= isset($_GET['tanggal']) ? '&tanggal=' . $_GET['tanggal'] : ''; ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded text-sm font-medium transition">
          ↑ Tanggal Terlama
        </a>
        <a href="index.php?url=orangtua/tabungan&order=DESC<?= isset($_GET['tanggal']) ? '&tanggal=' . $_GET['tanggal'] : ''; ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded text-sm font-medium transition">
          ↓ Tanggal Terbaru
        </a>
      </div>
    </div>

    <!-- Tabel Tabungan -->
    <div class="overflow-x-auto shadow rounded bg-white">
      <table class="w-full min-w-[700px] text-sm text-left border border-gray-200">
        <thead class="bg-blue-100 text-gray-800">
          <tr>
            <th class="p-3 border">📆 Tanggal</th>
            <th class="p-3 border">👧 Nama Anak</th>
            <th class="p-3 border">💳 Jenis Transaksi</th>
            <th class="p-3 border">💵 Jumlah</th>
            <th class="p-3 border">💰 Saldo</th>
            <th class="p-3 border">📝 Keterangan</th>
          </tr>
        </thead>
        <tbody class="text-gray-700">
          <?php
          $totalSetoran = 0;
          $totalTarikan = 0;
          $saldoAkhir   = 0;

          if (!empty($tabunganList)) :
            foreach ($tabunganList as $tabungan) :
              if ($tabungan['jenis_transaksi'] === 'Setor') {
                $totalSetoran += $tabungan['jumlah'];
              } elseif ($tabungan['jenis_transaksi'] === 'Tarik') {
                $totalTarikan += $tabungan['jumlah'];
              }
              $saldoAkhir = $tabungan['saldo'];
          ?>
              <tr class="hover:bg-gray-50 transition">
                <td class="p-3 border"><?= $tabungan['tanggal']; ?></td>
                <td class="p-3 border"><?= $tabungan['nama_siswa']; ?></td>
                <td class="p-3 border"><?= $tabungan['jenis_transaksi']; ?></td>
                <td class="p-3 border text-green-700 font-semibold">Rp. <?= number_format($tabungan['jumlah'], 0, ',', '.'); ?></td>
                <td class="p-3 border text-blue-700">Rp. <?= number_format($tabungan['saldo'], 0, ',', '.'); ?></td>
                <td class="p-3 border"><?= $tabungan['keterangan']; ?></td>
              </tr>
          <?php
            endforeach;
          else : ?>
            <tr>
              <td colspan="6" class="p-4 text-center text-gray-500">📭 Belum ada data tabungan yang tersedia.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Rekap Total -->
    <div class="mt-6 bg-white p-4 rounded shadow-sm space-y-2 text-sm">
      <p class="font-semibold text-green-700">✔️ Total Setoran: Rp. <?= number_format($totalSetoran, 0, ',', '.'); ?></p>
      <p class="font-semibold text-red-600">❌ Total Penarikan: Rp. <?= number_format($totalTarikan, 0, ',', '.'); ?></p>
      <p class="font-semibold text-blue-800">💼 Saldo Akhir: Rp. <?= number_format($saldoAkhir, 0, ',', '.'); ?></p>
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-slate-200 text-black text-center text-sm py-4">
    &copy; <?= date('Y'); ?> TK Negeri Sagarahiang. Hak Cipta Dilindungi.
  </footer>
</div>
