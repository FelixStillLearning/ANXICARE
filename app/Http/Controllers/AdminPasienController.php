<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\User;
use App\Http\Requests\PasienRequest;
use Illuminate\Http\Request;

class AdminPasienController extends Controller
{
    public function index()
    {
        $pasiens = Pasien::with('user')->get();
        return view('admin.pasiens.index', compact('pasiens'));
    }

    public function create()
    {
        // Ambil semua ID user yang sudah digunakan di tabel `pasiens`
        $usedIds = Pasien::pluck('id_user'); // Ambil kolom `user_id` dari tabel `pasiens`

        // Filter users yang memiliki role 'pasien' dan belum ada di tabel `pasiens`
        $users = User::where('role', 'pasien')
                    ->whereNotIn('id', $usedIds)
                    ->get();

        return view('admin.pasiens.create', compact('users'));

    }

    public function show()
    {
        //
    }

    public function store(PasienRequest $request)
    {
        $validatedData = $request->validated();
        $validatedData['tanggal_lahir'] = $validatedData['tanggal_lahir'] ?? null;
        $validatedData['alamat'] = $validatedData['alamat'] ?? null;
        $validatedData['foto'] = $validatedData['foto'] ?? null;
        $validatedData['riwayat_penyakit'] = $validatedData['riwayat_penyakit'] ?? null;
        $validatedData['tingkat_kecemasan'] = $validatedData['tingkat_kecemasan'] ?? null;
        $validatedData['gejala'] = $validatedData['gejala'] ?? null;
        $validatedData['preferensi_psikolog'] = $validatedData['preferensi_psikolog'] ?? null;
        $validatedData['status_pernikahan'] = $validatedData['status_pernikahan'] ?? null;
        $validatedData['pekerjaan'] = $validatedData['pekerjaan'] ?? null;
        $validatedData['kontak_darurat'] = $validatedData['kontak_darurat'] ?? null;
        $validatedData['catatan_psikolog'] = $validatedData['catatan_psikolog'] ?? null;
        $validatedData['skor_kesehatan_mental'] = $validatedData['skor_kesehatan_mental'] ?? null;
        $validatedData['terakhir_login'] = $validatedData['terakhir_login'] ?? null;
        $validatedData['jumlah_sesi'] = $validatedData['jumlah_sesi'] ?? null;

        Pasien::create($validatedData);
        return redirect()->route('admin.pasiens.index')->with('success', 'Pasien created successfully.');
    }

    public function edit(Pasien $pasien)
    {
            // Ambil semua ID user yang sudah digunakan di tabel `pasiens`, kecuali ID user yang sedang di-edit
        $usedIds = Pasien::where('id', '!=', $pasien->id)->pluck('id_user');

        // Filter users dengan role 'pasien' yang belum digunakan, atau user yang sedang di-edit
        $users = User::where('role', 'pasien')
                    ->whereNotIn('id', $usedIds)
                    ->orWhere('id', $pasien->user_id)
                    ->get();

    return view('admin.pasiens.edit', compact('pasien', 'users'));
    }

    public function update(PasienRequest $request, Pasien $pasien)
    {
        $validatedData = $request->validated();
        $validatedData['tanggal_lahir'] = $validatedData['tanggal_lahir'] ?? null;
        $validatedData['alamat'] = $validatedData['alamat'] ?? null;
        $validatedData['foto'] = $validatedData['foto'] ?? null;
        $validatedData['riwayat_penyakit'] = $validatedData['riwayat_penyakit'] ?? null;
        $validatedData['tingkat_kecemasan'] = $validatedData['tingkat_kecemasan'] ?? null;
        $validatedData['gejala'] = $validatedData['gejala'] ?? null;
        $validatedData['preferensi_psikolog'] = $validatedData['preferensi_psikolog'] ?? null;
        $validatedData['status_pernikahan'] = $validatedData['status_pernikahan'] ?? null;
        $validatedData['pekerjaan'] = $validatedData['pekerjaan'] ?? null;
        $validatedData['kontak_darurat'] = $validatedData['kontak_darurat'] ?? null;
        $validatedData['catatan_psikolog'] = $validatedData['catatan_psikolog'] ?? null;
        $validatedData['skor_kesehatan_mental'] = $validatedData['skor_kesehatan_mental'] ?? null;
        $validatedData['terakhir_login'] = $validatedData['terakhir_login'] ?? null;
        $validatedData['jumlah_sesi'] = $validatedData['jumlah_sesi'] ?? null;

        $pasien->update($validatedData);
        return redirect()->route('admin.pasiens.index')->with('success', 'Pasien updated successfully.');
    }

    public function destroy(Pasien $pasien)
    {
        $pasien->delete();
        return redirect()->route('admin.pasiens.index')->with('success', 'Pasien deleted successfully.');
    }
}
