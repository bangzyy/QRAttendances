<?php include '../app/Views/template/header_kepala.php'; ?>
<?php include '../app/Views/template/sidebar_kepala.php'; ?>

<?php $baseURL = 'http://localhost/project_tk/public'; ?>

<div class="min-h-screen ml-64 p-8 bg-gray-50">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">📄 Detail Siswa</h2>

    <div class="flex flex-wrap items-start gap-6 mb-6">
        <!-- Kartu Foto & QR -->
        <div class="bg-white shadow p-4 rounded-lg w-full md:w-1/3 border border-gray-200">
            <!-- Foto Siswa -->
            <img src="<?= !empty($detail['foto']) ? $baseURL . '/uploads/' . $detail['foto'] : $baseURL . '/uploads/default-avatar.png'; ?>"
                alt="Foto Siswa"
                class="w-40 h-40 mx-auto object-cover rounded-full border mb-4">

            <!-- QR -->
            <?php
            $qrFileName = $detail['nisn'] . ".png";
            $qrFilePath = $_SERVER['DOCUMENT_ROOT'] . '/project_tk/public/uploads/qrcode/' . $qrFileName;
            if (file_exists($qrFilePath)) :
            ?>
                <div class="text-center">
                    <img src="<?= $baseURL ?>/uploads/qrcode/<?= $qrFileName ?>" alt="QR Code" class="w-28 h-28 mx-auto border mb-2">
                    <a href="<?= $baseURL ?>/uploads/qrcode/<?= $qrFileName ?>" download
                        class="inline-block bg-green-600 text-white text-sm px-3 py-1 rounded hover:bg-green-700 transition">
                        ⬇️ Unduh QR
                    </a>
                </div>
            <?php else : ?>
                <p class="text-center text-sm text-gray-500">QR Code belum tersedia</p>
            <?php endif; ?>
        </div>

        <!-- Tabel Informasi -->
        <div class="w-full md:flex-1">
            <div class="flex gap-2 mb-4">
                <a href="index.php?url=kepala/exportDetailSiswaPDF&id=<?= $detail['id_siswa'] ?>"
                    target="_blank"
                    class="px-4 py-2 bg-red-600 text-white rounded text-sm hover:bg-red-700 transition">📄 Export PDF</a>
                <a href="index.php?url=kepala/exportDetailSiswaExcel&id=<?= $detail['id_siswa'] ?>"
                    target="_blank"
                    class="px-4 py-2 bg-green-600 text-white rounded text-sm hover:bg-green-700 transition">📊 Export Excel</a>
            </div>

            <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-200">
                <table class="table-auto w-full text-sm">
                    <tbody>
                        <!-- Data Pribadi -->
                        <tr class="bg-gray-100">
                            <th colspan="2" class="text-left px-4 py-2 text-gray-700 font-semibold">👤 Data Pribadi</th>
                        </tr>
                        <tr><td class="px-4 py-2">NISN</td><td class="px-4 py-2"><?= $detail['nisn'] ?></td></tr>
                        <tr><td class="px-4 py-2">Nama Siswa</td><td class="px-4 py-2"><?= $detail['nama_siswa'] ?></td></tr>
                        <tr><td class="px-4 py-2">Jenis Kelamin</td><td class="px-4 py-2"><?= $detail['jenis_kelamin'] ?></td></tr>
                        <tr><td class="px-4 py-2">Agama</td><td class="px-4 py-2"><?= $detail['agama'] ?></td></tr>
                        <tr><td class="px-4 py-2">NIK</td><td class="px-4 py-2"><?= $detail['nik'] ?></td></tr>
                        <tr><td class="px-4 py-2">Tempat, Tanggal Lahir</td><td class="px-4 py-2"><?= $detail['tempat_lahir'] . ', ' . $detail['tgl_lahir'] ?></td></tr>

                        <!-- Alamat -->
                        <tr class="bg-gray-100">
                            <th colspan="2" class="text-left px-4 py-2 text-gray-700 font-semibold">📍 Alamat</th>
                        </tr>
                        <tr><td class="px-4 py-2">Alamat</td><td class="px-4 py-2"><?= $detail['alamat'] ?></td></tr>
                        <tr><td class="px-4 py-2">RT / RW</td><td class="px-4 py-2"><?= $detail['rt'] . ' / ' . $detail['rw'] ?></td></tr>
                        <tr><td class="px-4 py-2">Dusun</td><td class="px-4 py-2"><?= $detail['dusun'] ?></td></tr>
                        <tr><td class="px-4 py-2">Kecamatan</td><td class="px-4 py-2"><?= $detail['kecamatan'] ?></td></tr>
                        <tr><td class="px-4 py-2">Kode Pos</td><td class="px-4 py-2"><?= $detail['kode_pos'] ?></td></tr>

                        <!-- Keterangan Lain -->
                        <tr class="bg-gray-100">
                            <th colspan="2" class="text-left px-4 py-2 text-gray-700 font-semibold">📌 Keterangan Lain</th>
                        </tr>
                        <tr><td class="px-4 py-2">Jenis Tinggal</td><td class="px-4 py-2"><?= $detail['jenis_tinggal'] ?></td></tr>
                        <tr><td class="px-4 py-2">Transportasi</td><td class="px-4 py-2"><?= $detail['alat_transportasi'] ?></td></tr>
                        <tr><td class="px-4 py-2">Anak Ke</td><td class="px-4 py-2"><span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs"><?= $detail['anak_ke'] ?></span></td></tr>
                        <tr><td class="px-4 py-2">Berat Badan</td><td class="px-4 py-2"><?= $detail['berat_badan'] ?> kg</td></tr>
                        <tr><td class="px-4 py-2">Tinggi Badan</td><td class="px-4 py-2"><?= $detail['tinggi_badan'] ?> cm</td></tr>
                        <tr><td class="px-4 py-2">Jumlah Saudara</td><td class="px-4 py-2"><?= $detail['jumlah_saudara'] ?></td></tr>

                        <!-- Administrasi -->
                        <tr class="bg-gray-100">
                            <th colspan="2" class="text-left px-4 py-2 text-gray-700 font-semibold">🗂️ Data Administrasi</th>
                        </tr>
                        <tr><td class="px-4 py-2">Kelompok</td><td class="px-4 py-2"><?= $detail['kelompok'] ?></td></tr>
                        <tr><td class="px-4 py-2">ID Guru</td><td class="px-4 py-2"><?= $detail['id_guru'] ?></td></tr>
                        <tr><td class="px-4 py-2">No KK</td><td class="px-4 py-2"><?= $detail['no_kk'] ?></td></tr>
                    </tbody>
                </table>
            </div>

            <!-- Tombol Kembali -->
            <a href="index.php?url=kepala/dataSiswa"
                class="inline-block mt-6 px-5 py-2 bg-gray-300 text-gray-700 text-sm rounded hover:bg-gray-400 transition">
                ← Kembali ke Data Siswa
            </a>
        </div>
    </div>
</div>

<?php include '../app/Views/template/footer.php'; ?>
