<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Psikolog;

class PsikologController extends Controller
{
    public function index(){
        return view('psikolog.dashboard');
    }

    public function show($id)
    {
        $psikolog = Psikolog::with('user')->findOrFail($id);
        return view('psikolog.dashboard', compact('psikolog'));
    }
}
