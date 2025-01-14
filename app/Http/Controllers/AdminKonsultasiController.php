<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use App\Models\Psikolog;
use App\Models\Pasien;
use App\Http\Requests\KonsultasiRequest;
use Illuminate\Http\Request;

class AdminKonsultasiController extends Controller
{
    public function index()
    {
        $konsultasis = Konsultasi::with(['psikolog', 'pasien'])->get();
        return view('admin.konsultasis.index', compact('konsultasis'));
    }

    public function create()
    {
        $psikologs = Psikolog::all();
        $pasiens = Pasien::all();
        return view('admin.konsultasis.create', compact('psikologs', 'pasiens'));
    }

    public function store(KonsultasiRequest $request)
    {
        $validated = $request->validated();
        Konsultasi::create($validated);

        return redirect()->route('admin.konsultasis.index')
            ->with('success', 'Konsultasi created successfully.');
    }

    public function edit(Konsultasi $konsultasi)
    {
        $psikologs = Psikolog::all();
        $pasiens = Pasien::all();
        return view('admin.konsultasis.edit', compact('konsultasi', 'psikologs', 'pasiens'));
    }

    public function update(KonsultasiRequest $request, Konsultasi $konsultasi)
    {
        $validated = $request->validated();
        $konsultasi->update($validated);

        return redirect()->route('admin.konsultasis.index')
            ->with('success', 'Konsultasi updated successfully.');
    }

    public function destroy(Konsultasi $konsultasi)
    {
        $konsultasi->delete();

        return redirect()->route('admin.konsultasis.index')
            ->with('success', 'Konsultasi deleted successfully.');
    }
}
