<?php

use App\Http\Controllers\DataPeminjamController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\DetailPeminjamanController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
| These routes are loaded by the RouteServiceProvider and all of them
| will be assigned to the "web" middleware group. Make something great!
|
*/

// Halaman utama (public)
Route::get('/', function () {
    return redirect('login');
});

// Dashboard (hanya untuk user yang sudah login)

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');


// Halaman Profile (opsional dari Breeze)
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::resource('peminjam', DataPeminjamController::class);

    Route::resource('category', CategoryController::class);

    Route::resource('item', ItemController::class);

    Route::resource('peminjaman', PeminjamanController::class);

    Route::get('/detail-peminjaman/{id}', [DetailPeminjamanController::class, 'show'])
        ->name('detail-peminjaman.show');
        
    Route::put(
        '/detail-peminjaman/kembalikan-semua/{id}',
        [DetailPeminjamanController::class, 'kembalikanSemua']
    )->name('detail-peminjaman.kembalikan-semua');
    
    Route::put('/detail-peminjaman/{id}/kembalikan', [DetailPeminjamanController::class, 'update'])
    ->name('peminjaman.kembalikan-item');
});

// --------- ROUTES AUTH BREEZE -----------
require __DIR__ . '/auth.php';
