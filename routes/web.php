<?php

use App\Http\Controllers\Autentikasi\LoginController;
use App\Http\Controllers\Main\BroadcastController;
use App\Http\Controllers\Main\DashboardController;
use App\Http\Controllers\Main\KontakController;
use App\Http\Controllers\Main\RiwayatController;
use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\Settings\SettingController;
use Illuminate\Support\Facades\Route;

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
    return view('Autentikasi.login');
});

// AUTENTIKASI
Route::get('Login', [LoginController::class, 'Login'])->name('login');
Route::post('Login', [LoginController::class, 'Authenticate'])->name('login.authenticate');
Route::post('Logout', [LoginController::class, 'Logout'])->name('logout')->middleware('auth:admin');

//MAIN
Route::get('Index', [DashboardController::class,'Index']);
Route::get('Kontak', [KontakController::class,'Kontak']);
Route::get('Broadcast', [BroadcastController::class,'Broad']);

Route::middleware('auth:admin')->group(function () {
    Route::get('Riwayat', [RiwayatController::class, 'Riwayat'])->name('riwayat');
});

// Kontak
Route::get('Kontak', [KontakController::class,'Kontak']);
Route::get('Kontak/data', [KontakController::class,'data'])->name('kontak.data');
Route::post('Kontak', [KontakController::class,'store']);
Route::put('Kontak/{contact}', [KontakController::class,'update']);
Route::delete('Kontak/bulk-destroy', [KontakController::class, 'destroyBulk'])
    ->name('kontak.bulk-destroy');
// route destroy single yang sudah ada, HARUS di bawah baris di atas
Route::delete('Kontak/{contact}', [KontakController::class, 'destroy']);

// //SETTINGS
// Route::get('Settings', [SettingController::class,'ATP']);

Route::middleware('auth:admin')->group(function () {
    Route::get('Index', [DashboardController::class,'Index']);
    Route::get('Kontak', [KontakController::class,'Kontak']);
    Route::get('Broadcast', [BroadcastController::class,'Broad']);
    Route::get('Riwayat', [RiwayatController::class,'Riwayat']);
    Route::get('Settings', [SettingController::class,'ATP']);
    Route::get('Profile', [ProfileController::class, 'Profile'])->name('profile');
    Route::put('Profile', [ProfileController::class, 'Update'])->name('profile.update');
    Route::put('Profile/Password', [ProfileController::class, 'ChangePassword'])->name('profile.password');

    //SETTINGS
    Route::prefix('Settings')->name('settings.')->group(function () {
        Route::get('/', [SettingController::class, 'index'])->name('index');
        Route::post('generate-qr', [SettingController::class, 'generateQr'])->name('generate-qr');
        Route::post('refresh-qr', [SettingController::class, 'refreshQr'])->name('refresh-qr');
        Route::get('check-status', [SettingController::class, 'checkStatus'])->name('check-status');
        Route::post('disconnect', [SettingController::class, 'disconnect'])->name('disconnect');
    });

    //BROADCAST (API-like endpoints yang dipakai oleh JS di halaman Broadcast)
    Route::prefix('broadcast')->name('broadcast.')->group(function () {
        Route::get('list', [BroadcastController::class, 'list'])->name('list');
        Route::get('contacts', [BroadcastController::class, 'contactOptions'])->name('contacts');

        Route::post('/', [BroadcastController::class, 'store'])->name('store');
        Route::put('{id}', [BroadcastController::class, 'update'])->name('update');
        Route::delete('{id}', [BroadcastController::class, 'destroy'])->name('destroy');

        Route::post('{id}/contacts', [BroadcastController::class, 'attachContacts'])->name('attach-contacts');
        Route::post('{id}/send-next', [BroadcastController::class, 'sendNext'])->name('send-next');
        Route::post('{id}/stop', [BroadcastController::class, 'stop'])->name('stop');
        Route::get('{id}/detail', [BroadcastController::class, 'detail'])->name('detail');
    });
});