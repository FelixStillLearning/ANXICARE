<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pasien;

class DashboardController extends Controller
{
    /**
     * Redirect to the appropriate dashboard based on user role.
     */
    public function index()
    {
        $user = auth()->user();

        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'pasien':
                return redirect()->route('pasien.dashboard');
            case 'psikolog':
                return redirect()->route('psikolog.dashboard');
            default:
                return redirect('/home');
        }
    }

    /**
     * Display the admin dashboard.
     */
    public function adminDashboard()
    {
        return view('admin.dashboard');
    }

    /**
     * Display the pasien dashboard.
     */
    public function pasienDashboard()
    {
        return view('pasien.dashboard');
    }

    /**
     * Display the psikolog dashboard.
     */
    public function psikologDashboard()
    {
        $totalpasien = Pasien::count();
        dd ($totalpasien);
        return view('psikolog.dashboard', compact('totalpasien'));
    }
}