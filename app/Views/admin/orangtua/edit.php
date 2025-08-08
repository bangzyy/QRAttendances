<?php include '../app/Views/template/header.php'; ?>
<?php include '../app/Views/template/sidebar_admin.php'; ?>

<div class="pt-20 ml-64 p-6">
    <h2 class="text-2xl font-bold mb-4">Edit Data Wali Siswa</h2>

    <form action="index.php?url=admin/orangtua/update" method="POST">
        <input type="hidden" name="id_ortu" value="<?= $data['id_ortu']; ?>">

        <div class="mb-4">
            <label>No KK</label>
            <select name="no_kk" id="no_kk" class="w-full rounded-md">
                <option value="">-- Pilih No KK --</option>
                <?php foreach ($noKKs as $kk) : ?>
                    <option 
                        value="<?= $kk['no_kk'] ?>" 
                        data-nama="<?= htmlspecialchars($kk['nama_ayah'], ENT_QUOTES) ?>" 
                        data-pekerjaan="<?= htmlspecialchars($kk['pekerjaan_ayah'], ENT_QUOTES) ?>"
                        data-nik="<?= htmlspecialchars($kk['nik_ayah'], ENT_QUOTES) ?>"
                        data-tanggal="<?= $kk['tanggal_lahir'] ?>"
                        <?= $kk['no_kk'] == $data['no_kk'] ? 'selected' : '' ?>>
                        <?= $kk['no_kk'] ?> - <?= $kk['nama_ayah'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-4">
            <label>Nama Orang Tua</label>
            <input type="text" name="nama_ortu" id="nama_ortu" class="border p-2 w-full" value="<?= $data['nama_ortu']; ?>" readonly>
        </div>

        <div class="mb-4">
            <label>NIK</label>
            <input type="text" name="nik" id="nik" class="border p-2 w-full" value="<?= $data['nik']; ?>" required>
        </div>

        <div class="mb-4">
            <label>Tahun Lahir</label>
            <input type="number" name="tahun_lahir" id="tahun_lahir" min="1950" max="2025" class="border p-2 w-full" value="<?= $data['tahun_lahir']; ?>" readonly>
        </div>

        <div class="mb-4">
            <label>Jenjang Pendidikan</label>
            <select name="jenjang_pendidikan" class="border p-2 w-full" required>
                <option value="">-- Pilih Jenjang --</option>
                <?php
                    $jenjangList = ['Tidak Sekolah', 'SD', 'SMP', 'SMA', 'D1/D2/D3', 'S1', 'S2', 'S3'];
                    foreach ($jenjangList as $jenjang) {
                        $selected = ($data['jenjang_pendidikan'] == $jenjang) ? 'selected' : '';
                        echo "<option value=\"$jenjang\" $selected>$jenjang</option>";
                    }
                ?>
            </select>
        </div>

        <div class="mb-4">
            <label>Pekerjaan</label>
            <input type="text" name="pekerjaan" id="pekerjaan" class="border p-2 w-full" value="<?= $data['pekerjaan']; ?>" readonly>
        </div>

        <div class="mb-4">
            <label>Penghasilan</label>
            <input type="text" name="penghasilan" class="border p-2 w-full" value="<?= $data['penghasilan']; ?>" required>
        </div>

        <div class="mb-4">
            <label>Username</label>
            <input type="text" name="username" class="border p-2 w-full" value="<?= $data['username']; ?>" required>
        </div>

        <div class="mb-4">
            <label>Password (Opsional)</label>
            <input type="password" name="password" class="border p-2 w-full" placeholder="Kosongkan jika tidak ingin mengganti">
            <small class="text-gray-500 italic">Kosongkan jika tidak ingin mengganti password</small>
        </div>

        <div class="mb-4">
            <label>Email</label>
            <input type="email" name="email" class="border p-2 w-full" value="<?= $data['email']; ?>" required>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        <a href="index.php?url=admin/orangtua" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
    </form>
</div>

<script>
    document.getElementById('no_kk').addEventListener('change', function () {
        const selected = this.options[this.selectedIndex];
        const tanggalLahir = selected.dataset.tanggal || '';
        const tahun = tanggalLahir ? tanggalLahir.substring(0, 4) : '';

        document.getElementById('nama_ortu').value = selected.dataset.nama || '';
        document.getElementById('pekerjaan').value = selected.dataset.pekerjaan || '';
        document.getElementById('nik').value = selected.dataset.nik || '';
        document.getElementById('tahun_lahir').value = tahun;
    });
</script>

<?php include '../app/Views/template/footer.php'; ?>
