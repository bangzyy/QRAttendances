<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Orang Tua</title>

  <!-- Font & Tailwind -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Custom Tailwind Config -->
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#1e40af',   // biru tua
            secondary: '#2563eb', // biru sedang
            danger: '#dc2626',    // merah
            slate: tailwind.colors.slate
          },
          fontFamily: {
            poppins: ['Poppins', 'sans-serif']
          },
          spacing: {
            '128': '32rem'
          }
        }
      }
    };
  </script>

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <!-- Custom Style -->
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }
  </style>
</head>
