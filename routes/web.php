<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\SubKriteriaController;
use App\Http\Controllers\AhpController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\SawController;
use App\Http\Controllers\PenerimaController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Manajemen Mahasiswa
    Route::resource('mahasiswa', MahasiswaController::class);
    Route::post('mahasiswa/import', [MahasiswaController::class, 'import'])->name('mahasiswa.import');
    Route::get('mahasiswa/template/download', [MahasiswaController::class, 'downloadTemplate'])->name('mahasiswa.template');

    // Manajemen Periode
    Route::resource('periode', PeriodeController::class);
    Route::post('periode/{periode}/activate', [PeriodeController::class, 'activate'])->name('periode.activate');

    // Manajemen Kriteria
    Route::resource('kriteria', KriteriaController::class);

    // Manajemen Sub-Kriteria
    Route::prefix('kriteria/{kriteria}/sub-kriteria')->name('sub-kriteria.')->group(function () {
        Route::get('/', [SubKriteriaController::class, 'index'])->name('index');
        Route::get('/create', [SubKriteriaController::class, 'create'])->name('create');
        Route::post('/', [SubKriteriaController::class, 'store'])->name('store');
        Route::get('/{subKriteria}/edit', [SubKriteriaController::class, 'edit'])->name('edit');
        Route::put('/{subKriteria}', [SubKriteriaController::class, 'update'])->name('update');
        Route::delete('/{subKriteria}', [SubKriteriaController::class, 'destroy'])->name('destroy');
    });

    // AHP - Pairwise Comparison
    Route::get('ahp', [AhpController::class, 'index'])->name('ahp.index');
    Route::get('ahp/periode/{periode}', [AhpController::class, 'show'])->name('ahp.show');
    Route::post('ahp/periode/{periode}/save', [AhpController::class, 'save'])->name('ahp.save');
    Route::post('ahp/periode/{periode}/calculate', [AhpController::class, 'calculate'])->name('ahp.calculate');

    // Penilaian Mahasiswa
    Route::get('penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
    Route::get('penilaian/periode/{periode}', [PenilaianController::class, 'show'])->name('penilaian.show');
    Route::get('penilaian/mahasiswa/{mahasiswa}/periode/{periode}', [PenilaianController::class, 'form'])->name('penilaian.form');
    Route::post('penilaian/save', [PenilaianController::class, 'save'])->name('penilaian.save');

    // SAW - Perhitungan & Peringkat
    Route::get('saw', [SawController::class, 'index'])->name('saw.index');
    Route::get('saw/periode/{periode}', [SawController::class, 'show'])->name('saw.show');
    Route::post('saw/periode/{periode}/calculate', [SawController::class, 'calculate'])->name('saw.calculate');
    Route::get('saw/periode/{periode}/detail/{mahasiswa}', [SawController::class, 'detail'])->name('saw.detail');

    // Penentuan Penerima
    Route::get('penerima', [PenerimaController::class, 'index'])->name('penerima.index');
    Route::get('penerima/periode/{periode}', [PenerimaController::class, 'show'])->name('penerima.show');
    Route::post('penerima/periode/{periode}/generate', [PenerimaController::class, 'generate'])->name('penerima.generate');
    Route::post('penerima/{penerima}/update-status', [PenerimaController::class, 'updateStatus'])->name('penerima.update-status');
    Route::get('penerima/{periode}/download-pdf', [PenerimaController::class, 'downloadPdf'])->name('penerima.downloadPdf');
    Route::get('penerima/{periode}/download-excel', [PenerimaController::class, 'downloadExcel'])->name('penerima.downloadExcel');

    // Laporan
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/ahp/{periode}/pdf', [LaporanController::class, 'ahpPdf'])->name('laporan.ahp.pdf');
    Route::get('laporan/ahp/{periode}/excel', [LaporanController::class, 'ahpExcel'])->name('laporan.ahp.excel');
    Route::get('laporan/saw/{periode}/pdf', [LaporanController::class, 'sawPdf'])->name('laporan.saw.pdf');
    Route::get('laporan/saw/{periode}/excel', [LaporanController::class, 'sawExcel'])->name('laporan.saw.excel');
    Route::get('laporan/penerima/{periode}/pdf', [LaporanController::class, 'penerimaPdf'])->name('laporan.penerima.pdf');
    Route::get('laporan/penerima/{periode}/excel', [LaporanController::class, 'penerimaExcel'])->name('laporan.penerima.excel');
});

require __DIR__ . '/auth.php';
