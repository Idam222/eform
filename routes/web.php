<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandServiceController;
use App\Http\Controllers\SuratKuasaController;
use App\Http\Controllers\PengukuranTanahController;
use App\Http\Controllers\BlokirCabutSitaController;

// Route untuk halaman utama yang menampilkan daftar layanan
Route::get('/', [LandServiceController::class, 'index'])->name('layanan.daftar');

// Route untuk menampilkan informasi layanan
Route::get('/info-blokir', [LandServiceController::class, 'infoBlokir'])->name('info.blokir');
Route::get('/info-sk', [LandServiceController::class, 'infoSk'])->name('info.sk');
// Tambahkan info_pengukuran_tanah.php jika ada, diasumsikan strukturnya mirip
Route::get('/info-pengukuran-tanah', [LandServiceController::class, 'infoPengukuranTanah'])->name('info.pengukuran');


// Route untuk menampilkan dan memproses form Surat Kuasa (SK)
Route::get('/form-sk', [SuratKuasaController::class, 'showForm'])->name('form.sk');
Route::post('/form-sk', [SuratKuasaController::class, 'generatePdf'])->name('form.sk.submit');

// Route untuk menampilkan dan memproses form Pengukuran Tanah
Route::get('/form-pengukuran-tanah', [PengukuranTanahController::class, 'showForm'])->name('form.pengukuran');
Route::post('/form-pengukuran-tanah', [PengukuranTanahController::class, 'generatePdf'])->name('form.pengukuran.submit');

Route::get('/form-blokir-cabut-sita', [BlokirCabutSitaController::class, 'showForm'])->name('form.blokir-cabut-sita');
Route::post('/form-blokir-cabut-sita', [BlokirCabutSitaController::class, 'generatePdf'])->name('form.blokir-cabut-sita.submit');

Route::post('/blokir-cabut-sita/pdf', [BlokirCabutSitaController::class, 'generatePdf']);
