<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <title>Login - Sistem TK</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <style>
    body { font-family: 'Poppins', sans-serif; }
  </style>
</head>
<body class="bg-gradient-to-br from-blue-100 via-white to-blue-200 min-h-screen flex items-center justify-center">

  <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-md border-t-4 border-blue-600" data-aos="zoom-in-up">
    <div class="text-center mb-6">
      <img src="../public//assets//img/logotk.png" class="mx-auto w-25 h-20" alt="Logo TK">
      <h2 class="text-2xl font-bold text-blue-800 mt-4">Login TKN Sagarahiang</h2>
      <p class="text-sm text-gray-500">Silakan masuk untuk mengakses akun Anda</p>
    </div>

    <form action="proses_login.php" method="POST" class="space-y-4">
      <div>
        <label class="block text-sm text-gray-700 font-medium">👤 Username</label>
        <input type="text" name="username" required autocomplete="off"
               class="w-full mt-1 border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 transition">
      </div>

      <div>
        <label class="block text-sm text-gray-700 font-medium">🔒 Password</label>
        <input type="password" name="password" required autocomplete="off"
               class="w-full mt-1 border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 transition">
      </div>

      <button type="submit"
              class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 transition duration-200">Masuk</button>
    </form>

    <?php if (isset($_SESSION['error'])): ?>
      <div class="mt-4 text-red-600 text-sm text-center bg-red-100 p-2 rounded">
        <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
      </div>
    <?php endif; ?>

    <div class="text-center mt-6 text-sm text-gray-500">
      &copy; <?= date('Y') ?> TK Negeri Sagarahiang
    </div>
  </div>

</body>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init();
</script>
</html>
