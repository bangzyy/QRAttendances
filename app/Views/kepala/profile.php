<?php include '../app/Views/template/header_kepala.php'; ?>
<?php include '../app/Views/template/sidebar_kepala.php'; ?>

<div class="min-h-screen ml-64 p-6">
    <h2 class="text-2xl font-bold mb-4">Profil Kepala Sekolah</h2>

    <form action="index.php?url=kepala/updateProfile" method="POST" enctype="multipart/form-data">
        Nama:
        <input type="text" name="nama" value="<?= isset($kepala['nama']) ? $kepala['nama'] : '' ?>" class="border rounded p-2 w-full">
        
        Username:
        <input type="text" name="username" value="<?= isset($kepala['username']) ? $kepala['username'] : '' ?>" class="border rounded p-2 w-full">
        
        Email:
        <input type="email" name="email" value="<?= isset($kepala['email']) ? $kepala['email'] : '' ?>" class="border rounded p-2 w-full">
        
        Password:
        <input type="password" name="password" placeholder="•••••••••••••••••••••••••••••" class="border rounded p-2 w-full">

        Foto Profile:
        <input type="file" name="avatar" class="border rounded p-2 w-full">

        <button type="submit" class="mt-4 px-4 py-2 bg-blue-600 text-white rounded">Simpan Perubahan</button>
    </form>
</div>


<?php include '../app/Views/template/footer.php'; ?>
