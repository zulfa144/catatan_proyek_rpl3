<?php

namespace App\Http\Controllers;

use App\Models\Proyek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;  // ← INI HARUS ADA!

class ReportController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $proyeks = Proyek::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('laporan.index', compact('proyeks', 'user'));
    }

    public function print()
    {
        $user = Auth::user();
        
        $proyeks = Proyek::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('laporan.print', compact('proyeks', 'user'));
    }
}