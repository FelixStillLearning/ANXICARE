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
        Pasien::create($request->validated());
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
        $pasien->update($request->validated());
        return redirect()->route('admin.pasiens.index')->with('success', 'Pasien updated successfully.');
    }

    public function destroy(Pasien $pasien)
    {
        $pasien->delete();
        return redirect()->route('admin.pasiens.index')->with('success', 'Pasien deleted successfully.');
    }
}