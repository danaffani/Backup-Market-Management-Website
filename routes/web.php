<?php

use App\Http\Controllers\LocalAdminAuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KonfigurasiController;
use App\Http\Controllers\PasarController;
use App\Http\Controllers\PemilikController;
use App\Http\Controllers\PengelolaController;
use App\Http\Controllers\RiwayatIuranController;
use App\Http\Controllers\RiwayatPemilikanController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\KotaController;
use App\Models\Konfigurasi;
use App\Models\Kota;
use App\Models\Pengelola;
use App\Models\RiwayatIuran;
use App\Models\RiwayatPemilikan;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::get('/', [DashboardController::class, 'landing'])->name('landing');



Route::middleware(['auth'])->group(function () {
    Route::resources([
        'konfigurasi' => KonfigurasiController::class,
        'pemilik' => PemilikController::class,
        'pengelola' => PengelolaController::class,
        'riwayatIuran' => RiwayatIuranController::class,
        'riwayatPemilikan' => RiwayatPemilikanController::class,
        'kota' => KotaController::class,
        // 'tenant' => TenantController::class,
    ]);
});

Route::middleware(['isLocalAdmin'])->group(function () {
    Route::resources([
        'tenant' => TenantController::class,
        'riwayatIuran' => RiwayatIuranController::class,
        'riwayatPemilikan' => RiwayatPemilikanController::class,
        'pemilik' => PemilikController::class,
        'pasar' => PasarController::class,
    ]);
    
    Route::get('pasar_chart', [PasarController::class, 'chart'])->name('pasar.chart');
    Route::get('/tenant_chart', [TenantController::class, 'tenantsPerPasar'])->name('tenant.chart');
});

Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/local_admin_register', [LocalAdminAuthController::class, 'showRegistrationForm'])->name('local_admin.register');
Route::post('/local_admin_register', [LocalAdminAuthController::class, 'register']);
Route::get('/local_admin_login', [LocalAdminAuthController::class, 'showLoginForm'])->name('local_admin.login');
Route::post('/local_admin_login', [LocalAdminAuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');
Route::get('/local_admin_dashboard', function () {
    return view('local_admin.dashboard', ['isLocalAdmin'=> true]);
})->name('local_admin.dashboard')->middleware('isLocalAdmin');
Route::get('/map', [MapController::class, 'map'])->name('map');

Route::get('/export', [PasarController::class, 'export'])->name('pasar.export')->middleware('auth');

Route::get('/pasar_export', [PasarController::class, 'export'])->name('pasar.export')->middleware('auth');
Route::post('/pasar_import', [PasarController::class, 'import'])->name('pasar.import')->middleware('auth');
Route::get('/pemilik_export', [PemilikController::class, 'export'])->name('pemilik.export')->middleware('auth');
Route::get('/pemilik_import', [PemilikController::class, 'import'])->name('pemilik.import')->middleware('auth');
Route::get('/pengelola_export', [PengelolaController::class, 'export'])->name('pengelola.export')->middleware('auth');
Route::post('/pengelola_import', [PengelolaController::class, 'import'])->name('pengelola.import')->middleware('auth');
Route::get('/riwayatluran_export', [RiwayatIuranController::class, 'export'])->name('riwayatIuran.export')->middleware('auth');
Route::post('/riwayatIuran_import', [RiwayatIuranController::class, 'import'])->name('riwayatIuran.import')->middleware('auth');
Route::get('/riwayatpemilikan_export', [RiwayatPemilikanController::class, 'export'])->name('riwayatPemilikan.export')->middleware('auth');
Route::post('/riwayatPemilikan_import', [RiwayatPemilikanController::class, 'import'])->name('riwayatPemilikan.import')->middleware('auth');
Route::get('/tenant_export', [TenantController::class, 'export'])->name('tenant.export')->middleware('auth');
Route::post('/tenant_import', [TenantController::class, 'import'])->name('tenant.import')->middleware('auth');
Route::get('/konfigurasi_export', [KonfigurasiController::class, 'export'])->name('konfigurasi.export')->middleware('auth');
Route::post('/konfigurasi_import', [KonfigurasiController::class, 'import'])->name('konfigurasi.import')->middleware('auth');
Route::get('/kota_export', [KotaController::class, 'export'])->name('kota.export')->middleware('auth');
Route::post('/kota_import', [KotaController::class, 'import'])->name('kota.import')->middleware('auth');

Route::get('/bas', [PasarController::class, 'bas'])->name('pasar.bas');