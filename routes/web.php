<?php

use App\Http\Controllers\AnggaranKeseluruhanController;
use App\Http\Controllers\AsalSuratController;
use App\Http\Controllers\BerkasController;
use App\Http\Controllers\CaraBayarController;
use App\Http\Controllers\HariLiburController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IndukUnitKerjaController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\KategoriPengawasanController;
use App\Http\Controllers\MonitoringAnggaranController;
use App\Http\Controllers\MonitoringKegiatanController;
use App\Http\Controllers\MonitoringSTOperatorController;
use App\Http\Controllers\MonitoringTindakLanjutController;
use App\Http\Controllers\NomorAkunController;
use App\Http\Controllers\SessionsController;
use App\Http\Controllers\SubKategoriPengawasanController;
use App\Http\Controllers\TimAnggaranBulanController;
use App\Http\Controllers\TimAnggaranController;
use App\Http\Controllers\UnitKerjaController;
use App\Http\Controllers\UnitProvinceController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::group(['middleware' => ['auth', 'profile']], function () {
    Route::group(['as' => 'api.', 'prefix' => 'api'], function () {
        Route::get('induk-kerja-unit', [IndukUnitKerjaController::class, 'get_api'])->name('induk-kerja-unit');
        Route::get('kerja-unit', [UnitKerjaController::class, 'get_api'])->name('kerja-unit');
        Route::get('jabatan', [JabatanController::class, 'get_api'])->name('jabatan');
        Route::get('kategori-pengawasan', [KategoriPengawasanController::class, 'get_api'])->name('kategori-pengawasan');
        Route::get('users', [UserController::class, 'get_api'])->name('users');
        Route::get('tim-anggaran', [TimAnggaranController::class, 'get_api'])->name('tim-anggaran');
        Route::get('monitoring-st-operators', [MonitoringSTOperatorController::class, 'get_api'])->name('monitoring-st-operators');
        Route::get('nomor-akun', [NomorAkunController::class, 'get_api'])->name('nomor-akun');
        Route::get('cara-bayar', [CaraBayarController::class, 'get_api'])->name('cara-bayar');
        Route::get('monitoring-anggaran/get_info_per_pic/{id}', [MonitoringAnggaranController::class, 'get_info_per_pic'])->name('monitoring-anggaran.get_info_per_pic');
        Route::get('kerja-unit-province', [MonitoringTindakLanjutController::class, 'get_api_unit'])->name('unit-kerja-province');
    });

    Route::group(['as' => 'datatable.', 'prefix' => 'datatable'], function () {
        Route::get('induk-unit-kerja', [IndukUnitKerjaController::class, 'get_datatable'])->name('induk-unit-kerja')->middleware('master-data');
        Route::get('unit-kerja', [UnitKerjaController::class, 'get_datatable'])->name('unit-kerja')->middleware('master-data');
        Route::get('unit-province', [UnitProvinceController::class, 'get_datatable'])->name('unit-province')->middleware('master-data');
        Route::get('jabatan', [JabatanController::class, 'get_datatable'])->name('jabatan')->middleware('master-data');
        Route::get('berkas', [BerkasController::class, 'get_datatable'])->name('berkas')->middleware('master-data');
        Route::get('hari-libur', [HariLiburController::class, 'get_datatable'])->name('hari-libur')->middleware('master-data');
        Route::get('tim-anggaran', [TimAnggaranController::class, 'get_datatable'])->name('tim-anggaran')->middleware('master-data');
        Route::get('tim-anggaran-bulan', [TimAnggaranBulanController::class, 'get_datatable'])->name('tim-anggaran-bulans')->middleware('master-data');
        Route::get('kategori-pengawasan', [KategoriPengawasanController::class, 'get_datatable'])->name('kategori-pengawasan')->middleware('master-data');
        Route::get('sub-kategori-pengawasan', [SubKategoriPengawasanController::class, 'get_datatable'])->name('sub-kategori-pengawasan')->middleware('master-data');
        Route::get('nomor-akun', [NomorAkunController::class, 'get_datatable'])->name('nomor-akun')->middleware('master-data');
        Route::get('asal-surat', [AsalSuratController::class, 'get_datatable'])->name('asal-surat')->middleware('master-data');
        Route::get('anggaran-keseluruhan', [AnggaranKeseluruhanController::class, 'get_datatable'])->name('anggaran-keseluruhan')->middleware('master-data');
        Route::get('cara-bayar', [CaraBayarController::class, 'get_datatable'])->name('cara-bayar')->middleware('master-data');
        Route::get('users', [UserController::class, 'get_datatable'])->name('users')->middleware('master-data');
        Route::get('monitoring-st-operator', [MonitoringSTOperatorController::class, 'get_datatable'])->name('monitoring-st-operators');
        Route::get('monitoring-anggaran', [MonitoringAnggaranController::class, 'get_datatable'])->name('monitoring-anggarans')->middleware('monitoring-anggaran-user');
        Route::get('monitoring-anggaran-user', [MonitoringAnggaranController::class, 'get_datatable_user'])->name('monitoring-anggaran-users');
        Route::get('monitoring-kegiatan', [MonitoringKegiatanController::class, 'get_datatable'])->name('monitoring-kegiatans');
        Route::get('without-monitoring-kegiatan', [MonitoringKegiatanController::class, 'get_datatable_without'])->name('without-monitoring-kegiatans');
    });

    Route::group(['as' => 'store.', 'prefix' => 'store'], function () {
        Route::post('induk-unit-kerja', [IndukUnitKerjaController::class, 'store'])->name('induk-unit-kerja');
        Route::post('unit-kerja', [UnitKerjaController::class, 'store'])->name('unit-kerja');
        Route::post('unit-province', [UnitProvinceController::class, 'store'])->name('unit-province');
        Route::post('jabatan', [JabatanController::class, 'store'])->name('jabatan');
        Route::post('berkas', [BerkasController::class, 'store'])->name('berkas');
        Route::post('hari-libur', [HariLiburController::class, 'store'])->name('hari-libur');
        Route::post('tim-anggaran', [TimAnggaranController::class, 'store'])->name('tim-anggaran');
        Route::post('kategori-pengawasan', [KategoriPengawasanController::class, 'store'])->name('kategori-pengawasan');
        Route::post('sub-kategori-pengawasan', [SubKategoriPengawasanController::class, 'store'])->name('sub-kategori-pengawasan');
        Route::post('nomor-akun', [NomorAkunController::class, 'store'])->name('nomor-akun');
        Route::post('asal-surat', [AsalSuratController::class, 'store'])->name('asal-surat');
        Route::post('anggaran-keseluruhan', [AnggaranKeseluruhanController::class, 'store'])->name('anggaran-keseluruhan');
        Route::post('cara-bayar', [CaraBayarController::class, 'store'])->name('cara-bayar');
        Route::post('monitoring-anggaran', [MonitoringAnggaranController::class, 'store'])->name('monitoring-anggarans');
        Route::post('monitoring-tindak-lanjut', [MonitoringAnggaranController::class, 'store'])->name('monitoring-tindak-lanjuts');
    });

    Route::group(['as' => 'update.', 'prefix' => 'update'], function () {
        Route::put('induk-unit-kerja', [IndukUnitKerjaController::class, 'update'])->name('induk-unit-kerja');
        Route::put('unit-kerja', [UnitKerjaController::class, 'update'])->name('unit-kerja');
        Route::put('unit-province', [UnitProvinceController::class, 'update'])->name('unit-province');
        Route::put('jabatan', [JabatanController::class, 'update'])->name('jabatan');
        Route::put('berkas', [BerkasController::class, 'update'])->name('berkas');
        Route::put('hari-libur', [HariLiburController::class, 'update'])->name('hari-libur');
        Route::put('tim-anggaran', [TimAnggaranController::class, 'update'])->name('tim-anggaran');
        Route::put('kategori-pengawasan', [KategoriPengawasanController::class, 'update'])->name('kategori-pengawasan');
        Route::put('sub-kategori-pengawasan', [SubKategoriPengawasanController::class, 'update'])->name('sub-kategori-pengawasan');
        Route::put('nomor-akun', [NomorAkunController::class, 'update'])->name('nomor-akun');
        Route::put('asal-surat', [AsalSuratController::class, 'update'])->name('asal-surat');
        Route::put('anggaran-keseluruhan', [AnggaranKeseluruhanController::class, 'update'])->name('anggaran-keseluruhan');
        Route::put('cara-bayar', [CaraBayarController::class, 'update'])->name('cara-bayar');
        Route::put('monitoring-anggaran', [MonitoringAnggaranController::class, 'update'])->name('monitoring-anggarans');
        Route::put('monitoring-tindak-lanjut', [MonitoringAnggaranController::class, 'update'])->name('monitoring-tindak-lanjuts');
    });

    Route::group(['as' => 'destroy.', 'prefix' => 'destroy'], function () {
        Route::delete('induk-unit-kerja', [IndukUnitKerjaController::class, 'destroy'])->name('induk-unit-kerja');
        Route::delete('unit-kerja', [UnitKerjaController::class, 'destroy'])->name('unit-kerja');
        Route::delete('unit-province', [UnitProvinceController::class, 'destroy'])->name('unit-province');
        Route::delete('jabatan', [JabatanController::class, 'destroy'])->name('jabatan');
        Route::delete('berkas', [BerkasController::class, 'destroy'])->name('berkas');
        Route::delete('hari-libur', [HariLiburController::class, 'destroy'])->name('hari-libur');
        Route::delete('tim-anggaran', [TimAnggaranController::class, 'destroy'])->name('tim-anggaran');
        Route::delete('kategori-pengawasan', [KategoriPengawasanController::class, 'destroy'])->name('kategori-pengawasan');
        Route::delete('sub-kategori-pengawasan', [SubKategoriPengawasanController::class, 'destroy'])->name('sub-kategori-pengawasan');
        Route::delete('nomor-akun', [NomorAkunController::class, 'destroy'])->name('nomor-akun');
        Route::delete('asal-surat', [AsalSuratController::class, 'destroy'])->name('asal-surat');
        Route::delete('anggaran-keseluruhan', [AnggaranKeseluruhanController::class, 'destroy'])->name('anggaran-keseluruhan');
        Route::delete('cara-bayar', [CaraBayarController::class, 'destroy'])->name('cara-bayar');
        Route::delete('monitoring-anggaran', [MonitoringAnggaranController::class, 'destroy'])->name('monitoring-anggarans');
        Route::delete('monitoring-tindak-lanjut', [MonitoringAnggaranController::class, 'destroy'])->name('monitoring-tindak-lanjuts');
    });

    Route::put('monitoring-anggaran/detail/{id}/status', [MonitoringAnggaranController::class, 'update_status'])->name('monitoring-anggarans.update_status')->middleware('form-monitoring');

    Route::get('refresh-csrf', function () {
        return csrf_token();
    });

    Route::get('/', [HomeController::class, 'home']);
    Route::get('/dashboard', [HomeController::class, 'home'])->name('dashboard');
    Route::post('/dashboard/data', [HomeController::class, 'data'])->name('dashboard.data');
    Route::get('/profile', [HomeController::class, 'profile'])->name('profile');
    Route::put('/profile', [HomeController::class, 'profile_update'])->name('profile.update');

    Route::resource('induk-unit-kerja', IndukUnitKerjaController::class)->middleware('master-data');
    Route::resource('unit-kerja', UnitKerjaController::class)->middleware('master-data');
    Route::resource('unit-province', UnitProvinceController::class)->middleware('master-data');
    Route::resource('jabatan', JabatanController::class)->middleware('master-data');
    Route::resource('berkas', BerkasController::class)->middleware('master-data');
    Route::get('hari-libur/check', [HariLiburController::class, 'check'])->name('hari-libur.check');
    Route::resource('hari-libur', HariLiburController::class)->middleware('master-data');
    Route::resource('tim-anggaran', TimAnggaranController::class)->middleware('master-data');
    Route::resource('tim-anggaran-bulan', TimAnggaranBulanController::class)->names('tim-anggaran-bulans')->middleware('master-data');
    Route::resource('kategori-pengawasan', KategoriPengawasanController::class)->middleware('master-data');
    Route::resource('sub-kategori-pengawasan', SubKategoriPengawasanController::class)->middleware('master-data');
    Route::resource('nomor-akun', NomorAkunController::class)->middleware('master-data');
    Route::resource('asal-surat', AsalSuratController::class)->middleware('master-data');
    Route::resource('anggaran-keseluruhan', AnggaranKeseluruhanController::class)->middleware('master-data');
    Route::resource('cara-bayar', CaraBayarController::class)->middleware('master-data');
    Route::resource('users', UserController::class)->middleware('master-data');
    Route::resource('monitoring-st-operator', MonitoringSTOperatorController::class)->except('store', 'update')->names('monitoring-st-operators');
    Route::resource('monitoring-st-operator', MonitoringSTOperatorController::class)->only('store', 'update')->names('monitoring-st-operators')->middleware('form-monitoring');
    Route::resource('monitoring-anggaran', MonitoringAnggaranController::class)->except('store', 'update')->names('monitoring-anggarans')->middleware('monitoring-anggaran-user');
    Route::get('monitoring-anggaran-user', [MonitoringAnggaranController::class, 'index_user'])->name('monitoring-anggaran-users.index');
    Route::resource('monitoring-anggaran', MonitoringAnggaranController::class)->only('store', 'update')->names('monitoring-anggarans')->middleware('form-monitoring');
    Route::resource('monitoring-kegiatan', MonitoringKegiatanController::class)->names('monitoring-kegiatans')->middleware('monitoring-kegiatan');
    Route::get('download-files/monitoring-kegiatan', [MonitoringKegiatanController::class, 'downloadFiles'])->name('download-files.monitoring-kegiatan');
    Route::get('data/monitoring-kegiatan', [MonitoringKegiatanController::class, 'data'])->name('monitoring-kegiatans.data');
    Route::get('data/monitoring-kegiatan/uncomplete', [MonitoringKegiatanController::class, 'uncomplete'])->name('monitoring-kegiatans.uncomplete');
    Route::resource('monitoring-tindak-lanjut', MonitoringTindakLanjutController::class)->names('monitoring-tindak-lanjuts')->middleware('monitoring-tindak-lanjut');

    Route::get('/logout', [SessionsController::class, 'destroy']);
    Route::get('/login', function () {
        return view('dashboard');
    })->name('sign-up');
});

Route::group(['middleware' => 'guest'], function () {
    Route::get('/login', [SessionsController::class, 'create'])->name('login');
    Route::post('/session', [SessionsController::class, 'store']);
});
