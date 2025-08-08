<?php include '../app/Views/template/header_bendahara.php'; ?>
<?php include '../app/Views/template/sidebar_bendahara.php'; ?>

<div class="ml-64 p-6">
    <h2 class="text-2xl font-bold mb-4">Tarik Tabungan: <?= $siswa['nama_siswa'] ?></h2>
    <a href="index.php?url=bendahara/detail_tabungan&id_siswa=<?= $siswa['id_siswa'] ?>" 
       class="px-4 py-2 bg-gray-500 text-white rounded mb-4 inline-block">← Kembali</a>

    <form action="index.php?url=bendahara/simpan_tarik_tabungan" method="POST" class="space-y-4">
        <input type="hidden" name="id_siswa" value="<?= $siswa['id_siswa'] ?>">

        <div>
            <label class="block mb-1">Saldo Sekarang</label>
            <div class="font-semibold">Rp <?= number_format($saldoSekarang) ?></div>
        </div>

        <div>
            <label class="block mb-1">Jumlah Penarikan</label>
            <input type="number" name="jumlah" required class="w-full border p-2">
        </div>

        <div>
            <label class="block mb-1">Keterangan</label>
            <input type="text" name="keterangan" class="w-full border p-2">
        </div>

        <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded">Proses Penarikan</button>
    </form>
</div>

<?php include '../app/Views/template/footer.php'; ?>
