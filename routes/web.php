
<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Auth\ControllerAuthLogin;
use App\Http\Controllers\Auth\ControllerAuthPengadu;
use App\Http\Controllers\Auth\ControllerAuthUser;
use App\Http\Controllers\Auth\ControllerAuthLogout;

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Dashboard\ControllerDashboardAdmin;
use App\Http\Controllers\Dashboard\ControllerDashboardPetugas;
use App\Http\Controllers\Dashboard\ControllerDashboardPengadu;

/*
|--------------------------------------------------------------------------
| MASTER DATA
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Master\ControllerUser;
use App\Http\Controllers\Master\ControllerPengadu;
use App\Http\Controllers\Master\ControllerKategori;
use App\Http\Controllers\Master\ControllerWilayah;
use App\Http\Controllers\Master\ControllerNegara;
use App\Http\Controllers\Master\ControllerPerusahaan;

/*
|--------------------------------------------------------------------------
| PMI
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\PMI\ControllerPmi;
use App\Http\Controllers\PMI\ControllerPmiPengadu;

/*
|--------------------------------------------------------------------------
| PENGADUAN DAN BUKTI
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Pengaduan\ControllerPengaduan;
use App\Http\Controllers\Pengaduan\ControllerBukti;
use App\Http\Controllers\Pengaduan\ControllerBuktiPengadu;
use App\Http\Controllers\Pengaduan\ControllerPengaduanAdmin;

/*
|--------------------------------------------------------------------------
| TINDAK LANJUT
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Tindaklanjut\ControllerTindaklanjut;
use App\Http\Controllers\Tindaklanjut\ControllerTindaklanjutAdmin;

/*
|--------------------------------------------------------------------------
| NOTIFIKASI
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Notifikasi\ControllerNotifikasi;

/*
|--------------------------------------------------------------------------
| RIWAYAT STATUS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Riwayat\ControllerRiwayatstatus;

/*
|--------------------------------------------------------------------------
| PENUGASAN
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Penugasan\ControllerPenugasan;

/*
|--------------------------------------------------------------------------
| LAPORAN
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Laporan\ControllerLaporan;

/*
|--------------------------------------------------------------------------
| LOG AKTIVITAS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Logaktivitas\ControllerLogaktivitas;


/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('landing.home');
})->name('landing.home');


/*
|--------------------------------------------------------------------------
| AUTHENTICATION ADMIN DAN PETUGAS
|--------------------------------------------------------------------------
*/

Route::get('/login', [
    ControllerAuthLogin::class,
    'showLogin'
])->name('login');

Route::post('/login', [
    ControllerAuthLogin::class,
    'login'
])->name('login.proses');

Route::post('/logout', [
    ControllerAuthLogout::class,
    'logout'
])->name('logout');


/*
|--------------------------------------------------------------------------
| AUTHENTICATION KHUSUS PENGADU
|--------------------------------------------------------------------------
*/

Route::prefix('pengadu')
    ->name('pengadu.')
    ->controller(ControllerAuthPengadu::class)
    ->group(function () {

        Route::get('/login', 'showLogin')
            ->name('login');

        Route::post('/login', 'login')
            ->name('login.proses');

        Route::get('/register', 'showRegister')
            ->name('register');

        Route::post('/register', 'register')
            ->name('register.proses');
    });


