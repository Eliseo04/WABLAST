<?php

use App\Http\Controllers\Autentikasi\LoginController;
use App\Http\Controllers\Main\BroadcastController;
use App\Http\Controllers\Main\DashboardController;
use App\Http\Controllers\Main\KontakController;
use App\Http\Controllers\Main\RiwayatController;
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

Route::get('Login', [LoginController::class,'Login']);
Route::get('Index', [DashboardController::class,'Index']);
Route::get('Kontak', [KontakController::class,'Kontak']);
Route::get('Broadcast', [BroadcastController::class,'Broad']);
Route::get('Riwayat', [RiwayatController::class,'Riwayat']);