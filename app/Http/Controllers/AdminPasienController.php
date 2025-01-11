<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Http\Requests\PasienRequest;
use Illuminate\Http\Request;

class AdminPasienController extends Controller
{
    public function index()
    {
        $pasiens = Pasien::all();
        return view('admin.pasiens.index', compact('pasiens'));
    }

    public function create()
    {
        return view('admin.pasiens.create');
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
        return view('admin.pasiens.edit', compact('pasien'));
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