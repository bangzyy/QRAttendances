<?php include '../app/Views/template/header.php'; ?>
<?php include '../app/Views/template/sidebar_admin.php'; ?>

<div class="min-h-screen">


    <div class="ml-64 p-6 pt-20 mb-10">
        <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 shadow-2xl rounded-lg p-6 mb-12 mt-6 " data-aos="fade-right" data-aos-duration="1500">
            <div>
                <span class="text-4xl font-bold mb-2 tracking-tight text-white">Kelola Wali Siswa</span>
            </div>
            <div>
                <p class="font-base text-white">Manajemen Wali Siswa</p>
            </div>
            <div class="flex items-center justify-between mt-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 mt-4 max-w-sm">
                    <div class="flex flex-col gap-4 bg-gradient-to-bl from-blue-600 to-purple-600 p-2 rounded-lg text-white max-w-sm border border-white border-opacity-50 ">
                        <h2 class="text-2xl font-bold"> <?= count(array_filter($data, fn($o) => $o['status_ortu'] == 'aktif')); ?></h2>
                        <p class="text-sm text-blue-100">Jumlah Wali</p>
                    </div>
                </div>
                <div class="bg-white p-4 rounded-lg shadow-md max-w-sm hover:bg-gray-200 transition">
                    <a href="index.php?url=admin/orangtua/create"
                        class="flex items-center justify-center gap-2 ">
                        <span class="text-xl font-bold bg-blue-300 bg-opacity-60 border border-blue-400 rounded-md px-2 py-1 text-blue-900 font-semibold hover:bg-blue-400 transition">+</span>
                        <span>Tambah Wali Siswa</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="bg-white shadow-md rounded-lg p-6 mb-12" data-aos="fade-left" data-aos-duration="1500">
            <div class="flex items-start gap-4">
                <div class="p-2 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl font-bold mb-2">Pencarian Wali Siswa</h2>
                    <p class="text-gray-600 mb-4">Silahkan Cari wali siswa yang terdaftar di sistem.</p>
                </div>
            </div>
            <div class="flex items-center mb-4 mt-6 gap-12 justify-end">
                <form action="index.php" method="GET" class="flex flex-wrap gap-2 items-center">
                    <div class="mr-6">
                        <input type="hidden" name="url" value="admin/orangtua">
                        <input
                            type="text"
                            name="cari"
                            placeholder="Cari nama/no KK/username"
                            value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : ''; ?>"
                            class="border border-black border-opacity-70 p-2 rounded-md w-full focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    </div>
                    <div class="ml-4">
                        <button type="submit" class="bg-gradient-to-r from-blue-600 via-blue-700 to-purple-600 text-white  shadow-xl px-8 py-2 rounded hover:bg-gray-200 transition">
                            <p class="font-bold text-lg"><span>🔍</span> Cari...</p>
                        </button>
                    </div>
                    <div class="ml-4">
                        <a href="index.php?url=admin/orangtua"
                            class="flex items-center gap-2 text-blue-500 text-opacity-70 shadow-xl px-8 py-2 rounded hover:bg-gray-300 transition">

                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>

                            <span class="font-bold text-lg">Reset</span>
                        </a>
                    </div>
                </form>
            </div>
        </div>
        <!-- Modern Data Table -->
        <div class="bg-white/80  backdrop-blur-xl rounded-2xl shadow-2xl border border-white/50 overflow-hidden animate-slide-in-right" data-aos="fade-right" data-aos-duration="1500">
            <div class="bg-gradient-to-r from-slate-800 to-slate-700 px-8 py-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-white/20 rounded-lg">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white">Daftar Wali Siswa</h3>
                    </div>

                    <div class="flex items-center gap-2 text-white/80 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Total: <?= count($data); ?> Wali Siswa</span>
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full border border-gray-300">
                    <thead class="bg-gray-200">
                        <tr class="text-left">
                            <th class="px-3 py-2">Nama</th>
                            <th class="px-3 py-2">No KK</th>
                            <th class="px-3 py-2">Username</th>
                            <th class="px-3 py-2">Email</th>
                            <th class="px-3 py-2">Nama Anak</th>
                            <th class="px-3 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data as $o): ?>
                            <tr class="odd:bg-white even:bg-gray-200 border-t">
                                <td class="px-3 py-2">
                                    <div class="flex flex-col gap-1">
                                        <span>
                                            <strong class="text-gray-800"><?= htmlspecialchars($o['nama_ortu']); ?></strong>
                                        </span>
                                        <span>
                                            <span class="inline-block bg-blue-100 text-blue-700 text-sm font-medium px-3 py-1 rounded-full shadow-sm">
                                                <?= htmlspecialchars($o['nik']); ?>
                                            </span>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-3 py-2 font-mono"><?= htmlspecialchars($o['no_kk']); ?></td>
                                <td class="px-3 py-2"><?= htmlspecialchars($o['username']); ?></td>
                                <td class="px-3 py-2"><?= htmlspecialchars($o['email']); ?></td>
                                <td class="px-3 py-2">
                                    <?php if (!empty($o['anak'])): ?>
                                        <ul class="pl-4 text-sm text-gray-800 space-y-1">
                                            <?php foreach ($o['anak'] as $anak): ?>
                                                <li>
                                            <span class="inline-block bg-green-100 text-green-700 text-sm font-medium px-3 py-1 rounded-full shadow-sm">
                                                     <strong> <?= htmlspecialchars($anak['nama_siswa']); ?> (<?= htmlspecialchars($anak['no_kk']); ?>)</strong>  
                                                   </span> 
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php else: ?>
                                        <p class="text-red-500 text-sm italic">
                                            Siswa Belum Ditambahkan <br>
                                            (Daftarkan siswa dengan no_kk: <strong><?= htmlspecialchars($o['no_kk']); ?></strong>)
                                        </p>
                                    <?php endif; ?>
                                </td>
                                <td class="px-3 py-2 space-x-2">
                                    <a href="index.php?url=admin/orangtua/detail&id=<?= $o['id_ortu']; ?>"
                                        class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded transition">
                                        Detail
                                    </a>
                                    <a href="index.php?url=admin/orangtua/edit&id=<?= $o['id_ortu']; ?>"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded transition">
                                        Edit
                                    </a>
                                    <a href="index.php?url=admin/orangtua/delete&id=<?= $o['id_ortu']; ?>"
                                        onclick="return confirm('Yakin hapus data orang tua ini?')"
                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded transition">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
    <?php include '../app/Views/template/footer.php'; ?>