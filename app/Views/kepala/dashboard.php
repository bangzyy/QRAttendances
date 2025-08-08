<?php include '../app/Views/template/header_kepala.php'; ?>
<?php include '../app/Views/template/sidebar_kepala.php'; ?>

<div class="min-h-screen ml-64 p-6">
  <h2 class="text-3xl font-bold mb-6">Dashboard Kepala Sekolah</h2>

  <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">

    <div class="bg-blue-500 text-white p-4 rounded-xl shadow">
      <h3 class="text-lg">Jumlah Admin</h3>
      <p class="text-2xl font-bold"><?= $total_admin ?></p>
    </div>

    <div class="bg-green-500 text-white p-4 rounded-xl shadow">
      <h3 class="text-lg">Jumlah Guru</h3>
      <p class="text-2xl font-bold"><?= $total_guru ?></p>
    </div>

    <div class="bg-orange-500 text-white p-4 rounded-xl shadow">
      <h3 class="text-lg">Jumlah Orang Tua</h3>
      <p class="text-2xl font-bold"><?= $total_ortu ?></p>
    </div>

    <div class="bg-purple-500 text-white p-4 rounded-xl shadow">
      <h3 class="text-lg">Jumlah Siswa</h3>
      <p class="text-2xl font-bold"><?= $total_siswa ?></p>
    </div>

    <div class="bg-yellow-500 text-white p-4 rounded-xl shadow">
      <h3 class="text-lg">Jumlah Bendahara</h3>
      <p class="text-2xl font-bold"><?= $total_bendahara ?></p>
    </div>

  </div>

  <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mt-8">

    <div class="bg-teal-500 text-white p-4 rounded-xl shadow">
      <h3 class="text-lg">Total Pemasukan</h3>
      <p class="text-xl font-bold">Rp <?= number_format($total_pemasukan,0,',','.') ?></p>
    </div>

    <div class="bg-red-500 text-white p-4 rounded-xl shadow">
      <h3 class="text-lg">Total Pengeluaran</h3>
      <p class="text-xl font-bold">Rp <?= number_format($total_pengeluaran,0,',','.') ?></p>
    </div>

    <div class="bg-indigo-500 text-white p-4 rounded-xl shadow">
      <h3 class="text-lg">Saldo Akhir</h3>
      <p class="text-xl font-bold">Rp <?= number_format($saldo,0,',','.') ?></p>
    </div>

  </div>
</div>

<?php include '../app/Views/template/footer.php'; ?>
