<?php include '../app/Views/template/header.php'; ?>
<?php include '../app/Views/template/sidebar_admin.php'; ?>

<div class="container-fluid min-h-screen ml-[20rem] mt-20 px-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-8">Detail Kartu Keluarga</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <!-- Informasi KK -->
        <div class="bg-white p-6 rounded-xl shadow-md col-span-1 md:col-span-1">
            <h3 class="text-xl font-semibold text-center mb-4">Informasi KK</h3>
            <div class="space-y-3">
                <div>
                    <label class="font-medium block">No KK:</label>
                    <input type="text" value="<?= $data['no_kk']; ?>" class="border p-2 w-full rounded-md" readonly>
                </div>
                <div>
                    <label class="font-medium block">Alamat:</label>
                    <input type="text" value="<?= $data['alamat']; ?>" class="border p-2 w-full rounded-md" readonly>
                </div>
                <div>
                    <label class="font-medium block">RT / RW:</label>
                    <input type="text" value="<?= $data['rt']; ?> / <?= $data['rw']; ?>" class="border p-2 w-full rounded-md" readonly>
                </div>
                <div>
                    <label class="font-medium block">Dusun:</label>
                    <input type="text" value="<?= $data['dusun']; ?>" class="border p-2 w-full rounded-md" readonly>
                </div>
                <div>
                    <label class="font-medium block">Kecamatan:</label>
                    <input type="text" value="<?= $data['kecamatan']; ?>" class="border p-2 w-full rounded-md" readonly>
                </div>
                <div>
                    <label class="font-medium block">Kode Pos:</label>
                    <input type="text" value="<?= $data['kode_pos']; ?>" class="border p-2 w-full rounded-md" readonly>
                </div>
                <div>
                    <label class="font-medium block">Jumlah Anak:</label>
                    <input type="text" value="<?= $data['jumlah_saudara']; ?>" class="border p-2 w-full rounded-md" readonly>
                </div>
            </div>
        </div>

        <!-- Informasi Ayah -->
        <div class="bg-white p-6 rounded-xl shadow-md col-span-1 md:col-span-1">
            <h3 class="text-xl font-semibold text-center mb-4">Informasi Ayah</h3>
            <div class="space-y-3">
                <div>
                    <label class="font-medium block">Nama Ayah:</label>
                    <input type="text" value="<?= $data['nama_ayah']; ?>" class="border p-2 w-full rounded-md" readonly>
                </div>
                <div>
                    <label class="font-medium block">NIK Ayah:</label>
                    <input type="text" value="<?= $data['nik_ayah']; ?>" class="border p-2 w-full rounded-md" readonly>
                </div>
                <div>
                    <label class="font-medium block">Pekerjaan:</label>
                    <input type="text" value="<?= $data['pekerjaan_ayah']; ?>" class="border p-2 w-full rounded-md" readonly>
                </div>
                <div>
                    <label class="font-medium block">Tanggal Lahir:</label>
                    <input type="text" value="<?= $data['tanggal_lahir']; ?>" class="border p-2 w-full rounded-md" readonly>
                </div>
                <div>
                    <label class="font-medium block">Usia:</label>
                    <input type="text" value="<?= $data['usia_ayah']; ?>" class="border p-2 w-full rounded-md" readonly>
                </div>
            </div>
        </div>

        <!-- Informasi Ibu -->
        <div class="bg-white p-6 rounded-xl shadow-md col-span-1 md:col-span-1">
            <h3 class="text-xl font-semibold text-center mb-4">Informasi Ibu</h3>
            <div class="space-y-3">
                <div>
                    <label class="font-medium block">Nama Ibu:</label>
                    <input type="text" value="<?= $data['nama_ibu']; ?>" class="border p-2 w-full rounded-md" readonly>
                </div>
                <div>
                    <label class="font-medium block">NIK Ibu:</label>
                    <input type="text" value="<?= $data['nik_ibu']; ?>" class="border p-2 w-full rounded-md" readonly>
                </div>
                <div>
                    <label class="font-medium block">Pekerjaan:</label>
                    <input type="text" value="<?= $data['pekerjaan_ibu']; ?>" class="border p-2 w-full rounded-md" readonly>
                </div>
                <div>
                    <label class="font-medium block">Tanggal Lahir:</label>
                    <input type="text" value="<?= $data['tanggal_lahir_ibu']; ?>" class="border p-2 w-full rounded-md" readonly>
                </div>
                <div>
                    <label class="font-medium block">Usia:</label>
                    <input type="text" value="<?= $data['usia_ibu']; ?>" class="border p-2 w-full rounded-md" readonly>
                </div>
            </div>
        </div>
</div>
    <div class="mt-12">
        <a href="index.php?url=admin/kartu-keluarga" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow transition">
            ← Kembali
        </a>
    </div>
</div>

<?php include '../app/Views/template/footer.php'; ?>
