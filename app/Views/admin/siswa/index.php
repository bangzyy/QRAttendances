<?php include '../app/Views/template/header.php'; ?>
<?php include '../app/Views/template/sidebar_admin.php'; ?>

<div class="min-h-screen ">
<div id="main-content" class="min-h-screen mb-12 flex-1 transition-all duration-300 px-4 md:px-8 pt-20 md:ml-64 bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 min-h-screen">
  
  <!-- Animated Header Section -->
  <div class="mb-10 animate-fade-in-up">
    <div class="relative overflow-hidden bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 rounded-2xl shadow-2xl p-8 mb-8">
      <div class="absolute inset-0 bg-black bg-opacity-10"></div>
      <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white bg-opacity-10 rounded-full"></div>
      <div class="absolute bottom-0 left-0 -mb-8 -ml-8 w-32 h-32 bg-white bg-opacity-5 rounded-full"></div>
      
      <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="text-white">
          <div class="flex items-center gap-3 mb-3">
            <div class="p-3 bg-white bg-opacity-20 rounded-xl backdrop-blur-sm">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m3 5.197H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <div>
              <h1 class="text-4xl font-bold mb-2 tracking-tight">Kelola Siswa</h1>
              <p class="text-blue-100 text-lg">Manajemen data siswa yang modern dan efisien</p>
            </div>
          </div>
          
          <!-- Stats Cards -->
          <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
            <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-xl p-4 border border-white border-opacity-30">
              <div class="text-2xl font-bold"><?= count($data); ?></div>
              <div class="text-sm text-blue-100">Total Siswa</div>
            </div>
            <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-xl p-4 border border-white border-opacity-30">
              <div class="text-2xl font-bold"><?= count(array_filter($data, fn($s) => $s['status'] == 'aktif')); ?></div>
              <div class="text-sm text-blue-100">Aktif</div>
            </div>
            <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-xl p-4 border border-white border-opacity-30">
              <div class="text-2xl font-bold"><?= count(array_filter($data, fn($s) => $s['kelompok'] == 'A')); ?></div>
              <div class="text-sm text-blue-100">Kelompok A</div>
            </div>
            <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-xl p-4 border border-white border-opacity-30">
              <div class="text-2xl font-bold"><?= count(array_filter($data, fn($s) => $s['kelompok'] == 'B')); ?></div>
              <div class="text-sm text-blue-100">Kelompok B</div>
            </div>
          </div>
        </div>
        
        <div class="flex flex-col sm:flex-row gap-3">
          <a href="index.php?url=admin/siswa/create" 
             class="group relative overflow-hidden bg-white hover:bg-gray-50 text-gray-900 px-8 py-4 rounded-xl font-semibold shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
            <div class="flex items-center justify-center gap-3">
              <div class="p-2 bg-blue-100 rounded-lg group-hover:bg-blue-200 transition-colors">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
              </div>
              <span>Tambah Siswa</span>
            </div>
          </a>
          
          <button onclick="exportData()" 
                  class="group relative overflow-hidden bg-green-500 hover:bg-green-600 text-white px-8 py-4 rounded-xl font-semibold shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
            <div class="flex items-center justify-center gap-3">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
              </svg>
              <span class="hidden sm:inline">Export Excel</span>
              <span class="sm:hidden">Export</span>
            </div>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Advanced Filter Section -->
  <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-xl border border-white/50 p-8 mb-8 animate-slide-in-left">
    <div class="flex items-center gap-3 mb-6">
      <div class="p-2 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
        </svg>
      </div>
      <h3 class="text-xl font-bold text-gray-900">Filter & Pencarian Advanced</h3>
    </div>
    
    <form method="GET" action="index.php" class="space-y-6">
      <input type="hidden" name="url" value="admin/siswa">
      
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">
        <!-- Kelompok Filter -->
        <div class="group">
          <label class="block text-sm font-semibold text-gray-700 mb-2 group-hover:text-blue-600 transition-colors">
            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
            Kelompok
          </label>
          <select name="kelompok" class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all duration-200 bg-white hover:border-gray-300">
            <option value="">🎯 Semua Kelompok</option>
            <option value="A" <?= isset($_GET['kelompok']) && $_GET['kelompok'] == 'A' ? 'selected' : ''; ?>>📚 Kelompok A</option>
            <option value="B" <?= isset($_GET['kelompok']) && $_GET['kelompok'] == 'B' ? 'selected' : ''; ?>>📖 Kelompok B</option>
          </select>
        </div>

        <!-- Gender Filter -->
        <div class="group">
          <label class="block text-sm font-semibold text-gray-700 mb-2 group-hover:text-pink-600 transition-colors">
            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            Jenis Kelamin
          </label>
          <select name="jenis_kelamin" class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:ring-4 focus:ring-pink-100 focus:border-pink-500 transition-all duration-200 bg-white hover:border-gray-300">
            <option value="">👥 Semua Gender</option>
            <option value="L" <?= isset($_GET['jenis_kelamin']) && $_GET['jenis_kelamin'] == 'L' ? 'selected' : ''; ?>>👨 Laki-Laki</option>
            <option value="P" <?= isset($_GET['jenis_kelamin']) && $_GET['jenis_kelamin'] == 'P' ? 'selected' : ''; ?>>👩 Perempuan</option>
          </select>
        </div>

        <!-- Search -->
        <div class="group">
          <label class="block text-sm font-semibold text-gray-700 mb-2 group-hover:text-green-600 transition-colors">
            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            Pencarian
          </label>
          <div class="relative">
            <input type="text" name="cari" placeholder="🔍 Ketik nama siswa..." 
                   value="<?= $_GET['cari'] ?? ''; ?>" 
                   class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 pr-12 focus:ring-4 focus:ring-green-100 focus:border-green-500 transition-all duration-200 bg-white hover:border-gray-300">
            <div class="absolute right-3 top-3 text-gray-400">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
            </div>
          </div>
        </div>

        <!-- Filter Button -->
        <div class="group">
          <label class="block text-sm font-semibold text-gray-700 mb-2 opacity-0">Action</label>
          <button type="submit" 
                  class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 hover:shadow-lg">
            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
            </svg>
            Filter Data
          </button>
        </div>

        <!-- Reset Button -->
        <div class="group">
          <label class="block text-sm font-semibold text-gray-700 mb-2 opacity-0">Reset</label>
          <a href="index.php?url=admin/siswa" 
             class="w-full bg-gradient-to-r from-gray-100 to-gray-200 hover:from-gray-200 hover:to-gray-300 text-gray-700 px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 hover:shadow-lg flex items-center justify-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
            </svg>
            Reset Filter
          </a>
        </div>
      </div>
    </form>
  </div>

  <!-- Modern Data Table -->
  <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-2xl border border-white/50 overflow-hidden animate-slide-in-right">
    <div class="bg-gradient-to-r from-slate-800 to-slate-700 px-8 py-6">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
          <div class="p-2 bg-white/20 rounded-lg">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
            </svg>
          </div>
          <h3 class="text-xl font-bold text-white">Daftar Siswa</h3>
        </div>
        
        <div class="flex items-center gap-2 text-white/80 text-sm">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
          <span>Total: <?= count($data); ?> siswa</span>
        </div>
      </div>
    </div>
    
    <div class="overflow-x-auto">
      <table class="min-w-full">
        <thead class="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
          <tr>
            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
              <div class="flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                </svg>
                NISN
              </div>
            </th>
            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
              <div class="flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                Nama Siswa
              </div>
            </th>
            <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Gender</th>
            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Tempat, Tgl Lahir</th>
            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Alamat</th>
            <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Kelompok</th>
            <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">QR Code</th>
            <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Aksi</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-100">
          <?php foreach ($data as $index => $s): ?>
            <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-300 group">
              <td class="px-6 py-5 whitespace-nowrap">
                <div class="flex items-center">
                  <div class="w-2 h-8 bg-gradient-to-b from-blue-500 to-purple-600 rounded-full mr-3 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                  <span class="text-sm font-bold text-gray-900 font-mono"><?= $s['nisn']; ?></span>
                </div>
              </td>
             <td class="px-6 py-5 whitespace-nowrap">
  <div class="flex items-center">
    <?php if (!empty($s['foto'])): ?>
      <img src="uploads/<?= $s['foto']; ?>" alt="Foto Profil" class="w-12 h-12 rounded-full object-cover mr-4">
    <?php else: ?>
      <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full flex items-center justify-center text-white font-bold text-lg mr-4">
        <?= strtoupper(substr($s['nama_siswa'], 0, 1)); ?>
      </div>
    <?php endif; ?>
    <div>
      <div class="text-sm font-semibold text-gray-900"><?= $s['nama_siswa']; ?></div>
      <div class="text-xs text-gray-500">NIK: <?= $s['nik']; ?></div>
    </div>
  </div>
