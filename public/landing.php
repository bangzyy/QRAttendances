<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Berbasis QR dan Manajemen Tabungan TKN SAGARAHIANG</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body>
    <nav class="fixed top-0 left-0 w-full bg-[#e0e1dd] text-white flex p-8 justify-between items-center px-6 h-16 shadow z-50 rounded-br-full rounded-bl-full" data-aos="fade-down" data-aos-duration="1000">
        <div class="p-2">
            <img src="../public/assets/img/logotk.png" alt="Logo TK Sagarihiang" class="w-12 h-12 rounded-full">
        </div>
        <div class="flex items-center p-2 gap-8">
            <a href="#about" class="text-white bg-[#588157] flex gap-2 items-center px-10 py-2 rounded-full shadow- hover:bg-[#3a5a40] transition">
                <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="20" height="20" viewBox="0 0 48 48">
                    <circle cx="24" cy="26" r="20"></circle>
                    <circle cx="24" cy="24" r="19" fill="#fff"></circle>
                    <path d="M24,44C12.972,44,4,35.028,4,24S12.972,4,24,4s20,8.972,20,20S35.028,44,24,44z M24,6C14.075,6,6,14.075,6,24	s8.075,18,18,18s18-8.075,18-18S33.925,6,24,6z"></path>
                    <circle cx="25" cy="17" r="3"></circle>
                    <path d="M27.728,32.514c-0.15-0.532-0.705-0.841-1.234-0.689L25.521,32.1l1.391-8.48c0.057-0.346-0.071-0.695-0.337-0.922	c-0.266-0.228-0.632-0.3-0.963-0.189l-5.716,1.891c-0.524,0.173-0.809,0.739-0.635,1.263c0.173,0.524,0.74,0.81,1.263,0.635	l4.147-1.372l-1.378,8.403c-0.055,0.338,0.066,0.68,0.321,0.908c0.186,0.166,0.423,0.254,0.666,0.254	c0.091,0,0.183-0.012,0.272-0.038l2.487-0.705C27.57,33.598,27.879,33.045,27.728,32.514z"></path>
                    <path d="M22.392,24.537l-1.184,8.226c-0.214,1.247,0.926,2.301,2.152,1.991l1.711-0.447l0.792-10.85L22.392,24.537z"></path>
                </svg>
                <span class="mt-1">Learn More</span>
            </a>
            <a href="login.php" class="text-gray-700 bg-[#f0f0f0] px-4 py-2 rounded-full shadow-md hover:bg-[#C8C9C7] transition">Login</a>
        </div>

    </nav>
    <section id="hero" class="flex  mb-13 bg-white p-14 shadow-sm border border-b border-gray-300" data-aos="fade-out" data-aos-duration="1500">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-16 items-center w-full">
            <div class="flex flex-col gap-4 mt-12 ml-12 col-span-2">
                <h1 class="text-4xl font-bold text-gray-800">Selamat Datang di TKN Sagarahiang</h1>
                <p class="text-gray-600">Website ini menyediakan sistem absensi berbasis QR dan manajemen tabungan untuk memudahkan administrasi sekolah.</p>
            </div>
            <div class="flex justify-center items-center mt-12 col-start-3">
                <img src="../public/assets/img/hero.jpg" alt="Hero Image" width="450rem" height="300rem" class=" rounded-xl shadow-lg object-cover transition hover:scale-105">
            </div>
            <div class="col-span-1 col-start-2 mt-4">
                <h2 class="text-2xl font-semibold text-gray-800 mb-4 text-center uppercase">Fitur Utama</h2>
                <div class="grid lg:grid-cols-6 md:grid-col-1 gap-5 items-center justify-center">
                    <div class="bg-[#b38b59] col-span-3 text-[#fefefe] rounded-xl shadow-2xl p-2 items-center text-center font-poppins
                         font-bold border-4 border-double transform transition duration-300 hover:scale-110"> Absensi Berbasis Qr </div>
                    <div class="bg-[#588157] col-start-4 col-span-3  text-[#fefefe] rounded-xl shadow-2xl p-2 items-center text-center font-poppins
                         font-bold border-4 border-double transform transition duration-300 hover:scale-110"> Manajemen Tabungan </div>
                    <div class="bg-blue-500 col-start-3 col-span-2   text-white rounded-xl shadow-2xl p-2 items-center text-center font-poppins
                         font-bold border-4 border-double transform transition duration-300 hover:scale-110"> Pantau Siswa </div>
                </div>
            </div>
        </div>
    </section>
    <section id="about" class="bg-gray-100 py-20 px-6 shadow-inner border-t border-gray-300" data-aos="fade-out" data-aos-duration="1500">
        <div class="max-w-6xl mx-auto text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 uppercase">Tentang Kami</h2>
            <p class="mt-4 text-gray-600 max-w-2xl mx-auto">
                TKN Sagarahiang berkomitmen menyediakan layanan pendidikan yang inovatif melalui sistem digital seperti absensi berbasis QR dan manajemen tabungan siswa.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 max-w-6xl mx-auto">
            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                <h3 class="text-xl font-semibold text-center mb-2 text-[#588157]">Absensi QR</h3>
                <p class="text-gray-700 text-sm ">Teknologi QR memudahkan proses absensi secara cepat dan akurat tanpa kertas.</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                <h3 class="text-xl font-semibold text-center mb-2 text-[#b38b59]">Manajemen Tabungan</h3>
                <p class="text-gray-700 text-sm ">Membantu siswa dan orang tua memantau serta mengelola keuangan tabungan sekolah secara real-time.</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                <h3 class="text-xl font-semibold text-center mb-2 text-[#3a5a40]">Visi</h3>
                <p class="text-gray-700 text-sm ">Menjadi lembaga pendidikan yang unggul dan adaptif terhadap perkembangan teknologi.</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                <h3 class="text-xl font-semibold text-center mb-2 text-[#3a5a40]">Misi</h3>
                <p class="text-gray-700 text-sm ">Memberikan layanan pendidikan berkualitas, ramah anak, dan berbasis teknologi informasi.</p>
            </div>
        </div>
    </section>
    <section id="contact" class="bg-white py-16 px-6 shadow-inner border-t border-gray-300" data-aos="fade-out" data-aos-duration="1500">
        <div class="max-w-6xl mx-auto text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 uppercase">Hubungi Kami</h2>
            <p class="mt-4 text-gray-600 max-w-2xl mx-auto">
                Untuk informasi lebih lanjut, silakan hubungi kami melalui No Whatsapp dibawah Ini.
            </p>
        </div>

        <div class="max-w-md mx-auto bg-gray-50 p-8 rounded-xl border border-gray-600 border-opacity-60 shadow-xl hover:shadow-2xl hover:scale-105 transition duration-300" data-aos="fade-right" data-aos-duration="1500">
            <div class="flex items-center mb-6 gap-2">
                <img src="../public/assets/img/wa.png" alt="Logo TKN Sagarahiang" class="w-8 h-8">
                <h1 class="font-bold "> No Whatsapp</h1>
            </div>
            <a href="https://wa.me/0895374073213">
                <p class="text-blue-500">+62-8953-7407-3213</p>
            </a>
        </div>

    </section>
    <footer class="bg-[#f0f0f0] text-gray-800 pt-10 pb-6 mt-16 border-t border-gray-300" data-aos="fade-in" data-aos-duration="1500">
        <div class="max-w-7xl mx-auto px-6 sm:px-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

            <!-- Brand Info -->
            <div>
                <h3 class="text-xl font-semibold mb-3">TKN Sagarahiang</h3>
                <p class="text-sm text-gray-600">Lembaga pendidikan anak usia dini yang adaptif terhadap teknologi dan mendukung kemajuan siswa melalui sistem digital.</p>
            </div>

            <!-- Navigasi -->
            <div>
                <h4 class="text-md font-semibold mb-3">Navigasi</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#hero" class="hover:text-[#588157] transition">Beranda</a></li>
                    <li><a href="#about" class="hover:text-[#588157] transition">Tentang Kami</a></li>
                    <li><a href="#contact" class="hover:text-[#588157] transition">Hubungi Kami</a></li>
                    <li><a href="login.php" class="hover:text-[#588157] transition">Login</a></li>
                </ul>
            </div>

            <!-- Kontak -->
            <div>
                <h4 class="text-md font-semibold mb-3">Kontak</h4>
                <ul class="text-sm space-y-2">
                    <li>📍 Sagarahiang, Indonesia</li>
                    <li>📞 +62 895-3740-73213</li>
                    <li>✉️ email@tknsagarahiang.sch.id</li>
                </ul>
            </div>

            <!-- Sosial Media -->
            <div>
                <h4 class="text-md font-semibold mb-3">Ikuti Kami</h4>
                <div class="flex space-x-4">
                    <a href="#" class="hover:text-[#3a5a40] transition">
                        <svg fill="currentColor" class="w-5 h-5" viewBox="0 0 24 24">
                            <path d="M22,12C22,6.5,17.5,2,12,2S2,6.5,2,12c0,4.8,3.4,8.8,7.9,9.8v-6.9H7v-2.9h2.9V9.5c0-2.8,1.7-4.3,4.1-4.3c1.2,0,2.4,0.2,2.4,0.2v2.6h-1.4c-1.4,0-1.8,0.9-1.8,1.7v2.1H17l-0.5,2.9h-2.4v6.9C18.6,20.8,22,16.8,22,12z" />
                        </svg>
                    </a>
                    <a href="#" class="hover:text-[#3a5a40] transition">
                        <svg fill="currentColor" class="w-5 h-5" viewBox="0 0 24 24">
                            <path d="M22.46 6c-.77.35-1.6.59-2.46.69a4.28 4.28 0 0 0 1.88-2.36 8.42 8.42 0 0 1-2.7 1.03 4.23 4.23 0 0 0-7.21 3.86A12 12 0 0 1 3 4.9a4.2 4.2 0 0 0 1.31 5.63 4.17 4.17 0 0 1-1.91-.53v.05a4.24 4.24 0 0 0 3.4 4.14c-.48.13-.99.15-1.5.06a4.25 4.25 0 0 0 3.95 2.94A8.5 8.5 0 0 1 2 19.54a11.95 11.95 0 0 0 6.29 1.84c7.55 0 11.68-6.26 11.68-11.68 0-.18-.01-.36-.02-.54A8.2 8.2 0 0 0 22.46 6z" />
                        </svg>
                    </a>
                    <a href="#" class="hover:text-[#3a5a40] transition">
                        <svg fill="currentColor" class="w-5 h-5" viewBox="0 0 24 24">
                            <path d="M21.5 0h-19A2.5 2.5 0 0 0 0 2.5v19A2.5 2.5 0 0 0 2.5 24h19a2.5 2.5 0 0 0 2.5-2.5v-19A2.5 2.5 0 0 0 21.5 0zM8 19H5v-9h3v9zm-1.5-10.2c-1 0-1.8-.8-1.8-1.8S5.5 5.2 6.5 5.2 8.3 6 8.3 7s-.8 1.8-1.8 1.8zM20 19h-3v-4.8c0-1.1-.4-1.8-1.3-1.8-.7 0-1.1.5-1.3 1-.1.2-.1.5-.1.8V19h-3v-9h2.9v1.3h.1c.4-.7 1.2-1.4 2.5-1.4 1.8 0 3.2 1.2 3.2 3.9V19z" />
                        </svg>
                    </a>
                </div>
            </div>

        </div>

        <div class="text-center text-sm text-gray-500 mt-8 border-t pt-4">
            &copy; 2025 TKN Sagarahiang. All rights reserved.
        </div>
    </footer>

</body>
<script>
    AOS.init();
</script>

</html>