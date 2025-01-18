<?php
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminPasienController;
use App\Http\Controllers\AdminPsikologController;
use App\Http\Controllers\AdminJadwalPsikologController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminKonsultasiController;
use App\Http\Controllers\AdminRatingController;
use App\Http\Controllers\AdminPaymentController;
use App\Http\Controllers\JurnalController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\JadwalKonsulController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PsikologController;
use App\Http\Controllers\Tambah_Jurnal_Controller;
use App\Http\Controllers\AboutController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Group routes yang hanya bisa diakses oleh pengguna yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin Dashboard
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
        Route::resource('admin/pasiens', AdminPasienController::class)->names('admin.pasiens');
        Route::resource('admin/psikologs', AdminPsikologController::class)->names('admin.psikologs');
        Route::resource('admin/jadwal_psikologs', AdminJadwalPsikologController::class)->names('admin.jadwal_psikologs');
        Route::resource('admin/users', AdminUserController::class)->names('admin.users');
        Route::resource('admin/konsultasis', AdminKonsultasiController::class)->names('admin.konsultasis');
        Route::resource('admin/ratings', AdminRatingController::class)->names('admin.ratings');
        Route::resource('admin/payments', AdminPaymentController::class)->names('admin.payments');
    });

    // Psikolog Dashboard
    Route::middleware('role:psikolog')->group(function () {
        Route::get('/psikolog/dashboard', [DashboardController::class, 'psikologDashboard'])->name('psikolog.dashboard');
        Route::get('psikolog/pasien/', [PsikologController::class, 'show'])->name('psikolog.pasien');
    });

    // Pasien Dashboard
    Route::middleware('role:pasien')->group(function (){
        Route::get('/pasien/dashboard', [DashboardController::class, 'pasienDashboard'])->name('pasien.dashboard');
        Route::resource('konsul', KonsultasiController::class);
        Route::resource('payment', PaymentController::class);
        Route::resource('jurnal', JurnalController::class);
        Route::get('/jadwal_konsul', [JadwalKonsulController::class, 'index']);
        Route::get('/tambah_jurnal', [Tambah_Jurnal_Controller::class, 'index']);
        Route::get('/tentang', [AboutController::class, 'index']);
        Route::get('/psikolog/{id}', [PsikologController::class, 'show'])->name('psikolog.show');
    });
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

require __DIR__.'/auth.php';