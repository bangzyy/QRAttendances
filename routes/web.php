<?php
require_once '../vendor/Router.php';

$router = new Router();
// Routing untuk masing-masing role
$router->get('admin/dashboard', ['AdminController', 'dashboard']);
$router->get('admin/profile', ['AdminController', 'profile']);
$router->post('admin/update-profile', ['AdminController', 'updateProfile']);
$router->get('admin/kelola-guru', ['AdminController', 'kelolaGuru']);
$router->get('admin/tambah-guru', ['AdminController', 'tambahGuruForm']);
$router->post('admin/simpan-guru', ['AdminController', 'simpanGuru']);
$router->get('admin/detail-guru', ['AdminController', 'detailGuru']);
$router->get('admin/edit-guru', ['AdminController', 'editGuru']);
$router->post('admin/update-guru', ['AdminController', 'updateGuru']);
$router->get('admin/hapus-guru', ['AdminController', 'hapusGuru']);
$router->get('admin/export-absensi', ['AdminController', 'exportAbsensiAll']);
$router->get('admin/export-semua-absensi', ['AdminController', 'exportAbsensiSemuaData']);

// KEPSEK
$router->get('kepala/dashboard', ['KepalaController', 'dashboard']);
$router->get('kepala/profile', ['KepalaController', 'profile']);
$router->post('kepala/updateProfile', ['KepalaController', 'updateProfile']);
$router->get('kepala/dataSiswa', ['KepalaController', 'dataSiswa']);
$router->get('kepala/detailSiswa', ['KepalaController', 'detailSiswa']);
$router->get('kepala/rekapPemasukan', ['KepalaController', 'rekapPemasukan']);
$router->get('kepala/dataOrangTua', ['KepalaController', 'dataOrangTua']);
$router->get('kepala/dataGuru', ['KepalaController', 'dataGuru']);
$router->get('kepala/dataAdmin', ['KepalaController', 'dataAdmin']);
$router->get('kepala/dataBendahara', ['KepalaController', 'dataBendahara']);

$router->get('kepala/verifikasiPengeluaran', ['KepalaController', 'verifikasiPengeluaran']);
$router->get('kepala/setujui', ['KepalaController', 'setujui']);
$router->get('kepala/tolak', ['KepalaController', 'tolak']);
$router->get('kepala/exportSiswaPDF', ['KepalaController', 'exportSiswaPDF']);
$router->get('kepala/exportSiswaExcel', ['KepalaController', 'exportSiswaExcel']);
$router->get('kepala/exportDetailSiswaPDF', ['KepalaController', 'exportDetailSiswaPDF']);
$router->get('kepala/exportDetailSiswaExcel', ['KepalaController', 'exportDetailSiswaExcel']);
$router->get('kepala/exportOrangTuaPDF', ['KepalaController', 'exportOrangTuaPDF']);
$router->get('kepala/exportOrangTuaExcel', ['KepalaController', 'exportOrangTuaExcel']);
$router->get('kepala/exportGuruPDF', ['KepalaController', 'exportGuruPDF']);
$router->get('kepala/exportGuruExcel', ['KepalaController', 'exportGuruExcel']);
$router->get('kepala/exportBendaharaPDF', ['KepalaController', 'exportBendaharaPDF']);
$router->get('kepala/exportBendaharaExcel', ['KepalaController', 'exportBendaharaExcel']);
// Route Siswa
$router->get('admin/siswa', ['SiswaController', 'index']);
$router->post('admin/siswa/ubah-status', ['SiswaController', 'ubahStatus']);
$router->get('admin/siswa/detail', ['SiswaController', 'detail']);
$router->get('admin/siswa/create', ['SiswaController', 'create']);
$router->get('admin/siswa/searchKK', ['SiswaController', 'searchKK']);
$router->get('admin/siswa/getKKDetail', ['SiswaController', 'getKKDetail']);
$router->post('admin/siswa/simpan', ['SiswaController', 'simpan']);
$router->get('admin/siswa/edit', ['SiswaController', 'edit']);
$router->post('admin/siswa/update', ['SiswaController', 'update']);
$router->get('admin/siswa/delete', ['SiswaController', 'delete']);
// Alumni
$router->get('admin/alumni', ['AlumniController', 'index']);
$router->get('admin/alumni/index', ['AlumniController', 'index']);
// Route Orang Tua
$router->get('admin/orangtua', ['OrangTuaController', 'index']);
$router->get('admin/orangtua/create', ['OrangTuaController', 'create']);
$router->post('admin/orangtua/simpan', ['OrangTuaController', 'simpan']);
$router->get('admin/orangtua/edit', ['OrangTuaController', 'edit']);
$router->get('admin/orangtua/detail', ['OrangTuaController', 'detail']);
$router->post('admin/orangtua/update', ['OrangTuaController', 'update']);
$router->get('admin/orangtua/delete', ['OrangTuaController', 'delete']);
$router->get('admin/detail-tabungan', ['AdminController', 'detailTabungan']);

$router->get('admin/kartu-keluarga', ['KartuKeluargaController', 'index']);
$router->get('admin/kk/create', ['KartuKeluargaController', 'create']);
$router->post('admin/kk/create', ['KartuKeluargaController', 'store']);
$router->get('admin/kk/edit', ['KartuKeluargaController', 'edit']);
$router->post('admin/kk/update', ['KartuKeluargaController', 'update']);
$router->get('admin/kk/delete', ['KartuKeluargaController', 'delete']);
$router->get('admin/kk/details', ['KartuKeluargaController', 'details']);

$router->get('guru/dashboard', ['GuruController', 'dashboard']);
$router->get('bendahara/dashboard', ['BendaharaController', 'dashboard']);
$router->get('orangtua/dashboard', ['OrangTuaController', 'dashboard']);

