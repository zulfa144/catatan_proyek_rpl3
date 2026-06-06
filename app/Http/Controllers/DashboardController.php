<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;  // ← INI HARUS ADA!
use App\Models\Proyek;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Hitung total proyek
        $totalProyek = Proyek::where('user_id', $user->id)->count();
        
        // Hitung proyek berdasarkan status
        $proyekPerencanaan = Proyek::where('user_id', $user->id)
            ->where('status_proyek', 'Perencanaan')->count();
        
        $proyekProses = Proyek::where('user_id', $user->id)
            ->where('status_proyek', 'Proses')->count();
        
        $proyekRevisi = Proyek::where('user_id', $user->id)
            ->where('status_proyek', 'Revisi')->count();
        
        $proyekSelesai = Proyek::where('user_id', $user->id)
            ->where('status_proyek', 'Selesai')->count();
        
        // Ambil 5 proyek terbaru
        $proyekTerbaru = Proyek::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalProyek',
            'proyekPerencanaan',
            'proyekProses',
            'proyekRevisi',
            'proyekSelesai',
            'proyekTerbaru'
        ));
    }
}