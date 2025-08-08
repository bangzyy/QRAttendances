<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <!-- Tambahkan di header.php atau layout -->
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <style>
    body { font-family: 'Poppins', sans-serif; }
    #sidebar.w-20 .sidebar-label {
      display: none;
    }
  </style>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col w-full">

<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../config/database.php';

$db = new Database();
$conn = $db->getConnection();

$nama = 'Admin';
$avatar = null;

if (isset($_SESSION['username'])) {
  $stmt = $conn->prepare("SELECT nama, avatar FROM admin WHERE username = ?");
  $stmt->execute([$_SESSION['username']]);
  $admin = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($admin) {
    $nama = $admin['nama'];
    $avatar = $admin['avatar'];
  }
}
?>

<!-- HEADER -->
<header class="fixed top-0 left-0 w-full bg-blue-800 text-white flex justify-between items-center px-6 h-16 shadow z-50 rounded-br-full rounded-bl-full">
  <div class="flex items-center gap-4">
    <button id="menu-toggle" class="text-2xl hover:text-gray-300 transition">&#9776;</button>
    <h1 class="text-xl font-semibold">Dashboard Admin</h1>
  </div>
  <div class="flex items-center gap-3">
    <span class="text-sm md:text-base font-medium"><?= $nama ?></span>
    <?php if ($avatar && file_exists("../public/uploads/" . $avatar)) : ?>
      <img src="/project_tk/public/uploads/<?= $avatar ?>" class="w-10 h-10 rounded-full object-cover" />
    <?php else : ?>
      <div class="w-10 h-10 flex items-center justify-center bg-blue-600 rounded-full text-white font-bold text-lg">
        <?= strtoupper(substr($nama, 0, 1)) ?>
      </div>
    <?php endif; ?>
  </div>
</header>