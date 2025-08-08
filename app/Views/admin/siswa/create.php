<?php include '../app/Views/template/header.php'; ?>
<?php include '../app/Views/template/sidebar_admin.php'; ?>

<div class="ml-64 p-6 pt-20 bg-gray-100 min-h-screen transition-all duration-300">
    <h2 class="text-2xl font-bold mb-4">Tambah Siswa</h2>

    <form action="index.php?url=admin/siswa/simpan" method="POST" enctype="multipart/form-data" class="space-y-4">
        <select id="select-no-kk" name="no_kk" class="border p-2 w-full" required></select>
        <input type="text" name="nisn" placeholder="NISN" class="border p-2 w-full" required>
        <input type="text" name="nik" placeholder="NIK" class="border p-2 w-full" required>
        <input type="text" name="nama_siswa" placeholder="Nama Lengkap" class="border p-2 w-full" required>
        <input type="text" name="angkatan" placeholder="Angkatan" class="border p-2 w-full" required>
        
        <select name="jenis_kelamin" class="border p-2 w-full" required>
            <option value="">Pilih Jenis Kelamin</option>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
        </select>

        <input type="text" name="agama" placeholder="Agama" class="border p-2 w-full" required>

        <input type="text" name="tempat_lahir" placeholder="Tempat Lahir" class="border p-2 w-full" required>
        <input type="date" name="tgl_lahir" class="border p-2 w-full" required>
        <textarea name="alamat" placeholder="Alamat Jalan / Detail" class="border p-2 w-full" required></textarea>

        <input type="text" name="rt" placeholder="RT" class="border p-2 w-full" required>
        <input type="text" name="rw" placeholder="RW" class="border p-2 w-full" required>
        <input type="text" name="dusun" placeholder="Dusun" class="border p-2 w-full">
        <input type="text" name="kecamatan" placeholder="Kecamatan" class="border p-2 w-full" required>
        <input type="text" name="kode_pos" placeholder="Kode Pos" class="border p-2 w-full" required>

        <input type="text" name="jenis_tinggal" placeholder="Jenis Tinggal (misal: Bersama Orang Tua / Kos)" class="border p-2 w-full" required>
        <input type="text" name="alat_transportasi" placeholder="Alat Transportasi ke Sekolah" class="border p-2 w-full" required>
        
        <input type="number" name="anak_ke" placeholder="Anak ke-" class="border p-2 w-full" required>
        <input type="number" step="0.1" name="berat_badan" placeholder="Berat Badan (kg)" class="border p-2 w-full" required>
        <input type="number" step="0.1" name="tinggi_badan" placeholder="Tinggi Badan (cm)" class="border p-2 w-full" required>
        <input type="number" name="jumlah_saudara" placeholder="Jumlah Saudara Kandung" class="border p-2 w-full" required>

        <!-- Kelompok -->
        <select id="kelompok" name="kelompok" class="border p-2 w-full" required>
            <option value="">Pilih Kelompok</option>
            <option value="A">Kelompok A</option>
            <option value="B">Kelompok B</option>
        </select>

        <!-- Wali Kelas -->
        <select id="id_guru" name="id_guru" class="border p-2 w-full" required>
            <option value="">Pilih Wali Kelas</option>
        </select>

        <!-- Orang Tua -->
        <script>
       $('#select-no-kk').select2({
    ajax: {
        url: 'index.php?url=admin/siswa/searchKK',
        dataType: 'json',
        delay: 250,
        processResults: function(data) {
            return {
                results: data.map(function(item) {
                    return { id: item.no_kk, text: item.no_kk + ' - ' + item.nama_ortu };
                })
            };
        },
        cache: true
    },
    placeholder: 'Pilih Orang Tua',
    minimumInputLength: 1
});
// Ambil data KK setelah dipilih
$('#select-no-kk').on('change', function () {
    const noKK = $(this).val();
    if (!noKK) return;

    $.ajax({
    url: 'index.php?url=admin/siswa/getKKDetail&no_kk=' + noKK,
    method: 'GET',
    dataType: 'json',
    success: function(data) {
        $('textarea[name="alamat"]').val(data.alamat || '');
        $('input[name="rt"]').val(data.rt || '');
        $('input[name="rw"]').val(data.rw || '');
        $('input[name="dusun"]').val(data.dusun || '');
        $('input[name="kecamatan"]').val(data.kecamatan || '');
        $('input[name="kode_pos"]').val(data.kode_pos || '');
        $('input[name="jumlah_saudara"]').val(data.jumlah_saudara || '');
    }
});

});

            </script>

        <div class="mb-4">
            <label class="block">Foto Siswa</label>
            <input type="file" name="foto" class="border p-2 w-full">
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
    </form>
</div>

<script>
// Data guru dari PHP ke JS
const guruData = <?= json_encode($dataGuru); ?>;

// Saat kelompok dipilih, filter guru berdasarkan kelompok
document.getElementById('kelompok').addEventListener('change', function() {
    const kelompok = this.value;
    const guruDropdown = document.getElementById('id_guru');

    // Kosongkan opsi wali kelas dulu
    guruDropdown.innerHTML = '<option value="">Pilih Wali Kelas</option>';

    // Filter guru sesuai kelompok
    guruData.forEach(function(guru) {
        if (guru.kelompok === kelompok) {
            const option = document.createElement('option');
            option.value = guru.id_guru;
            option.text = guru.nama_guru + ' (' + guru.kelompok + ')';
            guruDropdown.appendChild(option);
        }
    });
});
</script>

<?php include '../app/Views/template/footer.php'; ?>
