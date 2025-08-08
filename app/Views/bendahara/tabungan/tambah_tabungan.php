<?php include '../app/Views/template/header_bendahara.php'; ?>
<?php include '../app/Views/template/sidebar_bendahara.php'; ?>

<div class="ml-64 p-6 min-h-screen">
    <h2 class="text-2xl font-bold mb-4"><?= $formTitle ?></h2>
    <form action="<?= $formAction ?>" method="POST" class="space-y-4">
        <div>
            <label>Nama Siswa</label>
            <select name="id_siswa" required class="w-full border p-2">
                <?php foreach($siswa as $s): ?>
                    <option value="<?= $s['id_siswa'] ?>" <?= (isset($tabungan['id_siswa']) && $tabungan['id_siswa'] == $s['id_siswa']) ? 'selected' : '' ?>>
                        <?= $s['nama_siswa'] ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>
        <div>
            <label>Jenis Transaksi</label>
            <select name="jenis_transaksi" required class="w-full border p-2">
                <option value="Setor" <?= (isset($tabungan['jenis_transaksi']) && $tabungan['jenis_transaksi'] == 'Setor') ? 'selected' : '' ?>>Setor</option>
                <option value="Tarik" <?= (isset($tabungan['jenis_transaksi']) && $tabungan['jenis_transaksi'] == 'Tarik') ? 'selected' : '' ?>>Tarik</option>
            </select>
        </div>
      <div>
    <label>Jumlah</label>
    <input 
        type="text" 
        id="jumlah" 
        name="jumlah" 
        value="<?= $tabungan['jumlah'] ?? '' ?>" 
        required 
        class="w-full border p-2"
    >
</div>

        <div>
            <label>Keterangan</label>
            <input type="text" name="keterangan" value="<?= $tabungan['keterangan'] ?? '' ?>" class="w-full border p-2">
        </div>
        <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded">Simpan</button>
    </form>
</div>
<script>
document.getElementById('jumlah').addEventListener('input', function (e) {
    let value = e.target.value.replace(/\D/g, ''); // hanya angka
    let formatted = new Intl.NumberFormat('id-ID').format(value);
    e.target.value = formatted;
});

// Sebelum kirim form, hapus titik pada nilai jumlah agar tidak error di server
document.querySelector('form').addEventListener('submit', function () {
    let jumlah = document.getElementById('jumlah');
    jumlah.value = jumlah.value.replace(/\./g, ''); 
});
</script>


<?php include '../app/Views/template/footer.php'; ?>