/*
|--------------------------------------------------------------------------
| ADMINISTRATOR
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth:user', 'role:admin'])
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [
            ControllerDashboardAdmin::class,
            'index'
        ])->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | MASTER DATA
        |--------------------------------------------------------------------------
        */

        Route::resource('user', ControllerUser::class);

        Route::resource('pengadu', ControllerPengadu::class);

        Route::resource('kategori', ControllerKategori::class);

        Route::resource('wilayah', ControllerWilayah::class);

        Route::resource('negara', ControllerNegara::class);

        Route::resource('perusahaan', ControllerPerusahaan::class);


        /*
        |--------------------------------------------------------------------------
        | DATA PMI
        |--------------------------------------------------------------------------
        */

        Route::resource('pmi', ControllerPmi::class);


        /*
        |--------------------------------------------------------------------------
        | DATA PENGADUAN
        |--------------------------------------------------------------------------
        */

        Route::prefix('pengaduan')
            ->name('pengaduan.')
            ->controller(ControllerPengaduanAdmin::class)
            ->group(function () {

                Route::get('/', 'index')
                    ->name('index');

                Route::get('/{id}', 'show')
                    ->name('show');

                Route::post('/{id}/tugaskan', 'tugaskan')
                    ->name('tugaskan');
            });


        /*
        |--------------------------------------------------------------------------
        | TINDAK LANJUT ADMIN
        |--------------------------------------------------------------------------
        */

        Route::prefix('tindaklanjut')
            ->name('tindaklanjut.')
            ->controller(ControllerTindaklanjutAdmin::class)
            ->group(function () {

                Route::get('/', 'index')
                    ->name('index');

                Route::get('/{id}', 'show')
                    ->name('show');
            });


        /*
        |--------------------------------------------------------------------------
        | RIWAYAT STATUS
        |--------------------------------------------------------------------------
        */

        Route::prefix('riwayatstatus')
            ->name('riwayatstatus.')
            ->controller(ControllerRiwayatstatus::class)
            ->group(function () {

                Route::get('/', 'index')
                    ->name('index');

                Route::get('/{id}', 'show')
                    ->name('show');
            });


        /*
        |--------------------------------------------------------------------------
        | PENUGASAN
        |--------------------------------------------------------------------------
        */

        Route::prefix('penugasan')
            ->name('penugasan.')
            ->controller(ControllerPenugasan::class)
            ->group(function () {

                Route::get('/', 'index')
                    ->name('index');

                Route::get('/{id}', 'show')
                    ->name('show');
            });


        /*
        |--------------------------------------------------------------------------
        | LAPORAN
        |--------------------------------------------------------------------------
        */

        Route::prefix('laporan')
            ->name('laporan.')
            ->controller(ControllerLaporan::class)
            ->group(function () {

                Route::get('/', 'index')
                    ->name('index');

                Route::get('/cetak', 'cetak')
                    ->name('cetak');
            });


        /*
        |--------------------------------------------------------------------------
        | LOG AKTIVITAS
        |--------------------------------------------------------------------------
        */

        Route::prefix('logaktivitas')
            ->name('logaktivitas.')
            ->controller(ControllerLogaktivitas::class)
            ->group(function () {

                Route::get('/', 'index')
                    ->name('index');

                Route::get('/{id}', 'show')
                    ->name('show');
            });
    });


/*
|--------------------------------------------------------------------------
| PETUGAS
|--------------------------------------------------------------------------
*/

