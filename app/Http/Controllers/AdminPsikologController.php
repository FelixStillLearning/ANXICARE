<?php

namespace App\Http\Controllers;

use App\Models\Psikolog;
use App\Models\User;
use App\Http\Requests\PsikologRequest;
use Illuminate\Http\Request;

class AdminPsikologController extends Controller
{
    public function index()
    {
        $psikologs = Psikolog::with('user')->get();
        return view('admin.psikologs.index', compact('psikologs'));
    }

    public function create()
    {
        // Ambil semua ID user yang sudah digunakan di tabel `psikologs`
        $usedIds = Psikolog::pluck('id_user');

        // Filter users dengan role 'psikolog' yang belum digunakan
        $users = User::where('role', 'psikolog')
                    ->whereNotIn('id', $usedIds)
                    ->get();

        return view('admin.psikologs.create', compact('users'));
    }

    public function show()
    {
        //
    }

    public function store(PsikologRequest $request)
    {
        $validated = $request->validated();
        Psikolog::create($validated);

        return redirect()->route('admin.psikologs.index')->with('success', 'Psikolog created successfully.');
    }

    public function edit(Psikolog $psikolog)
    {
                // Ambil semua ID user yang sudah digunakan di tabel `pasiens`, kecuali ID user yang sedang di-edit
                $usedIds = Psikolog::where('id', '!=', $psikolog->id)->pluck('id_user');

                // Filter users dengan role 'pasien' yang belum digunakan, atau user yang sedang di-edit
                $users = User::where('role', 'psikolog')
                            ->whereNotIn('id', $usedIds)
                            ->orWhere('id', $psikolog->user_id)
                            ->get();
        
            return view('admin.psikologs.edit', compact('psikolog', 'users'));
    }

    public function update(PsikologRequest $request, Psikolog $psikolog)
    {
        $validated = $request->validated();

        try {
            $psikolog->update($validated);
            return redirect()->route('admin.psikologs.index')->with('success', 'Psikolog updated successfully.');
        } catch (\Exception $e) {
            \Log::error('Error updating psikolog: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengupdate psikolog');
        }
    }

    public function destroy(Psikolog $psikolog)
    {
        try {
            $psikolog->delete();
            return redirect()->route('admin.psikologs.index')->with('success', 'Psikolog deleted successfully.');
        } catch (\Exception $e) {
            \Log::error('Error deleting psikolog: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menghapus psikolog');
        }
    }
}
