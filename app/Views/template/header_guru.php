<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Title dinamis -->
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Dashboard Guru'; ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/project_akhir_admin_crud/public/assets/favicon.png">

    <!-- Meta SEO -->
    <meta name="description" content="Halaman dashboard khusus guru untuk mengelola data absensi dan siswa di TK.">

    <!-- Google Font (optional biar lebih rapi tampilannya) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Inline custom style jika mau -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="flex flex-col min-h-screen">
