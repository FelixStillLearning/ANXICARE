<?php

namespace App\Http\Controllers;

use App\Models\Jurnal;
use Illuminate\Http\Request;

class JurnalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jurnal = Jurnal::all();
        return view('pasien.jurnal', compact('jurnal'));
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
        $request->validate([
            'judul' => 'required|max:255',
            'tingkat_mood' => 'required|numeric|min:1|max:10',
            'catatan' => 'required'
        ]);

        $journal = new Jurnal();
        $journal->id_pasien = auth()->id(); // sesuaikan dengan sistem autentikasi Anda
        $journal->judul = $request->judul;
        $journal->tingkat_mood = $request->tingkat_mood;
        $journal->catatan = $request->catatan;
        $journal->tanggal = now();
        $journal->save();

        $jurnal = Jurnal::all();

        return view('pasien.jurnal', compact('jurnal'))->with('success', 'Journal berhasil disimpan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Jurnal $jurnal)
    {
        return view('pasien.edit_jurnal', compact('jurnal'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Jurnal $jurnal)
    {
        $request->validate([
            'judul' => 'required',
            'tingkat_mood' => 'required|numeric|min:1|max:10',
            'catatan' => 'required'
        ]);
    
        $jurnal->update([
            'judul' => $request->judul,
            'tingkat_mood' => $request->tingkat_mood,
            'catatan' => $request->catatan,
            'tanggal' => now()
        ]);
    
        return redirect()->route('jurnal.index')->with('success', 'Jurnal berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Jurnal $jurnal)
    {
        $jurnal->delete();

        return redirect()->route('jurnal.index')->with('success', 'Jurnal berhasil dihapus!');
    }
}