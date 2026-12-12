
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\DudiController;
use App\Http\Controllers\LupaKataSandiController;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('homepage');
})->name('home');


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/lupa-kata-sandi', [LupaKataSandiController::class, 'index'])
        ->name('password.request');

    Route::post('/lupa-kata-sandi', [LupaKataSandiController::class, 'send'])
        ->name('password.email');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/siswa', [AdminController::class, 'siswa'])
            ->name('siswa');

        Route::get('/guru', [AdminController::class, 'guru'])
            ->name('guru');

        Route::get('/dudi', [AdminController::class, 'dudi'])
            ->name('dudi');

        Route::get('/penempatan', [AdminController::class, 'penempatan'])
            ->name('penempatan');

        Route::post('/penempatan', [AdminController::class, 'simpanPenempatan'])
            ->name('penempatan.simpan');

        Route::get('/laporan', [AdminController::class, 'laporan'])
            ->name('laporan');

        Route::get('/pengaturan', [AdminController::class, 'pengaturan'])
            ->name('pengaturan');

        Route::post('/pengaturan', [AdminController::class, 'simpanPengaturan'])
            ->name('pengaturan.simpan');
    });


/*
|--------------------------------------------------------------------------
| GURU
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:guru'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {

        Route::get('/dashboard', [GuruController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/data-siswa', [GuruController::class, 'dataSiswa'])
            ->name('data-siswa');

        Route::get('/detail-siswa/{id}', [GuruController::class, 'detailSiswa'])
            ->name('detail-siswa');

        Route::get('/verifikasi-jurnal', [GuruController::class, 'verifikasiJurnal'])
            ->name('verifikasi-jurnal');

        Route::post('/verifikasi-jurnal/{id}/keputusan', [GuruController::class, 'keputusanJurnal'])
            ->name('verifikasi-jurnal.keputusan');

        Route::get('/rekap-absensi', [GuruController::class, 'rekapAbsensi'])
            ->name('rekap-absensi');

        Route::get('/rekap-jurnal', [GuruController::class, 'rekapJurnalLaporan'])
            ->name('rekap-jurnal');

        // NOTIFIKASI GURU
        Route::get('/notifikasi', [GuruController::class, 'notifikasi'])
            ->name('notifikasi');

        Route::post('/notifikasi/tandai-semua', [GuruController::class, 'tandaiSemuaNotifikasiDibaca'])
            ->name('notifikasi.tandai-semua');
    });


/*
|--------------------------------------------------------------------------
| SISWA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {

        Route::get('/dashboard', [SiswaController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/profil', [SiswaController::class, 'profil'])
            ->name('profil');

        Route::get('/absensi', [SiswaController::class, 'absensi'])
            ->name('absensi');

        Route::post('/absensi/masuk', [SiswaController::class, 'masuk'])
            ->name('absensi.masuk');

        Route::post('/absensi/pulang', [SiswaController::class, 'pulang'])
            ->name('absensi.pulang');

        Route::get('/riwayat-absensi', [SiswaController::class, 'riwayatAbsensi'])
            ->name('riwayat-absensi');

        Route::get('/jurnal', [SiswaController::class, 'jurnal'])
            ->name('jurnal');

        Route::post('/jurnal', [SiswaController::class, 'simpanJurnal'])
            ->name('jurnal.simpan');

        Route::get('/riwayat-jurnal', [SiswaController::class, 'riwayatJurnal'])
            ->name('riwayat-jurnal');

        Route::get('/notifikasi', [SiswaController::class, 'notifikasi'])
            ->name('notifikasi');

        Route::post('/notifikasi/tandai-semua', [SiswaController::class, 'tandaiSemuaNotifikasiDibaca'])
            ->name('notifikasi.tandai-semua');

        Route::get('/laporan', [SiswaController::class, 'laporan'])
            ->name('laporan');
    });


/*
|--------------------------------------------------------------------------
| DUDI
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:dudi'])
    ->prefix('dudi')
    ->name('dudi.')
    ->group(function () {

        Route::get('/dashboard', [DudiController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/verifikasi-jurnal', [DudiController::class, 'verifikasi'])
            ->name('verifikasi');
    });
