<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Tambah_Jurnal_Controller extends Controller
{
    public function index()
    {
        return view('pasien.tambah_jurnal');
    }
}