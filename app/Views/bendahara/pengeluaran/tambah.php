<?php include '../app/Views/template/header_bendahara.php'; ?>
<?php include '../app/Views/template/sidebar_bendahara.php'; ?>

<div class="ml-64 p-6">
    <h2 class="text-2xl font-bold mb-4">Tambah Pengeluaran</h2>

    <form action="index.php?url=bendahara/pengeluaran/simpan" method="POST" class="space-y-4">
        <div>
            <label>Tanggal</label>
            <input type="date" name="tanggal" required class="w-full border p-2">
        </div>
        <div>
            <label>Jumlah</label>
            <input type="number" name="jumlah" required class="w-full border p-2">
        </div>
        <div>
            <label>Keperluan</label>
            <input type="text" name="keperluan" required class="w-full border p-2">
        </div>
        <div>
            <label>Keterangan</label>
            <input type="text" name="keterangan" class="w-full border p-2">
        </div>
        <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded">Simpan</button>
    </form>
</div>

<?php include '../app/Views/template/footer.php'; ?>
