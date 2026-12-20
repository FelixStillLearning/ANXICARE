<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Psikolog;
use App\Models\Pasien;
use Illuminate\Support\Facades\Auth;

class PsikologController extends Controller
{
    public function index(){
        return view('psikolog.dashboard');
    }

    public function show($id)
    {
        $psikolog = Psikolog::with('user')->findOrFail($id);
        $pasien = Pasien::where('id_user', Auth::user()->id)->firstOrFail();
        return view('psikolog.dashboard', compact('psikolog', 'pasien'));
    }
}
