<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PsikologController;
use App\Http\Controllers\AdminPasienController;
use App\Http\Controllers\AdminPsikologController;
use App\Http\Controllers\AdminJadwalPsikologController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminKonsultasiController;
use App\Http\Controllers\AdminRatingController;
use App\Http\Controllers\AdminPaymentController;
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
        Route::resource('admin/pasiens', AdminPasienController::class)->names('admin.pasiens');
        Route::resource('admin/psikologs', AdminPsikologController::class)->names('admin.psikologs');
        Route::resource('admin/jadwal_psikologs', AdminJadwalPsikologController::class)->names('admin.jadwal_psikologs');
        Route::resource('admin/users', AdminUserController::class)->names('admin.users');
        Route::resource('admin/konsultasis', AdminKonsultasiController::class)->names('admin.konsultasis');
        Route::resource('admin/ratings', AdminRatingController::class)->names('admin.ratings');
        Route::resource('admin/payments', AdminPaymentController::class)->names('admin.payments');
    
    // User Dashboard
    Route::middleware('role:pasien')->get('/pasien/dashboard', [PasienController::class, 'index'])->name('pasien.dashboard');
    
    // Psikolog Dashboard
    Route::middleware('role:psikolog')->get('/psikolog/dashboard', [PsikologController::class, 'index'])->name('psikolog.dashboard');
});

require __DIR__.'/auth.php';