$router->get('admin/bendahara', ['BendaharaController', 'index']);
$router->get('admin/bendahara/create', ['BendaharaController', 'create']);
$router->post('admin/bendahara/simpan', ['BendaharaController', 'simpan']);
$router->get('admin/bendahara/edit', ['BendaharaController', 'edit']);
$router->post('admin/bendahara/update', ['BendaharaController', 'update']);
$router->get('admin/bendahara/delete', ['BendaharaController', 'delete']);
$router->get('admin/laporan/laporan-tabungan', ['AdminController', 'laporanTabungan']);
$router->get('admin/laporan/laporan-absensi', ['AdminController', 'laporanAbsensi']);
$router->get('admin/laporan/detail-absensi', ['AdminController', 'detailAbsensi']);


$router->get('guru/dashboard', ['GuruController', 'dashboard']);
$router->get('guru/profile', ['GuruController', 'profile']);
$router->post('guru/profile/update', ['GuruController', 'updateProfile']);
$router->get('guru/absensi/absensi_manual', ['AbsensiController', 'absensiManual']);
$router->post('guru/absensi/absensi_manual/simpan', ['AbsensiController', 'simpanManual']);
$router->get('guru/absensi/scan-qr', ['AbsensiController', 'scanQR']);
$router->post('guru/absensi/scan-qr', ['AbsensiController', 'scanQR']);
$router->get('guru/absensi/scan-qr/simpan', ['AbsensiController', 'simpanQR']);
$router->get('guru/absensi/export', ['AbsensiController', 'exportAbsensi']);
$router->get('guru/laporan/absensi', ['GuruController', 'laporanAbsensi']);
$router->get('guru/laporan/absensi-detail', ['GuruController', 'absensiDetail']);
$router->get('guru/data-siswa', ['GuruController', 'dataSiswa']);
$router->get('guru/data-siswa/edit', ['GuruController', 'edit']);
$router->post('guru/data-siswa/update', ['GuruController', 'update']);
$router->get('guru/data-siswa/detail', ['GuruController', 'detail']);
$router->get('guru/rekap-absensi', ['GuruController', 'rekapAbsensi']);
$router->get('guru/export-rekap-excel', ['GuruController', 'exportRekapExcel']);
$router->get('guru/export-rekap-pdf', ['GuruController', 'exportRekapPDF']);

$router->get('bendahara/dashboard', ['BendaharaController', 'dashboard']);
$router->get('bendahara/profile', ['BendaharaController', 'profile']);
$router->post('bendahara/updateProfile', ['BendaharaController', 'updateProfile']);
$router->get('bendahara/kelola_tabungan', ['TabunganController', 'kelolaTabungan']);
$router->get('bendahara/tabungan/tambah_tabungan', ['TabunganController', 'tambahTabungan']);
$router->get('bendahara/tabungan/edit_tabungan', ['TabunganController', 'editTabungan']);
$router->post('bendahara/tabungan/update_tabungan', ['TabunganController', 'updateTabungan']);
$router->post('bendahara/simpan_tabungan', ['TabunganController', 'simpanTabungan']);
$router->get('bendahara/tabungan/detail_tabungan', ['TabunganController', 'detailTabungan']);
$router->get('bendahara/tabungan/edit_tabungan', ['TabunganController', 'edit_detail_tabungan']);
$router->post('bendahara/tabungan/update_detail_tabungan', ['TabunganController', 'updateDetailTabungan']);

$router->get('bendahara/tarik_tabungan', ['TabunganController', 'tarikTabungan']);
$router->post('bendahara/simpan_tarik_tabungan', ['TabunganController', 'simpanTarikTabungan']);
$router->get('bendahara/laporan_tabungan', ['TabunganController', 'laporanTabungan']);
// Pemasukkan
$router->get('bendahara/rekap_pemasukan', ['PemasukkanController', 'index']);
$router->get('bendahara/pemasukan/tambah', ['PemasukkanController', 'tambah']);
$router->post('bendahara/pemasukan/simpan', ['PemasukkanController', 'simpan']);
$router->get('bendahara/pemasukan/edit', ['PemasukkanController', 'edit']);
$router->post('bendahara/pemasukan/update', ['PemasukkanController', 'update']);
$router->get('bendahara/pemasukan/hapus', ['PemasukkanController', 'hapus']);
// Pengeluaran
$router->get('bendahara/rekap_pengeluaran', ['PengeluaranController', 'rekapPengeluaran']);
$router->get('bendahara/pengeluaran/tambah', ['PengeluaranController', 'tambahPengeluaran']);
$router->post('bendahara/pengeluaran/simpan', ['PengeluaranController', 'simpanPengeluaran']);
$router->get('bendahara/pengeluaran/edit', ['PengeluaranController', 'editPengeluaran']);
$router->post('bendahara/pengeluaran/update', ['PengeluaranController', 'updatePengeluaran']);
$router->get('bendahara/pengeluaran/delete', ['PengeluaranController', 'hapusPengeluaran']);

$router->get('ortu/dashboard', ['OrangtuaController', 'dashboard']);
$router->get('orangtua/detail-anak', ['OrangtuaController', 'detailAnak']);

$router->get('ortu/profile', ['OrangTuaController', 'profile']);
$router->get('orangtua/edit-profile',  ['OrangTuaController', 'editProfile']);
$router->post('ortu/update-profile',  ['OrangTuaController', 'updateProfile']);
$router->get('orangtua/absensi', ['OrangTuaController', 'absensiAnak']);
$router->get('orangtua/tabungan', ['OrangTuaController', 'tabunganAnak']);
$router->get('orangtua/kontak_guru', ['OrangTuaController', 'kontakGuru']);

$router->dispatch();
?>
