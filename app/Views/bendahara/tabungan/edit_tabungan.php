<?php include '../app/Views/template/header_bendahara.php'; ?>
<?php include '../app/Views/template/sidebar_bendahara.php'; ?>

<div class="ml-64 p-6">
    <h2 class="text-2xl font-bold mb-4">Edit Data Tabungan</h2>

    <form action="index.php?url=bendahara/tabungan/update_tabungan&id=<?= $tabungan['id_tabungan'] ?>" method="POST" class="space-y-4">
        <div>
            <label>Nama Siswa</label>
            <select name="id_siswa" required class="w-full border p-2">
                <?php foreach($siswa as $s): ?>
                    <option value="<?= $s['id_siswa'] ?>" <?= ($tabungan['id_siswa'] == $s['id_siswa']) ? 'selected' : '' ?>>
                        <?= $s['nama_siswa'] ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>
        <div>
    <label>Jenis Transaksi</label>
    <select name="jenis_transaksi" required class="w-full border p-2" >
        <option value="Setor" selected>Setor</option>
    </select>
</div>

       <div>
    <label>Jumlah</label>
    <input type="text" id="jumlah" name="jumlah" 
        value="<?= number_format($tabungan['jumlah'], 0, ',', '.') ?>" 
        required class="w-full border p-2" 
        oninput="formatRupiah(this)">
</div>

        <div>
            <label>Keterangan</label>
            <input type="text" name="keterangan" value="<?= $tabungan['keterangan'] ?>" class="w-full border p-2">
        </div>
        <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded">Simpan Perubahan</button>
    </form>
</div>
<script>
function formatRupiah(input) {
    let value = input.value.replace(/\D/g, ''); // Hanya angka
    let formatted = new Intl.NumberFormat('id-ID').format(value);
    input.value = formatted;
}

// Saat submit form, ubah kembali ke angka biasa
document.querySelector('form').addEventListener('submit', function(e) {
    const inputJumlah = document.getElementById('jumlah');
    inputJumlah.value = inputJumlah.value.replace(/\./g, '');
});
</script>

<?php include '../app/Views/template/footer.php'; ?>
