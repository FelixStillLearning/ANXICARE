<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use App\Models\Payment;
use Illuminate\Http\Request;
use App\Models\Pasien;
use App\Models\Psikolog;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $payment = Payment::all();
        $metode_pembayaran = ['cash', 'transfer'];
        $pasien = Pasien::where('id_user', Auth::user()->id)->firstOrFail();
        

        $konsultasi = Konsultasi::where('id_pasien', $pasien->id)
                               ->latest()
                               ->firstOrFail();
        
        $psikolog = Psikolog::findOrFail($konsultasi->id_psikolog);

        return view('pasien.payment', compact('payment', 'metode_pembayaran', 'pasien', 'konsultasi', 'psikolog'));
        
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
        $payment = new Payment();
        $payment->metode_pembayaran = $request->metode_pembayaran;
        $payment->jumlah_bayar = $request->jumlah_bayar;
        $payment->status_bayar = 'sukses';
        $payment->id_konsultasi = $request->id_konsultasi;

        $payment->save();

        return view('pasien.verif_bayar')->with('success', 'Pembayaran Berhasil.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $payment = Payment::all();
        $metode_pembayaran = ['cash', 'transfer']; 
        $pasien = Pasien::where('id_user', Auth::user()->id)->firstOrFail();

        $konsultasi = Konsultasi::findOrFail($id); // Get the specific consultation
        $psikolog = Psikolog::findOrFail($konsultasi->id_psikolog);
    
        return view('pasien.payment', compact('payment', 'metode_pembayaran', 'pasien', 'konsultasi', 'psikolog'));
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
