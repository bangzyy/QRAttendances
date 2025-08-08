<?php include '../app/Views/template/header_ortu.php'; ?>
<?php include '../app/Views/template/sidebar_ortu.php'; ?>

<?php
require_once '../config/database.php';

$db = new Database();
$conn = $db->getConnection();

$username = $_SESSION['username'];
$stmt = $conn->prepare("SELECT * FROM orangtua WHERE username = ?");
$stmt->execute([$username]);
$ortu = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="flex flex-col min-h-screen bg-gray-50">
  <main class="flex-1 p-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">👨‍👩‍👧 Profil Orang Tua</h1>

    <div class="bg-white shadow rounded-xl p-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Profil Sidebar -->
      <div class="flex flex-col items-center text-center">
        <img src="../public/uploads/<?php echo $ortu['avatar'] ?? 'default.png'; ?>" alt="Avatar" class="w-32 h-32 rounded-full object-cover border-4 border-blue-500 shadow">
        <h2 class="text-xl font-semibold mt-4 text-blue-800"><?php echo $ortu['nama_ortu']; ?></h2>
        <p class="text-gray-500 text-sm">@<?php echo $ortu['username']; ?></p>

        <a href="index.php?url=orangtua/edit-profile" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">✏️ Edit Profil</a>
      </div>

      <!-- Detail Profil -->
      <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm text-gray-700">
        <div>
          <label class="font-medium text-gray-600">ID Orang Tua:</label>
          <div class="bg-gray-100 p-2 rounded"><?php echo $ortu['id_ortu']; ?></div>
        </div>
        <div>
          <label class="font-medium text-gray-600">Tahun Lahir:</label>
          <div class="bg-gray-100 p-2 rounded"><?php echo $ortu['tahun_lahir']; ?></div>
        </div>
        <div>
          <label class="font-medium text-gray-600">Jenjang Pendidikan:</label>
          <div class="bg-gray-100 p-2 rounded"><?php echo $ortu['jenjang_pendidikan']; ?></div>
        </div>
        <div>
          <label class="font-medium text-gray-600">Pekerjaan:</label>
          <div class="bg-gray-100 p-2 rounded"><?php echo $ortu['pekerjaan']; ?></div>
        </div>
        <div>
          <label class="font-medium text-gray-600">Penghasilan:</label>
          <div class="bg-gray-100 p-2 rounded"><?php echo $ortu['penghasilan']; ?></div>
        </div>
        <div>
          <label class="font-medium text-gray-600">No KK:</label>
          <div class="bg-gray-100 p-2 rounded"><?php echo $ortu['no_kk']; ?></div>
        </div>
        <div>
          <label class="font-medium text-gray-600">NIK:</label>
          <div class="bg-gray-100 p-2 rounded"><?php echo $ortu['nik']; ?></div>
        </div>
        <div>
          <label class="font-medium text-gray-600">Email:</label>
          <div class="bg-gray-100 p-2 rounded"><?php echo $ortu['email']; ?></div>
        </div>
        <div class="sm:col-span-2">
          <label class="font-medium text-gray-600">Username:</label>
          <div class="bg-gray-100 p-2 rounded"><?php echo $ortu['username']; ?></div>
        </div>
      </div>
    </div>
  </main>

  <footer class="bg-slate-200 text-black text-center text-sm py-4 mt-auto">
    &copy; <?= date('Y'); ?> TK Negeri Sagarahiang. Hak Cipta Dilindungi.
  </footer>
</div>
