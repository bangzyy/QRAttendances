<?php include '../app/Views/template/header.php'; ?>
<?php include '../app/Views/template/sidebar_admin.php'; ?>

<div class="flex flex-col min-h-screen ml-64 bg-gray-50">
    <main class="flex-1 pt-20 px-10">
        <!-- Header Section -->
        <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 shadow-2xl rounded-xl p-16 mb-10" data-aos="fade-left" data-aos-duration="1500">
            <div>
                <h1 class="text-4xl font-bold text-white mb-1">Kelola Guru</h1>
                <p class="text-white">Manajemen Guru Kelas</p>
            </div>
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between mt-6 gap-6">
                <!-- Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    <div class="bg-white/20 backdrop-blur-sm p-4 rounded-lg text-white border border-white/30">
                        <h2 class="text-2xl font-bold"><?= count($data); ?></h2>
                        <p class="text-sm text-blue-100">Jumlah Guru TK</p>
                    </div>
                    <div class="bg-white/20 backdrop-blur-sm p-4 rounded-lg text-white border border-white/30">
                        <h2 class="text-2xl font-bold"><?= count(array_filter($data, fn($g) => $g['kelompok'] == 'A')); ?></h2>
                        <p class="text-sm text-blue-100">Jumlah Guru A</p>
                    </div>
                    <div class="bg-white/20 backdrop-blur-sm p-4 rounded-lg text-white border border-white/30">
                        <h2 class="text-2xl font-bold"><?= count(array_filter($data, fn($g) => $g['kelompok'] == 'B')); ?></h2>
                        <p class="text-sm text-blue-100">Jumlah Guru B</p>
                    </div>
                </div>
                <!-- Add Guru Button -->
                <a href="index.php?url=admin/tambah-guru" class="inline-flex items-center gap-2 bg-white text-blue-700 font-semibold px-4 py-2 rounded-lg shadow hover:bg-gray-100 transition">
                    <span class="text-2xl font-bold bg-blue-100 text-blue-800 px-2 py-0.5 rounded">+</span>
                    Tambah Guru
                </a>
            </div>
        </div>
        <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-2xl border border-white/50 overflow-hidden animate-slide-in-right" data-aos="fade-right" data-aos-duration="2000">
            <div class="bg-gradient-to-r from-slate-800 to-slate-700 px-8 py-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-white/20 rounded-lg">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white">Daftar Guru Kelas</h3>
                    </div>
                    <div class="flex items-center gap-2 text-white/80 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Total: <?= count($data); ?> Guru Kelas</span>
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-300 shadow-sm rounded-sm overflow-hidden ">
                    <thead class="bg-gray-200 text-gray-700 w-full">
                        <tr class="text-center">
                            <th class="px-4 py-3 text-left">NIP</th>
                            <th class="px-4 py-3 text-left">Nama</th>
                            <th class="px-4 py-3 text-left">Kelompok</th>
                            <th class="px-4 py-3 text-left">Username</th>
                            <th class="px-4 py-3 text-left">Email</th>
                            <th class="px-4 py-3 text-left">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($data as $g): ?>
                            <tr class="hover:bg-gray-50 transition-all">
                                <td class="px-4 py-3 font-medium text-gray-700"><?= $g['nip']; ?></td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-col gap-1">
                                        <!-- Nama Guru -->
                                        <span class="text-gray-800 font-semibold">
                                            <?= $g['nama_guru']; ?>
                                        </span>
                                        <!-- No HP -->
                                        <span class="inline-block items-center bg-green-100 text-green-700 text-sm font-medium px-3 py-1 rounded-full shadow-sm w-fit">
                                            <?= $g['no_hp']; ?>
                                        </span>
                                    </div>
                                </td>
                                <!-- Kelompok -->
                                <td class="px-4 py-3 text-gray-700 "><?= $g['kelompok']; ?></td>
                                <!-- Username -->
                                <td class="px-4 py-3 text-gray-700 "><?= $g['username']; ?></td>
                                <!-- Email -->
                                <td class="px-4 py-3 text-gray-700"><?= $g['email']; ?></td>
                                <!-- Aksi -->
                                <td class="px-4 py-3 space-x-1">
                                    <a href="index.php?url=admin/detail-guru&id=<?= $g['id_guru']; ?>"
                                        class="bg-green-500 hover:bg-green-600 text-white text-sm px-3 py-1.5 rounded shadow-sm transition">
                                        Detail
                                    </a>
                                    <a href="index.php?url=admin/edit-guru&id=<?= $g['id_guru']; ?>"
                                        class="bg-yellow-400 hover:bg-yellow-500 text-white text-sm px-3 py-1.5 rounded shadow-sm transition">
                                        Edit
                                    </a>
                                    <a href="index.php?url=admin/hapus-guru&id=<?= $g['id_guru']; ?>"
                                        onclick="return confirm('Yakin hapus guru ini?')"
                                        class="bg-red-500 hover:bg-red-600 text-white text-sm px-3 py-1.5 rounded shadow-sm transition">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
    </main>
    <?php include '../app/Views/template/footer.php'; ?>
</div>