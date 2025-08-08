<?php include '../app/Views/template/header.php'; ?>
<?php include '../app/Views/template/sidebar_admin.php'; ?>

<div class="mt-20 px-12 py-10 bg-white shadow-lg rounded-lg max-w-xl mx-auto ml-[46rem]">
    <h2 class="text-3xl font-semibold text-gray-800 mb-8">Tambah Kartu Keluarga</h2>
    <form method="POST" action="index.php?url=admin/kk/create" class="space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 w-full">
            <?php
            $fields = [
                ["no_kk", "No KK", "text", true],
                ["alamat", "Alamat", "text", false],
                ["rt", "RT", "text", false],
                ["rw", "RW", "text", false],
                ["dusun", "Dusun", "text", false],
                ["kecamatan", "Kecamatan", "text", false],
                ["kode_pos", "Kode Pos", "text", false],
                ["nama_ayah", "Nama Ayah", "text", true],
                ["nik_ayah", "NIK Ayah", "text", false],
                ["tanggal_lahir", "Tanggal Lahir Ayah", "date", false],
                ["usia_ayah", "Usia Ayah", "number", false],
                ["pekerjaan_ayah", "Pekerjaan Ayah", "text", false],
                ["nama_ibu", "Nama Ibu", "text", false],
                ["nik_ibu", "NIK Ibu", "text", false],
                ["tanggal_lahir_ibu", "Tanggal Lahir Ibu", "date", false],
                ["usia_ibu", "Usia Ibu", "number", false],
                ["pekerjaan_ibu", "Pekerjaan Ibu", "text", false],
                ["jumlah_saudara", "Jumlah Anak", "number", false],
            ];

            foreach ($fields as [$name, $label, $type, $required]) {
                echo '
                <div>
                    <label for="'.$name.'" class="block text-sm font-medium text-gray-700 mb-1">'.$label.'</label>
                    <input type="'.$type.'" name="'.$name.'" id="'.$name.'" '.($required ? 'required' : '').'
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-sm"
                        placeholder="'.$label.'">
                </div>';
            }
            ?>
        </div>

        <div class="pt-4">
            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 rounded-lg transition duration-300 shadow-md">
                Simpan Data
            </button>
        </div>
    </form>
</div>

<?php include '../app/Views/template/footer.php'; ?>
