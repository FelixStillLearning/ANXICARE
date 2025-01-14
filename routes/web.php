<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PsikologController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\JurnalController;
use App\Http\Controllers\KonsultasiController;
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
    return view('welcome');
});

// Route untuk dashboard utama, redirect berdasarkan role
Route::middleware(['auth', 'verified'])->get('/dashboard', function () {
    $role = auth()->user()->role;

    switch ($role) {
        case 'admin':
            return redirect()->route('admin.dashboard');
        case 'pasien':
            return redirect()->route('pasien.dashboard');
        case 'psikolog':
            return redirect()->route('psikolog.dashboard');
        default:
            return redirect('/home');
    }
})->name('dashboard');

// Group routes yang hanya bisa diakses oleh pengguna yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Admin Dashboard
    Route::middleware('role:admin')->get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // User Dashboard
    Route::middleware('role:pasien')->get('/pasien/dashboard', [PasienController::class, 'index'])->name('pasien.dashboard');
    
    // Psikolog Dashboard
    Route::middleware('role:psikolog')->get('/psikolog/dashboard', [PsikologController::class, 'index'])->name('psikolog.dashboard');
});
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
require __DIR__.'/auth.php';

Route::get('/konsul', [KonsultasiController::class, 'index']);
Route::get('/jurnal', [JurnalController::class, 'index']);
