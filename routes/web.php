<?php


use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\logincontroller;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\PegawaaiController;
use App\Http\Controllers\UserRoleController;
use App\Http\Controllers\MasukTugasController;
use App\Http\Controllers\MasukUjianController;
use App\Http\Middleware\CheckIdentitasPegawai;
use App\Http\Controllers\MasukUndanganController;
use App\Http\Controllers\MasukKeputusanController;

Route::get('/dashboard', function () {
    return view('dashboard', ['tittle'=>'Home Page']);
});

Route::controller(GoogleController::class)->group(function () {
    Route::get('auth/google', 'redirectGoogle')->name('auth.google');
    Route::get('auth/google/callback', 'handleGoogleCallback');

});

Route::middleware('auth')->group(function() {
    Route::get('identitas', [PegawaaiController::class, 'showForm'])->name('pegawai.identitas');
    Route::post('/pegawai/store', [PegawaaiController::class, 'storeForm'])->name('pegawai.store');

    Route::post('/surat', [SuratController::class, 'store'])->name('surat.store');

    Route::resource('surat', SuratController::class);

    Route::get('pilih', function () {
    return view('surat/macam_surat', ['tittle'=>'Home Page']);
});

Route::get('surat/{id}/pdf', [SuratController::class, 'generatePDF', 'convertToRoman'])->name('surat.pdf');

    Route::get('/surat/create/{jenis_surat_id}', [SuratController::class, 'create', 'convertToRoman'])->name('surat.create');

    // Route for fetching Sub Satuan Kerja via AJAX
    Route::get('/get-sub-satuan-kerja/{satuan_kerja_id}', [PegawaaiController::class, 'getSubSatuanKerja']);
    Route::get('/get-data-by-sub-satuan-kerja/{sub_satuan_kerja_id}', [PegawaaiController::class, 'getDataBySubSatuanKerja']);
});



// Route::resource('post', TugasController::class);
// Route::resource('posts', TugasController::class)->only(['index', 'show']);
// Route::resource( 'tugas', TugasController::class);
Route::get('/tugas', [TugasController::class, 'index'])->name('tugas.index');
Route::get('/tugas/create/{jenis_surat_id}', [TugasController::class, 'create'])->name('tugas.create');
Route::post('/tugas', [TugasController::class, 'store'])->name('tugas.store');
Route::get('/tugas/{id}/edit', [TugasController::class, 'edit'])->name('tugas.edit');
Route::put('/tugas/{id}', [TugasController::class, 'update'])->name('tugas.update');
Route::delete('/tugas/{id}', [TugasController::class, 'destroy'])->name('tugas.destroy');







Route::get('/login', [logincontroller::class, 'index']);

Route::post('/add-event', [GoogleController::class, 'addEventToCalendar'])->middleware('auth');
Route::get('/keluar', function () {
    return view('keluar');
});
Route::get('/masuk', function () {
    return view('masuk');
});
Route::get('/login', [logincontroller::class, 'index']);

// Terapkan middleware untuk semua route setelah login
Route::middleware(['auth', CheckIdentitasPegawai::class])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard'); // Ini akan mengarah ke resources/views/dashboard.blade.php
    })->name('dashboard');
    // Route lain setelah login
});

// Route form identitas
Route::get('/identitas', [PegawaaiController::class, 'showForm'])->name('identitas.form');
Route::post('/identitas', [PegawaaiController::class, 'storeForm'])->name('pegawai.store');




Route::get('/masuk_ujian', function () {
    return view('surat_masuk.ujian.index');
});

Route::get('/masuk_ujian/create', [MasukUjianController::class, 'create'])->name('masuk_ujian.create');
Route::post('/masuk_ujian', [MasukUjianController::class, 'store'])->name('masuk_ujian.store');
Route::get('/masuk_ujian/{id}/edit', [MasukUjianController::class, 'edit'])->name('masuk_ujian.edit');
Route::put('/masuk_ujian/{id}', [MasukUjianController::class, 'update'])->name('masuk_ujian.update');
Route::delete('/masuk_ujian/{id}', [MasukUjianController::class, 'destroy'])->name('masuk_ujian.destroy');


Route::get('/masuk_keputusan', [MasukKeputusanController::class, 'index'])->name('masuk_keputusan.index');
Route::get('/masuk_keputusan/create', [MasukKeputusanController::class, 'create'])->name('masuk_keputusan.create');
Route::post('/masuk_keputusan', [MasukKeputusanController::class, 'store'])->name('masuk_keputusan.store');
Route::get('/masuk_keputusan/{id}/edit', [MasukKeputusanController::class, 'edit'])->name('masuk_keputusan.edit');
Route::put('/masuk_keputusan/{id}', [MasukKeputusanController::class, 'update'])->name('masuk_keputusan.update');
Route::delete('/masuk_keputusan/{id}', [MasukKeputusanController::class, 'destroy'])->name('masuk_keputusan.destroy');


Route::get('/masuk_tugas', [MasukTugasController::class, 'index'])->name('masuk_tugas.index');
Route::get('/masuk_tugas/create', [MasukTugasController::class, 'create'])->name('masuk_tugas.create');
Route::post('/masuk_tugas', [MasukTugasController::class, 'store'])->name('masuk_tugas.store');
Route::get('/masuk_tugas/{id}/edit', [MasukTugasController::class, 'edit'])->name('masuk_tugas.edit');
Route::put('/masuk_tugas/{id}', [MasukTugasController::class, 'update'])->name('masuk_tugas.update');
Route::delete('/masuk_tugas/{id}', [MasukTugasController::class, 'destroy'])->name('masuk_tugas.destroy');



Route::get('/masuk_undangan', [MasukUndanganController::class, 'index'])->name('masuk_undangan.index');
Route::get('/masuk_undangan/create', [MasukUndanganController::class, 'create'])->name('masuk_undangan.create');
Route::post('/masuk_undangan', [MasukUndanganController::class, 'store'])->name('masuk_undangan.store');
Route::get('/masuk_undangan/{id}/edit', [MasukUndanganController::class, 'edit'])->name('masuk_undangan.edit');
Route::put('/masuk_undangan/{id}', [MasukUndanganController::class, 'update'])->name('masuk_undangan.update');
Route::delete('/masuk_undangan/{id}', [MasukUndanganController::class, 'destroy'])->name('masuk_undangan.destroy');


Route::get('milih', function () {
    return view('surat_masuk/undangan/pilih', ['tittle'=>'Home Page']);
});









Route::get('/chat', function () {
    return view('chat');
});

Route::get('/blog', function () {
    return view('Blog', ['tittle'=>'Blog']);
});
Route::get('/customer', function () {
    return view('customer', ['tittle'=>'Contact']);
});
Route::get('/aa', function () {
    return view('aa', ['tittle'=>'Contact']);
});

Route::resource('/product', \App\Http\Controllers\ProductController::class);


