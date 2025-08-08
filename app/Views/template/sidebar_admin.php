
<!-- SIDEBAR -->
<aside id="sidebar" class="fixed top-0 left-0 pt-16 h-screen w-64 overflow-hidden bg-blue-800 text-white transition-all duration-300 z-40 flex flex-col justify-between">
  <div>
    <!-- Profile -->
    <div class="p-4 flex items-center gap-3 border-b border-blue-700">
      <a href="index.php?url=admin/profile">
        <?php if ($avatar && file_exists("../public/uploads/" . $avatar)) : ?>
          <img src="/project_tk/public/uploads/<?= $avatar ?>" class="w-12 h-12 rounded-full object-cover" />
        <?php else : ?>
          <div class="w-12 h-12 flex items-center justify-center bg-blue-600 rounded-full text-white font-bold text-lg">
            <?= strtoupper(substr($nama, 0, 1)) ?>
          </div>
        <?php endif; ?>
      </a>
      <div class="sidebar-label">
        <div class="font-semibold text-lg"><?= $nama ?></div>
        <div class="text-sm"><?= $_SESSION['username'] ?? 'Username' ?></div>
      </div>
    </div>

    <!-- Menu Navigasi -->
    <nav class="mt-4 space-y-2">
      <?php
      $menu = [
        "Dashboard" => ["admin/dashboard", "fas fa-home"],
        "Kelola Guru" => ["admin/kelola-guru", "fas fa-user-tie"],
        "Kelola Siswa" => ["admin/siswa", "fas fa-user-graduate"],
        "Wali Siswa" => ["admin/orangtua", "fas fa-users"],
        "Kelola Alumni" => ["admin/alumni", "fas fa-user-clock"],
        "Kelola Bendahara" => ["admin/bendahara", "fas fa-wallet"],
        "Data KK" => ["admin/kartu-keluarga", "fas fa-id-card"],
        "Laporan Tabungan" => ["admin/laporan/laporan-tabungan", "fas fa-book"],
        "Laporan Absensi" => ["admin/laporan/laporan-absensi", "fas fa-clipboard-list"],
      ];

      $headers = [
        "Guru" => 1,
        "Siswa" => 4,
        "Bendahara" => 5,
        "Data Master" => 6,
        "Laporan" => 7,
      ];

      $i = 0;
      foreach ($menu as $label => [$url, $icon]) {
        if (in_array($i, $headers)) {
          echo '<hr class="my-3 border-blue-700">';
          echo '<div class="px-4 text-xs font-semibold text-gray-300 uppercase tracking-wide">' . array_search($i, $headers) . '</div>';
        }
        echo <<<HTML
        <a href="index.php?url={$url}" class="flex items-center p-3 hover:bg-blue-700 transition">
          <i class="{$icon} w-6 text-lg"></i>
          <span class="sidebar-label ml-3 text-white/80 group-hover:text-white">{$label}</span>
        </a>
        HTML;
        $i++;
      }
      ?>
    </nav>
  </div>

  <!-- Logout -->
  <a href="/project_tk/public/landing.php" class="flex items-center p-3 bg-red-800 hover:bg-red-700 transition">
    <i class="fas fa-sign-out-alt w-6 text-lg"></i>
    <span class="sidebar-label ml-3 text-white/80 group-hover:text-white">Logout</span>
  </a>
</aside>