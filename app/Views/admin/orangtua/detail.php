<?php include '../app/Views/template/header.php'; ?>
<?php include '../app/Views/template/sidebar_admin.php'; ?>

<div class="ml-64 p-6 pt-20 min-h-screen">
    <h2 class="text-2xl font-semibold mb-8">Detail Wali Siswa <?= $data['nama_siswa']; ?></h2>


        <?php if (!empty($data['avatar'])): ?>
    <div class="mb-8 flex justify-center">
        <img src="<?= '../public/uploads/' . $data['avatar'] ?>" alt="Avatar" class="w-40 h-42 object-fill rounded-lg border border-gray-800 shadow-2xl">
    </div>
    <div class="mb-10">
    <p>Nama: <strong><?= $data['nama_ortu'] ?></strong> </p>
    <p>Usia: <strong>60 Tahun</strong></p>
        </div>
<?php endif; ?>
  <hr class="h-1 mb-8 bg-gray-800 w-full">

<div class="grid grid-cols-2 gap-8 p-12">
<div class="bg-blue-300 pt-6 pb-6 rounded-lg max-w-lg shadow-xl pr-4 pl-4 gap-12 transition-all hover:bg-blue-400 hover:shadow-2xl hover:scale-105">
    <p class="mb-1"><strong>Nama:</strong> <?= $data['nama_ortu'] ?></p>
    <p class="mb-1"><strong>Nama Anak:</strong> <?= $data['nama_siswa'] ?? '-' ?></p>
    <p class="mb-1"><strong>Tahun Lahir:</strong> <?= $data['tahun_lahir'] ?></p>
    <p class="mb-1"><strong>Pendidikan:</strong> <?= $data['jenjang_pendidikan'] ?></p>
    <p class="mb-1"><strong>Pekerjaan:</strong> <?= $data['pekerjaan'] ?></p>
</div>
<div class="bg-lime-300 pt-6 pb-6 rounded-lg max-w-lg shadow-xl pr-4 pl-4 gap-12 transition-all hover:bg-lime-400 hover:shadow-2xl hover:scale-105">
    <p class="mb-1"><strong>Penghasilan:</strong> <?= $data['penghasilan'] ?></p>
    <p class="mb-1"><strong>No KK:</strong> <?= $data['no_kk'] ?></p>
    <p class="mb-1"><strong>Nik:</strong> <?= $data['nik'] ?></p>
    <p class="mb-1"><strong>Username:</strong> <?= $data['username'] ?></p>
    <p class="mb-1"><strong>Email:</strong> <?= $data['email'] ?></p>
</div>
</div>
      

        <a href="index.php?url=admin/orangtua" class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
            Kembali
        </a>
    </div>
</div>

<?php include '../app/Views/template/footer.php'; ?>
