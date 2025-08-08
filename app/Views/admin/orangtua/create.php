<?php include '../app/Views/template/header.php'; ?>
<?php include '../app/Views/template/sidebar_admin.php'; ?>

<div class="pt-20 ml-64 p-6">
    <h2 class="text-2xl font-bold mb-4">Tambah Wali Siswa</h2>

    <form action="index.php?url=admin/orangtua/simpan" method="POST">
        <div class="mb-4">
            <label>No KK</label>
            <select name="no_kk" id="no_kk" class="w-full rounded-md" onchange="autoFillOrtu()">
    <option value="">-- Pilih No KK --</option>
    <?php foreach ($noKKs as $kk) : ?>
        <option value="<?= $kk['no_kk'] ?>" 
                data-nama="<?= $kk['nama_ayah'] ?>" 
                data-pekerjaan="<?= $kk['pekerjaan_ayah'] ?>"
                data-nik="<?= $kk['nik_ayah'] ?>"
                data-tanggal="<?= $kk['tanggal_lahir'] ?>">
            <?= $kk['no_kk'] ?> - <?= $kk['nama_ayah'] ?>
        </option>
    <?php endforeach; ?>
</select>
        </div>

        <div class="mb-4">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_ortu" id="nama_ortu" class="border p-2 w-full" required>
        </div>

        <div class="mb-4">
            <label>NIK</label>
            <input type="text" name="nik" id="nik" class="border p-2 w-full" required>
        </div>

        <div class="mb-4">
            <label>Tahun Lahir</label>
            <input type="number" name="tahun_lahir" id="tahun_lahir" min="1950" max="2025" class="border p-2 w-full" required>
        </div>

        <div class="mb-4">
            <label>Jenjang Pendidikan</label>
            <select name="jenjang_pendidikan" class="border p-2 w-full" required>
                <option value="">-- Pilih Jenjang --</option>
                <option value="Tidak Sekolah">Tidak Sekolah</option>
                <option value="SD">SD</option>
                <option value="SMP">SMP</option>
                <option value="SMA">SMA</option>
                <option value="D1/D2/D3">D1/D2/D3</option>
                <option value="S1">S1</option>
                <option value="S2">S2</option>
                <option value="S3">S3</option>
            </select>
        </div>

        <div class="mb-4">
            <label>Pekerjaan</label>
            <input type="text" name="pekerjaan" id="pekerjaan" class="border p-2 w-full" required>
        </div>

        <div class="mb-4">
            <label>Penghasilan</label>
            <input type="text" name="penghasilan" placeholder="Contoh: < 500.000 / 1-2 juta / > 5 juta" class="border p-2 w-full" required>
        </div>

        <div class="mb-4">
            <label>Username</label>
            <input type="text" name="username" class="border p-2 w-full" required>
        </div>

        <div class="mb-4">
            <label>Password</label>
            <input type="password" name="password" class="border p-2 w-full" required>
        </div>

        <div class="mb-4">
            <label>Email</label>
            <input type="email" name="email" class="border p-2 w-full" required>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        <a href="index.php?url=admin/orangtua" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
    </form>
</div>

<script>
    document.getElementById('no_kk').addEventListener('change', function () {
        const selected = this.options[this.selectedIndex];
        const tanggalLahir = selected.dataset.tanggal || '';

        // Ambil 4 digit pertama dari tanggal lahir (tahun)
        const tahun = tanggalLahir ? tanggalLahir.substring(0, 4) : '';

        document.getElementById('nama_ortu').value = selected.dataset.nama || '';
        document.getElementById('pekerjaan').value = selected.dataset.pekerjaan || '';
        document.getElementById('nik').value = selected.dataset.nik || '';
        document.getElementById('tahun_lahir').value = tahun;
    });
</script>


<?php include '../app/Views/template/footer.php'; ?>
