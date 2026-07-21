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
// Autentikasi
Route::get('Login', [LoginController::class, 'Login'])->name('login');
Route::post('Login', [LoginController::class, 'Authenticate'])->name('login.authenticate');
Route::post('Logout', [LoginController::class, 'Logout'])->name('logout');
//MAIN
Route::get('Index', [DashboardController::class,'Index']);
Route::get('Kontak', [KontakController::class,'Kontak']);
Route::get('Broadcast', [BroadcastController::class,'Broad']);
Route::get('Riwayat', [RiwayatController::class,'Riwayat']);

//BROADCAST - API (dipakai oleh JS di halaman Broadcast)
Route::prefix('broadcast')->group(function () {
    Route::get('list', [BroadcastController::class, 'list']);
    Route::get('contacts', [BroadcastController::class, 'contactOptions']);
    Route::post('/', [BroadcastController::class, 'store']);
    Route::put('{id}', [BroadcastController::class, 'update']);
    Route::delete('{id}', [BroadcastController::class, 'destroy']);
    Route::post('{id}/contacts', [BroadcastController::class, 'attachContacts']);
    Route::post('{id}/send-next', [BroadcastController::class, 'sendNext']);
    Route::post('{id}/stop', [BroadcastController::class, 'stop']);
    Route::get('{id}/detail', [BroadcastController::class, 'detail']);
});

//SETTINGS
//SETTINGS
Route::get('Settings', [SettingController::class,'ATP']);
Route::get('Profile', [ProfileController::class,'Profile'])->name('profile');
Route::put('Profile', [ProfileController::class, 'update'])->name('profile.update');
Route::put('Profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
