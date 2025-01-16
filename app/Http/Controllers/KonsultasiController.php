<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Psikolog;
use App\Models\Konsultasi;
use App\Models\Payment;
use App\Models\Pasien;
use Illuminate\Support\Facades\Auth;
use PhpParser\Node\Expr\New_;

class KonsultasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $psikolog = Psikolog::all();
        return view('pasien.konsul', compact('psikolog'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $konsultasi = new Konsultasi();
        $konsultasi->tanggal_konsultasi = $request->tanggal_konsultasi;
        $konsultasi->keluhan_awal = $request->keluhan_awal;
        $konsultasi->durasi = $request->durasi;
        $konsultasi->id_pasien = $request->id_pasien;
        $konsultasi->id_psikolog = $request->id_psikolog;

        $konsultasi->save();

        $payment = Payment::all(); 
        $metode_pembayaran = ['cash', 'transfer'];
        $pasien = Pasien::where('id_user', Auth::user()->id)->firstOrFail();
        $psikolog = Psikolog::where('id_user', Auth::user()->id)->firstOrFail();
        $konsultasi = Konsultasi::where('id_pasien', $pasien->id)
                               ->latest()
                               ->firstOrFail();

        return view('pasien.payment', compact('payment', 'metode_pembayaran', 'pasien', 'konsultasi', 'psikolog'));

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $psikolog = Psikolog::with('user')->findOrFail($id);
        return view('psikolog.dashboard', compact('psikolog'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