Route::prefix('petugas')
    ->name('petugas.')
    ->middleware(['auth:user', 'role:petugas'])
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [
            ControllerDashboardPetugas::class,
            'index'
        ])->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | DATA PENGADUAN
        |--------------------------------------------------------------------------
        */

        Route::resource('pengaduan', ControllerPengaduan::class)
            ->except(['destroy']);


        /*
        |--------------------------------------------------------------------------
        | VERIFIKASI PENGADUAN
        |--------------------------------------------------------------------------
        */

        Route::patch('/pengaduan/{id}/verifikasi', [
            ControllerPengaduan::class,
            'verifikasi'
        ])->name('pengaduan.verifikasi');


        /*
        |--------------------------------------------------------------------------
        | BUKTI PENGADUAN PETUGAS
        |--------------------------------------------------------------------------
        */

        Route::prefix('pengaduan/{idpengaduan}/bukti')
            ->name('pengaduan.bukti.')
            ->controller(ControllerBukti::class)
            ->group(function () {

                Route::get('/', 'index')
                    ->name('index');

                Route::get('/create', 'create')
                    ->name('create');

                Route::post('/', 'store')
                    ->name('store');

                Route::get('/{idbukti}', 'show')
                    ->name('show');

                Route::get('/{idbukti}/edit', 'edit')
                    ->name('edit');

                Route::put('/{idbukti}', 'update')
                    ->name('update');

                Route::delete('/{idbukti}', 'destroy')
                    ->name('destroy');
            });


        /*
        |--------------------------------------------------------------------------
        | TINDAK LANJUT PENGADUAN
        |--------------------------------------------------------------------------
        */

        Route::prefix('pengaduan/{idpengaduan}/tindaklanjut')
            ->name('pengaduan.tindaklanjut.')
            ->controller(ControllerTindaklanjut::class)
            ->group(function () {

                Route::get('/', 'index')
                    ->name('index');

                Route::get('/create', 'create')
                    ->name('create');

                Route::post('/', 'store')
                    ->name('store');

                Route::get('/{idtindaklanjut}', 'show')
                    ->name('show');

                Route::get('/{idtindaklanjut}/edit', 'edit')
                    ->name('edit');

                Route::put('/{idtindaklanjut}', 'update')
                    ->name('update');

                Route::delete('/{idtindaklanjut}', 'destroy')
                    ->name('destroy');
            });
    });


/*
|--------------------------------------------------------------------------
| PENGADU
|--------------------------------------------------------------------------
*/

Route::prefix('pengadu')
    ->name('pengadu.')
    ->middleware(['auth:pengadu', 'role:pengadu'])
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [
            ControllerDashboardPengadu::class,
            'index'
        ])->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | DATA PENGADUAN
        |--------------------------------------------------------------------------
        */

        Route::resource('pengaduan', ControllerPengaduan::class)
            ->except(['destroy']);


        /*
        |--------------------------------------------------------------------------
        | BUKTI PENGADUAN PENGADU
        |--------------------------------------------------------------------------
        */

        Route::prefix('pengaduan/{idpengaduan}/bukti')
            ->name('pengaduan.bukti.')
            ->controller(ControllerBuktiPengadu::class)
            ->group(function () {

                Route::get('/', 'index')
                    ->name('index');

                Route::get('/tambah', 'create')
                    ->name('create');

                Route::post('/', 'store')
                    ->name('store');

                Route::get('/{idbukti}', 'show')
                    ->name('show');

                Route::get('/{idbukti}/download', 'download')
                    ->name('download');

                Route::get('/{idbukti}/edit', 'edit')
                    ->name('edit');

                Route::put('/{idbukti}', 'update')
                    ->name('update');

                Route::delete('/{idbukti}', 'destroy')
                    ->name('destroy');
            });


        /*
        |--------------------------------------------------------------------------
        | DATA PMI
        |--------------------------------------------------------------------------
        */

        Route::resource('pmi', ControllerPmiPengadu::class)
            ->except(['show']);


        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI
        |--------------------------------------------------------------------------
        */

        Route::prefix('notifikasi')
            ->name('notifikasi.')
            ->controller(ControllerNotifikasi::class)
            ->group(function () {

                Route::get('/', 'index')
                    ->name('index');

                Route::patch('/read-all', 'readAll')
                    ->name('readAll');

                Route::get('/{id}', 'show')
                    ->name('show');

                Route::patch('/{id}/read', 'read')
                    ->name('read');

                Route::delete('/{id}', 'destroy')
                    ->name('destroy');
            });


        /*
        |--------------------------------------------------------------------------
        | PROFIL PENGADU
        |--------------------------------------------------------------------------
        */

        Route::get('/profil', [
            ControllerAuthUser::class,
            'edit'
        ])->name('profil.edit');

        Route::put('/profil', [
            ControllerAuthUser::class,
            'update'
        ])->name('profil.update');
    });