</td>
              <td class="px-6 py-5 whitespace-nowrap text-center">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold <?= $s['jenis_kelamin'] == 'L' ? 'bg-blue-200 text-blue-800 border border-blue-300' : 'bg-pink-200 text-pink-800 border border-pink-300'; ?>">
                  <?= $s['jenis_kelamin'] == 'L' ? '👨 Laki-laki' : '👩 Perempuan'; ?>
                </span>
              </td>
              <td class="px-6 py-5 whitespace-nowrap">
                <div class="text-sm text-gray-900 font-medium"><?= $s['tempat_lahir']; ?></div>
                <div class="text-xs text-gray-500"><?= date('d F Y', strtotime($s['tgl_lahir'])); ?></div>
              </td>
              <td class="px-6 py-5">
                <div class="text-sm text-gray-900 max-w-xs" title="<?= $s['alamat']; ?>">
                  <?= strlen($s['alamat']) > 30 ? substr($s['alamat'], 0, 30) . '...' : $s['alamat']; ?>
                </div>
              </td>
              <td class="px-6 py-5 whitespace-nowrap text-center">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-200 text-emerald-800 border border-emerald-300">
                  📚 Kelompok <?= $s['kelompok']; ?>
                </span>
              </td>
              <td class="px-6 py-5 whitespace-nowrap text-center">
                <div class="flex justify-center">
                  <div class="relative group/qr">
                    <img src="<?= $s['qr_code']; ?>" alt="QR <?= $s['nisn']; ?>" 
                         class="w-14 h-14 rounded-xl border-2 border-gray-200 shadow-md hover:shadow-lg transition-all duration-200 cursor-pointer" 
                         onclick="showQRModal('<?= $s['qr_code']; ?>', '<?= $s['nama_siswa']; ?>', '<?= $s['nisn']; ?>')" />
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover/qr:bg-opacity-20 rounded-xl transition-all duration-200 flex items-center justify-center">
                      <svg class="w-5 h-5 text-white opacity-0 group-hover/qr:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                      </svg>
                    </div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-5 whitespace-nowrap">
                <div class="space-y-3">
                  <!-- Action Buttons -->
                  <div class="flex flex-wrap justify-center gap-2">
                    <a href="index.php?url=admin/siswa/detail&id=<?= $s['id_siswa']; ?>" 
                       class="inline-flex items-center px-3 py-2 text-xs font-semibold text-white bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-md hover:shadow-lg">
                      <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                      </svg>
                      Detail
                    </a>
                    <a href="index.php?url=admin/siswa/edit&id=<?= $s['id_siswa']; ?>" 
                       class="inline-flex items-center px-3 py-2 text-xs font-semibold text-white bg-gradient-to-r from-yellow-500 to-orange-600 hover:from-yellow-600 hover:to-orange-700 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-md hover:shadow-lg">
                      <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                      </svg>
                      Edit
                    </a>
                    <a href="index.php?url=admin/siswa/delete&id=<?= $s['id_siswa']; ?>" 
                       onclick="return confirm('⚠️ Apakah Anda yakin ingin menghapus siswa <?= $s['nama_siswa']; ?>?')" 
                       class="inline-flex items-center px-3 py-2 text-xs font-semibold text-white bg-gradient-to-r from-red-500 to-pink-600 hover:from-red-600 hover:to-pink-700 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-md hover:shadow-lg">
                      <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                      </svg>
                      Hapus
                    </a>
                  </div>

                  <!-- Status Form -->
                  <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl p-4 border border-gray-200">
                    <form action="index.php?url=admin/siswa/ubah-status" method="POST" class="space-y-3">
                      <input type="hidden" name="id_siswa" value="<?= $s['id_siswa']; ?>" />
                      
                      <div class="text-xs font-semibold text-gray-600 mb-2 flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Update Status
                      </div>
                      
                      <select name="status" class="w-full text-xs border-2 border-gray-200 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all bg-white" required>
                        <option disabled selected>🎯 Pilih Status</option>
                        <option value="aktif" <?= $s['status'] == 'aktif' ? 'selected' : '' ?>>✅ Aktif</option>
                        <option value="tidak aktif" <?= $s['status'] == 'tidak aktif' ? 'selected' : '' ?>>❌ Tidak Aktif</option>
                        <option value="lulus" <?= $s['status'] == 'lulus' ? 'selected' : '' ?>>🎓 Lulus</option>
                      </select>
                      
                      <input type="text" name="melanjutkan_ke" placeholder="🎯 Melanjutkan ke mana..." 
                             class="w-full text-xs border-2 border-gray-200 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all bg-white" />
                      
                      <button type="submit" 
                              class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white px-3 py-2 text-xs rounded-lg font-semibold transition-all duration-200 transform hover:scale-105 shadow-md hover:shadow-lg">
                        <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        Update Status
                      </button>
                    </form>
                  </div>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    
    <!-- Empty State -->
    <?php if (empty($data)): ?>
      <div class="text-center py-16">
        <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
          <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
          </svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">Tidak Ada Data Siswa</h3>
        <p class="text-gray-500 mb-6">Belum ada siswa yang terdaftar atau tidak ada yang sesuai dengan filter.</p>
        <a href="index.php?url=admin/siswa/create" 
           class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-200 transform hover:scale-105">
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
          </svg>
          Tambah Siswa Pertama
        </a>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- QR Code Modal -->
