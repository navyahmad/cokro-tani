<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PetaController;
use App\Http\Controllers\TopsisController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PrediksiController;
use App\Http\Controllers\Admin\AdminBlogController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminPrediksiController;
use App\Http\Controllers\AhpsController;
use App\Http\Controllers\HasilPanenController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/peta', [PetaController::class, 'index'])->name('peta.index');
Route::get('/peta/search', [PetaController::class, 'search'])->name('peta.search');

Route::get('/komoditas', [TopsisController::class, 'index'])->name('komoditas.index');

Route::middleware(['auth', 'verified', 'role:admin_provinsi'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/export-csv', [DashboardController::class, 'exportCsv'])->name('dashboard.export-csv');
        Route::resource('blogs', AdminBlogController::class);
        Route::resource('users', AdminUserController::class);
        Route::patch('/users/{id}/approve', [AdminUserController::class, 'approve'])->name('users.approve');
        // Alokasi Pupuk Routes
        Route::get('/alokasi-pupuk', [App\Http\Controllers\AlokasiPupukController::class, 'index'])->name('alokasi-pupuk.index');
        Route::get('/alokasi-pupuk/create', [App\Http\Controllers\AlokasiPupukController::class, 'create'])->name('alokasi-pupuk.create');
        Route::post('/alokasi-pupuk', [App\Http\Controllers\AlokasiPupukController::class, 'store'])->name('alokasi-pupuk.store');
        Route::get('/alokasi-pupuk/{id}/edit', [App\Http\Controllers\AlokasiPupukController::class, 'edit'])->name('alokasi-pupuk.edit');
        Route::put('/alokasi-pupuk/{id}', [App\Http\Controllers\AlokasiPupukController::class, 'update'])->name('alokasi-pupuk.update');
        Route::delete('/alokasi-pupuk/{id}', [App\Http\Controllers\AlokasiPupukController::class, 'destroy'])->name('alokasi-pupuk.destroy');

        // Bulk Input Alokasi
        Route::get('/alokasi-pupuk/bulk/create', [App\Http\Controllers\AlokasiPupukController::class, 'bulkCreate'])->name('alokasi-pupuk.bulk-create');
        Route::post('/alokasi-pupuk/bulk', [App\Http\Controllers\AlokasiPupukController::class, 'bulkStore'])->name('alokasi-pupuk.bulk-store');

        // Simulasi AHP & TOPSIS 
        Route::get('/simulasi', [App\Http\Controllers\Admin\SimulasiController::class, 'index'])->name('simulasi.index');
        Route::post('/simulasi/hitung-bobot', [App\Http\Controllers\Admin\SimulasiController::class, 'hitungBobot'])->name('simulasi.hitungBobot');
        Route::post('/simulasi/hitung-ranking', [App\Http\Controllers\Admin\SimulasiController::class, 'hitungRanking'])->name('simulasi.hitungRanking');

        // AHP & TOPSIS (Data Real) 
        Route::get('/ahp-topsis', [App\Http\Controllers\Admin\AhpTopsisController::class, 'index'])->name('ahp-topsis.index');
        Route::post('/ahp-topsis/get-data', [App\Http\Controllers\Admin\AhpTopsisController::class, 'getData'])->name('ahp-topsis.getData');
        Route::post('/ahp-topsis/hitung-bobot', [App\Http\Controllers\Admin\AhpTopsisController::class, 'hitungBobot'])->name('ahp-topsis.hitungBobot');
        Route::post('/ahp-topsis/calculate', [App\Http\Controllers\Admin\AhpTopsisController::class, 'calculate'])->name('ahp-topsis.calculate');
        Route::get('/ahp-topsis/result', [App\Http\Controllers\Admin\AhpTopsisController::class, 'result'])->name('ahp-topsis.result');
        Route::get('/ahp-topsis/history', [App\Http\Controllers\Admin\AhpTopsisController::class, 'history'])->name('ahp-topsis.history');

        // AJAX route untuk ambil data wilayah
        Route::post('/ahp-topsis/get-wilayah-data', [App\Http\Controllers\Admin\AhpTopsisController::class, 'getWilayahData'])->name('ahp-topsis.getWilayahData');
    });

Route::middleware(['role:admin_provinsi,admin_wilayah'])->group(function () {
    // Komoditas 
    Route::prefix('komoditas')->group(function () {
        Route::get('/', [HasilPanenController::class, 'index'])->name('komoditas.index');

        // Data Hasil Panen
        Route::post('/simpan-panen', [HasilPanenController::class, 'simpanPanen'])->name('komoditas.simpan-panen');
        Route::post('/proses-update-panen', [HasilPanenController::class, 'prosesUpdatePanen'])->name('komoditas.proses-update-panen');
        Route::post('/batalkan-update-panen', [HasilPanenController::class, 'batalkanUpdatePanen'])->name('komoditas.batalkan-update-panen');

        // Data Distribusi Pupuk
        Route::post('/simpan-pupuk', [HasilPanenController::class, 'simpanPupuk'])->name('komoditas.simpan-pupuk');
        Route::post('/proses-update-pupuk', [HasilPanenController::class, 'prosesUpdatePupuk'])->name('komoditas.proses-update-pupuk');
        Route::post('/batalkan-update-pupuk', [HasilPanenController::class, 'batalkanUpdatePupuk'])->name('komoditas.batalkan-update-pupuk');

        // Export Excel
        Route::get('/export-excel', [HasilPanenController::class, 'exportExcel'])->name('komoditas.export-excel');
    });
});


Route::middleware(['auth', 'role:admin_provinsi'])->group(function () {

    Route::get('/admin/profile', [ProfileController::class, 'index'])->name('admin.profile');
    

    Route::get('/admin/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/admin/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    

    Route::get('/admin/profile/password/edit', [ProfileController::class, 'editPassword'])->name('profile.password.edit');
    Route::put('/admin/profile/password/update', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});

Route::get('/logout', function () {
    abort(404);
});

require __DIR__ . '/auth.php';