<?php

use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\Master\HotelController;
use App\Http\Controllers\Admin\Master\KamarHotelController;
use App\Http\Controllers\Admin\Master\LokasiUmumController;
use App\Http\Controllers\Admin\Master\RuteController;
use App\Http\Controllers\API\RekomendasiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Referensi\KategoriWisataController;
use App\Http\Controllers\Admin\Referensi\FasilitasController;
use App\Http\Controllers\Admin\Referensi\TransportasiController;
use App\Http\Controllers\Admin\Master\WisataController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('web.index');
});

Route::get('auth/login', [AuthController::class, 'login'])->name('login');
Route::post('/admin/login', [AuthController::class, 'doLogin'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

Route::middleware('auth')->prefix('admin')->group(function () {

    Route::prefix('dashboard')->group(function(){
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    });

    Route::prefix('master')->group(function () {
        Route::prefix('wisata')->group(function () {
            Route::get('/', [WisataController::class, 'index'])
                ->name('master.wisata.index');
            Route::get('create', [WisataController::class, 'create'])
                ->name('master.wisata.create');
            Route::post('store', [WisataController::class, 'store'])
                ->name('master.wisata.store');
            Route::get('edit/{id}', [WisataController::class, 'edit'])
                ->name('master.wisata.edit');
            Route::put('update/{id}', [WisataController::class, 'update'])
                ->name('master.wisata.update');
            Route::delete('destroy/{id}', [WisataController::class, 'destroy'])
                ->name('master.wisata.destroy');

            Route::get('/{wisataId}/biaya', [WisataController::class, 'biayaWisata'])->name('master.wisata.biaya');
            Route::get('/{wisataId}/biaya/create', [WisataController::class, 'biayaWisataCreate'])->name('master.wisata.biaya.create');
            Route::post('/{wisataId}/biaya/store', [WisataController::class, 'biayaWisataStore'])->name('master.wisata.biaya.store');
            Route::delete('/{wisataId}/biaya/destroy{id}', [WisataController::class, 'biayaWisataDestroy'])->name('master.wisata.biaya.destroy');
        });

        Route::prefix('hotel')->group(function () {
            Route::get('/', [HotelController::class, 'index'])->name('master.hotel.index');
            Route::get('create', [HotelController::class, 'create'])->name('master.hotel.create');
            Route::post('store', [HotelController::class, 'store'])->name('master.hotel.store');
            Route::get('edit/{id}', [HotelController::class, 'edit'])->name('master.hotel.edit');
            Route::put('update/{id}', [HotelController::class, 'update'])->name('master.hotel.update');
            Route::delete('destroy/{id}', [HotelController::class, 'destroy'])->name('master.hotel.destroy');

            Route::prefix('kamar/{hotel}')->group(function () {
                Route::get('kamar', [KamarHotelController::class, 'index'])
                    ->name('master.hotel.kamar.index');
                Route::get('kamar/create', [KamarHotelController::class, 'create'])
                    ->name('master.hotel.kamar.create');
                Route::post('kamar', [KamarHotelController::class, 'store'])
                    ->name('master.hotel.kamar.store');
                Route::get('kamar/{kamar}/edit', [KamarHotelController::class, 'edit'])
                    ->name('master.hotel.kamar.edit');
                Route::put('kamar/{kamar}', [KamarHotelController::class, 'update'])
                    ->name('master.hotel.kamar.update');
                Route::delete('kamar/{kamar}', [KamarHotelController::class, 'destroy'])
                    ->name('master.hotel.kamar.destroy');
            });
            Route::prefix('{hotel}')->group(function () {
                Route::get('kamar', [KamarHotelController::class, 'index'])
                    ->name('master.hotel.kamar.index');
                Route::get('kamar/create', [KamarHotelController::class, 'create'])
                    ->name('master.hotel.kamar.create');
                Route::post('kamar', [KamarHotelController::class, 'store'])
                    ->name('master.hotel.kamar.store');
                Route::get('kamar/{kamar}/edit', [KamarHotelController::class, 'edit'])
                    ->name('master.hotel.kamar.edit');
                Route::put('kamar/{kamar}', [KamarHotelController::class, 'update'])
                    ->name('master.hotel.kamar.update');
                Route::delete('kamar/{kamar}', [KamarHotelController::class, 'destroy'])
                    ->name('master.hotel.kamar.destroy');
            });
        });

        Route::prefix('lokasi')->group(function () {
            Route::get('/', [LokasiUmumController::class, 'index'])
                ->name('master.lokasi.index');
            Route::get('create', [LokasiUmumController::class, 'create'])
                ->name('master.lokasi.create');
            Route::post('store', [LokasiUmumController::class, 'store'])
                ->name('master.lokasi.store');
            Route::get('edit/{id}', [LokasiUmumController::class, 'edit'])
                ->name('master.lokasi.edit');
            Route::put('update/{id}', [LokasiUmumController::class, 'update'])
                ->name('master.lokasi.update');
            Route::delete('destroy/{id}', [LokasiUmumController::class, 'destroy'])
                ->name('master.lokasi.destroy');
        });

        Route::prefix('rute')->group(function () {
            Route::get('/', [RuteController::class, 'index'])
                ->name('master.rute.index');
            Route::get('create', [RuteController::class, 'create'])
                ->name('master.rute.create');
            Route::post('store', [RuteController::class, 'store'])
                ->name('master.rute.store');
            Route::get('edit/{id}', [RuteController::class, 'edit'])
                ->name('master.rute.edit');
            Route::put('update/{id}', [RuteController::class, 'update'])
                ->name('master.rute.update');
            Route::delete('destroy/{id}', [RuteController::class, 'destroy'])
                ->name('master.rute.destroy');
        });
    });

    Route::prefix('referensi')->group(function () {

        Route::prefix('kategori-wisata')->group(function () {
            Route::get('/', [KategoriWisataController::class, 'index'])
                ->name('referensi.kategori-wisata.index');
            Route::get('create', [KategoriWisataController::class, 'create'])
                ->name('referensi.kategori-wisata.create');
            Route::post('store', [KategoriWisataController::class, 'store'])
                ->name('referensi.kategori-wisata.store');
            Route::get('edit/{id}', [KategoriWisataController::class, 'edit'])
                ->name('referensi.kategori-wisata.edit');
            Route::put('update/{id}', [KategoriWisataController::class, 'update'])
                ->name('referensi.kategori-wisata.update');
            Route::delete('destroy/{id}', [KategoriWisataController::class, 'destroy'])
                ->name('referensi.kategori-wisata.destroy');
        });

        Route::prefix('fasilitas')->group(function () {
            Route::get('/', [FasilitasController::class, 'index'])
                ->name('referensi.fasilitas.index');
            Route::get('create', [FasilitasController::class, 'create'])
                ->name('referensi.fasilitas.create');
            Route::post('store', [FasilitasController::class, 'store'])
                ->name('referensi.fasilitas.store');
            Route::get('edit/{id}', [FasilitasController::class, 'edit'])
                ->name('referensi.fasilitas.edit');
            Route::put('update/{id}', [FasilitasController::class, 'update'])
                ->name('referensi.fasilitas.update');
            Route::delete('destroy/{id}', [FasilitasController::class, 'destroy'])
                ->name('referensi.fasilitas.destroy');
        });

        Route::prefix('transportasi')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\Referensi\TransportasiController::class, 'index'])
                ->name('referensi.transportasi.index');
            Route::get('create', [App\Http\Controllers\Admin\Referensi\TransportasiController::class, 'create'])
                ->name('referensi.transportasi.create');
            Route::post('store', [App\Http\Controllers\Admin\Referensi\TransportasiController::class, 'store'])
                ->name('referensi.transportasi.store');
            Route::get('edit/{id}', [App\Http\Controllers\Admin\Referensi\TransportasiController::class, 'edit'])
                ->name('referensi.transportasi.edit');
            Route::put('update/{id}', [App\Http\Controllers\Admin\Referensi\TransportasiController::class, 'update'])
                ->name('referensi.transportasi.update');
            Route::delete('destroy/{id}', [App\Http\Controllers\Admin\Referensi\TransportasiController::class, 'destroy'])
                ->name('referensi.transportasi.destroy');
        });
    });

    Route::prefix('log')->group(function(){
        Route::get('/', [LogController::class, 'list'])->name('log.list');
        Route::get('/{id}', [LogController::class, 'show'])->name('log.detail');

    });

});




Route::get('/recommend', [RekomendasiController::class, 'recommendRoute']);
