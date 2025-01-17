<?php

namespace App\Http\Controllers;

use App\Models\JadwalPsikolog;
use App\Models\Psikolog;
use App\Http\Requests\JadwalPsikologRequest;
use Illuminate\Http\Request;

class AdminJadwalPsikologController extends Controller
{
    public function index()
    {
        // Mengambil semua data jadwal psikolog dengan relasi psikolog
        $jadwal_psikologs = JadwalPsikolog::with('psikolog.user')->get();

        // Mengirim data ke view
        return view('admin.jadwal_psikologs.index', compact('jadwal_psikologs'));
    }

    public function create()
    {
        $psikologs = Psikolog::with('user')->get();
        return view('admin.jadwal_psikologs.create', compact('psikologs'));
    }

    public function store(JadwalPsikologRequest $request)
    {
        $validated = $request->validated();

        JadwalPsikolog::create($validated);

        return redirect()->route('admin.jadwal_psikologs.index')->with('success', 'Jadwal Psikolog created successfully.');
    }

    public function edit(JadwalPsikolog $jadwalPsikolog)
    {
        $psikologs = Psikolog::with('user')->get();
        return view('admin.jadwal_psikologs.edit', compact('jadwalPsikolog', 'psikologs'));
    }

    public function update(Request $request, JadwalPsikolog $jadwalPsikolog)
    {

        $validated = $request->validate([
            'id_psikolog' => 'required|exists:psikologs,id',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'kuota' => 'required|numeric'
        ]);

        try {
            $jadwalPsikolog->update($validated);
            return redirect()->route('admin.jadwal_psikologs.index')
                ->with('success', 'Jadwal psikolog berhasil diupdate');
        } catch (\Exception $e) {
            \Log::error('Error updating jadwal psikolog: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengupdate jadwal');
        }
    }

    public function destroy(JadwalPsikolog $jadwalPsikolog)
    {
        $jadwalPsikolog->delete();

        return redirect()->route('admin.jadwal_psikologs.index')->with('success', 'Jadwal Psikolog deleted successfully.');
    }
}