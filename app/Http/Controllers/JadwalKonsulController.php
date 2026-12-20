<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use App\Models\Pasien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JadwalKonsulController extends Controller
{
    public function index(){
        $user = Auth::user();

        if ($user->role === 'pasien') {
            // Ambil data pasien berdasarkan pengguna yang login
            $pasien = Pasien::where('id_user', $user->id)->firstOrFail();

            // Ambil data konsultasi terkait pasien
            $konsultasi = Konsultasi::where('id_pasien', $pasien->id)->get();
        } elseif ($user->role === 'psikolog') {
            // Untuk psikolog, ambil semua data konsultasi dengan pasien terkait
            $konsultasi = Konsultasi::with('pasien')->where('id_psikolog', $user->id)->get();
            $pasien = null; // Tidak relevan untuk psikolog
        } else {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return view('pasien.jadwal_konsul', compact('konsultasi', 'pasien', 'user'));
    }
}
