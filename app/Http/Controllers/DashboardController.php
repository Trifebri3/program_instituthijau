<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function index()
    {
        $user = auth()->user();

        // 1. Cek jika dia Super Admin
        if ($user->hasRole('Super Admin')) {
            return view('superadmin.dashboard');
        }

        // 2. Cek jika dia Admin Program
        if ($user->hasRole('Admin Program')) {
            return view('adminprogram.dashboard');
        }

        // 3. Cek jika dia Reviewer (opsional, jika Anda ingin view khusus reviewer nanti)
        if ($user->hasRole('Reviewer')) {
            // Untuk sementara kita arahkan ke view admin program atau view khusus reviewer
            return view('audit.dashboard');
        }

        // 4. Default / Fallback: Lemparkan ke view Peserta Biasa
        return view('pesertabiasa.dashboard');
    }
}
