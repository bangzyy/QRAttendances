<?php include '../app/Views/template/header.php'; ?>
<?php include '../app/Views/template/sidebar_admin.php'; ?>

<div class="ml-64 p-6">
    <h2 class="text-2xl font-bold mb-4">Edit Data Siswa</h2>

    <form action="index.php?url=admin/siswa/update" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id_siswa" value="<?php echo $data['id_siswa']; ?>">

        <div class="mb-4">
            <label>NISN</label>
            <input type="text" name="nisn" value="<?= $data['nisn']; ?>" class="border p-2 w-full" required>
        </div>

        <div class="mb-4">
            <label>NIK</label>
            <input type="text" name="nik" value="<?= $data['nik']; ?>" class="border p-2 w-full" required>
        </div>

        <div class="mb-4">
            <label>Nama Siswa</label>
            <input type="text" name="nama_siswa" value="<?= $data['nama_siswa']; ?>" class="border p-2 w-full" required>
        </div>
        <div class="mb-4">
            <label>Angkatan</label>
            <input type="text" name="angkatan" value="<?= $data['angkatan']; ?>" class="border p-2 w-full" required>
        </div>

        <div class="mb-4">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" class="border p-2 w-full" required>
                <option value="L" <?= ($data['jenis_kelamin'] == 'L') ? 'selected' : ''; ?>>Laki-Laki</option>
                <option value="P" <?= ($data['jenis_kelamin'] == 'P') ? 'selected' : ''; ?>>Perempuan</option>
            </select>
        </div>

        <div class="mb-4">
            <label>Agama</label>
            <input type="text" name="agama" value="<?= $data['agama']; ?>" class="border p-2 w-full" required>
        </div>

        <div class="mb-4">
            <label>Tempat Lahir</label>
            <input type="text" name="tempat_lahir" value="<?= $data['tempat_lahir']; ?>" class="border p-2 w-full" required>
        </div>

        <div class="mb-4">
            <label>Tanggal Lahir</label>
            <input type="date" name="tgl_lahir" value="<?= $data['tgl_lahir']; ?>" class="border p-2 w-full" required>
        </div>

        <div class="mb-4">
            <label>Alamat</label>
            <textarea name="alamat" class="border p-2 w-full" required><?= $data['alamat']; ?></textarea>
        </div>

        <div class="mb-4 grid grid-cols-2 gap-4">
            <div>
                <label>RT</label>
                <input type="text" name="rt" value="<?= $data['rt']; ?>" class="border p-2 w-full" required>
            </div>
            <div>
                <label>RW</label>
                <input type="text" name="rw" value="<?= $data['rw']; ?>" class="border p-2 w-full" required>
            </div>
        </div>

        <div class="mb-4">
            <label>Dusun</label>
            <input type="text" name="dusun" value="<?= $data['dusun']; ?>" class="border p-2 w-full">
        </div>

        <div class="mb-4">
            <label>Kecamatan</label>
            <input type="text" name="kecamatan" value="<?= $data['kecamatan']; ?>" class="border p-2 w-full" required>
        </div>

        <div class="mb-4">
            <label>Kode Pos</label>
            <input type="text" name="kode_pos" value="<?= $data['kode_pos']; ?>" class="border p-2 w-full" required>
        </div>

        <div class="mb-4">
            <label>Jenis Tinggal</label>
            <input type="text" name="jenis_tinggal" value="<?= $data['jenis_tinggal']; ?>" class="border p-2 w-full" required>
        </div>

        <div class="mb-4">
            <label>Alat Transportasi</label>
            <input type="text" name="alat_transportasi" value="<?= $data['alat_transportasi']; ?>" class="border p-2 w-full" required>
        </div>

        <div class="mb-4 grid grid-cols-3 gap-4">
            <div>
                <label>Anak ke-</label>
                <input type="number" name="anak_ke" value="<?= $data['anak_ke']; ?>" class="border p-2 w-full" required>
            </div>
            <div>
                <label>Berat Badan (kg)</label>
                <input type="number" step="0.1" name="berat_badan" value="<?= $data['berat_badan']; ?>" class="border p-2 w-full" required>
            </div>
            <div>
                <label>Tinggi Badan (cm)</label>
                <input type="number" step="0.1" name="tinggi_badan" value="<?= $data['tinggi_badan']; ?>" class="border p-2 w-full" required>
            </div>
        </div>

        <div class="mb-4">
            <label>Jumlah Saudara</label>
            <input type="number" name="jumlah_saudara" value="<?= $data['jumlah_saudara']; ?>" class="border p-2 w-full" required>
        </div>

        <div class="mb-4">
            <label>Kelompok</label>
            <select name="kelompok" id="kelompok" class="border p-2 w-full" required>
                <option value="A" <?= ($data['kelompok'] == 'A') ? 'selected' : ''; ?>>Kelompok A</option>
                <option value="B" <?= ($data['kelompok'] == 'B') ? 'selected' : ''; ?>>Kelompok B</option>
            </select>
        </div>

        <div class="mb-4">
            <label>Wali Kelas</label>
            <select name="id_guru" id="wali_kelas" class="border p-2 w-full" required>
                <option value="">-- Pilih Wali Kelas --</option>
                <?php foreach($dataGuru as $guru): ?>
                    <?php if($guru['kelompok'] == $data['kelompok']): ?>
                        <option value="<?= $guru['id_guru']; ?>" <?= ($guru['id_guru'] == $data['id_guru']) ? 'selected' : ''; ?>>
                            <?= $guru['nama_guru']; ?>
                        </option>
                    <?php endif; ?>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-4">
            <label>No KK</label>
            <input type="text" name="no_kk" value="<?= $data['no_kk']; ?>" class="border p-2 w-full" required>
        </div>

        <div class="mb-4">
            <label class="block">Foto Siswa (opsional jika ingin diganti)</label>
            <input type="file" name="foto" class="border p-2 w-full">
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
        <a href="index.php?url=admin/siswa" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
    </form>
</div>

<?php include '../app/Views/template/footer.php'; ?>

<script>
    // Auto-update dropdown Wali Kelas sesuai Kelompok yang dipilih
    document.getElementById('kelompok').addEventListener('change', function() {
        var kelompok = this.value;
        var waliSelect = document.getElementById('wali_kelas');
        waliSelect.innerHTML = '<option value="">-- Pilih Wali Kelas --</option>';

        <?php foreach($dataGuru as $guru): ?>
            if ('<?= $guru['kelompok']; ?>' === kelompok) {
                waliSelect.innerHTML += '<option value="<?= $guru['id_guru']; ?>"><?= $guru['nama_guru']; ?></option>';
            }
        <?php endforeach; ?>
    });
</script>