<div id="qrModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden items-center justify-center z-50" onclick="closeQRModal()">
  <div class="bg-white rounded-2xl p-8 max-w-md mx-4 transform transition-all duration-300 scale-95" onclick="event.stopPropagation()">
    <div class="text-center">
      <div class="mb-4">
        <img id="modalQRImage" src="" alt="QR Code" class="w-48 h-48 mx-auto rounded-xl border-4 border-gray-200 shadow-lg" />
      </div>
      <h3 id="modalStudentName" class="text-xl font-bold text-gray-900 mb-2"></h3>
      <p id="modalStudentNISN" class="text-gray-600 mb-6"></p>
      <button onclick="closeQRModal()" 
              class="bg-gray-100 hover:bg-gray-200 text-gray-800 px-6 py-3 rounded-lg font-semibold transition-all duration-200">
        Tutup
      </button>
    </div>
  </div>
</div>

<style>
@keyframes fade-in-up {
  0% {
    opacity: 0;
    transform: translateY(30px);
  }
  100% {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes slide-in-left {
  0% {
    opacity: 0;
    transform: translateX(-30px);
  }
  100% {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes slide-in-right {
  0% {
    opacity: 0;
    transform: translateX(30px);
  }
  100% {
    opacity: 1;
    transform: translateX(0);
  }
}

.animate-fade-in-up {
  animation: fade-in-up 0.6s ease-out;
}

.animate-slide-in-left {
  animation: slide-in-left 0.8s ease-out;
}

.animate-slide-in-right {
  animation: slide-in-right 1s ease-out;
}

/* Custom scrollbar */
.overflow-x-auto::-webkit-scrollbar {
  height: 8px;
}

.overflow-x-auto::-webkit-scrollbar-track {
  background: #f1f5f9;
  border-radius: 4px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
  background: linear-gradient(to right, #3b82f6, #8b5cf6);
  border-radius: 4px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
  background: linear-gradient(to right, #2563eb, #7c3aed);
}

/* Glassmorphism effect */
.backdrop-blur-xl {
  backdrop-filter: blur(20px);
}
</style>

<script>
// QR Modal Functions
function showQRModal(qrSrc, studentName, nisn) {
  const modal = document.getElementById('qrModal');
  const qrImage = document.getElementById('modalQRImage');
  const nameElement = document.getElementById('modalStudentName');
  const nisnElement = document.getElementById('modalStudentNISN');
  
  qrImage.src = qrSrc;
  nameElement.textContent = studentName;
  nisnElement.textContent = 'NISN: ' + nisn;
  
  modal.classList.remove('hidden');
  modal.classList.add('flex');
  
  // Add animation
  setTimeout(() => {
    modal.querySelector('div').classList.add('scale-100');
    modal.querySelector('div').classList.remove('scale-95');
  }, 10);
}

function closeQRModal() {
  const modal = document.getElementById('qrModal');
  const modalContent = modal.querySelector('div');
  
  modalContent.classList.add('scale-95');
  modalContent.classList.remove('scale-100');
  
  setTimeout(() => {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }, 200);
}

// Export Function
function exportData() {
  // Implement export functionality
  alert('🚀 Fitur export sedang dalam pengembangan!');
}

// Enhanced interactions
document.addEventListener('DOMContentLoaded', function() {
  // Add hover effects to table rows
  const tableRows = document.querySelectorAll('tbody tr');
  tableRows.forEach((row, index) => {
    row.style.animationDelay = (index * 50) + 'ms';
  });
  
  // Smooth scroll for mobile
  if (window.innerWidth < 768) {
    const table = document.querySelector('.overflow-x-auto');
    let isDown = false;
    let startX;
    let scrollLeft;
    
    table.addEventListener('mousedown', (e) => {
      isDown = true;
      startX = e.pageX - table.offsetLeft;
      scrollLeft = table.scrollLeft;
    });
    
    table.addEventListener('mouseleave', () => {
      isDown = false;
    });
    
    table.addEventListener('mouseup', () => {
      isDown = false;
    });
    
    table.addEventListener('mousemove', (e) => {
      if (!isDown) return;
      e.preventDefault();
      const x = e.pageX - table.offsetLeft;
      const walk = (x - startX) * 2;
      table.scrollLeft = scrollLeft - walk;
    });
  }
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
  // Ctrl/Cmd + K for search focus
  if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
    e.preventDefault();
    const searchInput = document.querySelector('input[name="cari"]');
    searchInput.focus();
    searchInput.select();
  }
  
  // Escape to close modal
  if (e.key === 'Escape') {
    closeQRModal();
  }
});
</script>
</div>
<?php include '../app/Views/template/footer.php'; ?>