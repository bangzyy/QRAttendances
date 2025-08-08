<!-- /app/Views/bendahara/edit_tabungan.php -->
<?php include '../app/Views/template/header_bendahara.php'; ?>
<?php include '../app/Views/template/sidebar_bendahara.php'; ?>

<div class="ml-64 p-6">
    <h2 class="text-2xl font-bold mb-4">Edit Transaksi Tabungan</h2>
    <form action="index.php?url=bendahara/tabungan/update_detail_tabungan" method="POST" class="space-y-4">
        <input type="hidden" name="id_siswa" value="<?= $tabungan['id_siswa'] ?>">
        <input type="hidden" name="id_tabungan" value="<?= $tabungan['id_tabungan'] ?>">

        <div>
            <label class="block mb-1">Tanggal</label>
            <input type="date" name="tanggal" value="<?= $tabungan['tanggal'] ?>" class="border p-2 w-full" required>
        </div>

        <div>
            <label class="block mb-1">Jenis Transaksi</label>
            <select name="jenis_transaksi" class="border p-2 w-full" required>
                <option value="Setor" <?= $tabungan['jenis_transaksi'] === 'Setor' ? 'selected' : '' ?>>Setor</option>
                <option value="Tarik" <?= $tabungan['jenis_transaksi'] === 'Tarik' ? 'selected' : '' ?>>Tarik</option>
            </select>
        </div>

        <div>
            <label class="block mb-1">Jumlah (Rp)</label>
            <input type="text" id="jumlah" name="jumlah" 
                value="<?= number_format($tabungan['jumlah'], 0, ',', '.') ?>" 
                class="border p-2 w-full" required 
                oninput="formatRupiah(this)">
        </div>

        <div>
            <label class="block mb-1">Keterangan</label>
            <input type="text" name="keterangan" value="<?= $tabungan['keterangan'] ?>" class="border p-2 w-full">
        </div>

        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan Perubahan</button>
        <a href="index.php?url=bendahara/tabungan/detail_tabungan&id_siswa=<?= $tabungan['id_siswa'] ?>" class="px-4 py-2 bg-gray-500 text-white rounded">Batal</a>
    </form>
</div>

<!-- Tambahkan Script Format -->
<script>
function formatRupiah(input) {
    let value = input.value.replace(/\D/g, '');
    input.value = new Intl.NumberFormat('id-ID').format(value);
}

// Bersihkan titik saat submit
document.querySelector('form').addEventListener('submit', function() {
    const inputJumlah = document.getElementById('jumlah');
    inputJumlah.value = inputJumlah.value.replace(/\./g, '');
});
</script>

<?php include '../app/Views/template/footer.php'; ?>
