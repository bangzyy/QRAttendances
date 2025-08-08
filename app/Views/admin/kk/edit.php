<?php include '../app/Views/template/header.php'; ?>
<?php include '../app/Views/template/sidebar_admin.php'; ?>
<div class="container ml-64 mt-20 w-full min-h-screen">
    <div class="flex justify-between items-center mb-6">
        <h1 class="ml-12 text-2xl font-bold">Edit Kartu Keluarga</h1>
    </div>
    <div class="ml-16 w-full">
        <form action="index.php?url=admin/kk/update" method="POST" class="space-y-4">
             <!-- input hidden no_kk lama -->
<input type="hidden" name="no_kk_lama" value="<?= $data['no_kk']; ?>">
<div class="mb-4">
    <label for="no_kk" class="text-sm font-medium text-gray-700">No KK</label>
    <input type="text" name="no_kk" id="no_kk"
        class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring-blue-500 focus:border-blue-500"
        value="<?= $data['no_kk']; ?>" required>
</div>
            <div class="mb-4">
                <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat</label>
                <input type="text" name="alamat" id="alamat" value="<?= $data['alamat']; ?>"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring-blue-500 focus:border-blue-500"
                    required>
            </div>
            <div class="mb-4">
                <label for="rt" class="block text-sm font-medium text-gray-700">RT</label>
                <input type="text" name="rt" id="rt" value="<?= $data['rt']; ?>"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring-blue-500 focus:border-blue-500"
                    required>
            </div>
            <div class="mb-4">
                <label for="rw" class="block text-sm font-medium text-gray-700">RW</label>
                <input type="text" name="rw" id="rw" value="<?= $data['rw']; ?>"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring-blue-500 focus:border-blue-500"
                    required>
            </div>
            <div class="mb-4">
                <label for="dusun" class="block text-sm font-medium text-gray-700">Dusun</label>
                <input type="text" name="dusun" id="dusun" value="<?= $data['dusun']; ?>"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring-blue-500 focus:border-blue-500"
                    required>
            </div>
            <div class="mb-4">
                <label for="kecamatan" class="block text-sm font-medium text-gray-700">Kecamatan</label>
                <input type="text" name="kecamatan" id="kecamatan"
                    value="<?= $data['kecamatan']; ?>"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring-blue-500 focus:border-blue-500"
                    required>
            </div>
            <div class="mb-4">
                <label for="kode_pos" class="block text-sm font-medium text-gray-700">Kode Pos</label>
                <input type="text" name="kode_pos" id="kode_pos" value="<?= $data['kode_pos']; ?>"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring-blue-500 focus:border-blue-500"
                    required>
            </div>
            <div class="mb-4">
                <label for="nama_ayah" class="block text-sm font-medium text-gray-700">Nama Ayah</label>
                <input type="text" name="nama_ayah" id="nama_ayah"
                    value="<?= $data['nama_ayah']; ?>"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring-blue-500 focus:border-blue-500"
                    required>
            </div>
            <div class="mb-4">
                <label for="nik_ayah" class="block text-sm font-medium text-gray-700">Nik Ayah</label>
                <input type="text" name="nik_ayah" id="nik_ayah"
                    value="<?= $data['nik_ayah']; ?>"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring-blue-500 focus:border-blue-500"
                    required>
            </div>
            <div class="mb-4">
                <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700">Tanggal Lahir Ayah</label>
                <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                    value="<?= $data['nik_ayah']; ?>"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring-blue-500 focus:border-blue-500"
                    required>
            </div>
            <div class="mb-4">
                <label for="usia_ayah" class="block text-sm font-medium text-gray-700">Usia Ayah</label>
                <input type="number" name="usia_ayah" id="usia_ayah"
                    value="<?= $data['usia_ayah']; ?>"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring-blue-500 focus:border-blue-500"
                    required>
            </div>
            <div class="mb-4">
                <label for="nama_ibu" class="block text-sm font-medium text-gray-700">Nama Ibu</label>
                <input type="text" name="nama_ibu" id="nama_ibu"
                    value="<?= $data['nama_ibu']; ?>"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring-blue-500 focus:border-blue-500"
                    required>
            </div>
             <div class="mb-4">
                <label for="nik_ibu" class="block text-sm font-medium text-gray-700">Nik Ibu</label>
                <input type="text" name="nik_ibu" id="nik_ibu"
                    value="<?= $data['nik_ibu']; ?>"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring-blue-500 focus:border-blue-500"
                    required>
            </div>
            <div class="mb-4">
                <label for="tanggal_lahir_ibu" class="block text-sm font-medium text-gray-700">Tanggal Lahir Ibu</label>
                <input type="date" name="tanggal_lahir_ibu" id="tanggal_lahir_ibu"
                    value="<?= $data['tanggal_lahir_ibu']; ?>"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring-blue-500 focus:border-blue-500"
                    required>
            <div class="mb-4">
                <label for="usia_ibu" class="block text-sm font-medium text-gray-700">Usia Ibu</label>
                <input type="number" name="usia_ibu" id="usia_ibu"
                    value="<?= $data['usia_ibu']; ?>"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring-blue-500 focus:border-blue-500"
                    required>
            </div>
            <div class="mb-4">
                <label for="pekerjaan_ayah" class="block text-sm font-medium text-gray-700">Pekerjaan Ayah</label>
                <input type="text" name="pekerjaan_ayah" id="pekerjaan_ayah"
                    value="<?= $data['pekerjaan_ayah']; ?>"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring-blue-500 focus:border-blue-500"
                    required>
            </div>
            <div class="mb-4">
                <label for="pekerjaan_ibu" class="block text-sm font-medium text-gray-700">Pekerjaan Ibu</label>
                <input type="text" name="pekerjaan_ibu" id="pekerjaan_ibu"
                    value="<?= $data['pekerjaan_ibu']; ?>"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring-blue-500 focus:border-blue-500"
                    required>
            </div>
            <div class="mb-4">
                <label for="jumlah_saudara" class="block text-sm font-medium text-gray-700">Jumlah Anak</label>
                <input type="number" name="jumlah_saudara" id="jumlah_saudara"
                    value="<?= $data['jumlah_saudara']; ?>"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-md focus:ring-blue-500 focus:border-blue-500"
                    required>
            </div>
            <div class="flex justify-end">
                <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition duration-200">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?php include '../app/Views/template/footer.php'; ?>