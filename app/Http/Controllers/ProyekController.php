<?php

namespace App\Http\Controllers;

use App\Models\Proyek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProyekController extends Controller
{
    public function index()
    {
        $proyeks = Proyek::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('proyek.index', compact('proyeks'));
    }

    public function create()
    {
        return view('proyek.create');
    }

    public function store(Request $request)
    {
        // PERBAIKAN: Ganti 'text' menjadi 'string'
        $validated = $request->validate([
            'name_proyek' => 'required|string|max:100',
            'jenis_proyek' => 'required|string|max:100',
            'teknologi' => 'required|string|max:100',
            'deskripsi' => 'required|string',  // ← INI YANG SALAH, harus 'string' bukan 'text'
            'status_proyek' => 'required|string|max:50',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $validated['user_id'] = Auth::id();

        Proyek::create($validated);

        return redirect()->route('proyek.index')
            ->with('success', 'Proyek berhasil ditambahkan!');
    }

    public function show(Proyek $proyek)
    {
        if ($proyek->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return view('proyek.show', compact('proyek'));
    }

    public function edit(Proyek $proyek)
    {
        if ($proyek->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return view('proyek.edit', compact('proyek'));
    }

    public function update(Request $request, Proyek $proyek)
    {
        if ($proyek->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        // PERBAIKAN: Ganti 'text' menjadi 'string'
        $validated = $request->validate([
            'name_proyek' => 'required|string|max:100',
            'jenis_proyek' => 'required|string|max:100',
            'teknologi' => 'required|string|max:100',
            'deskripsi' => 'required|string',  // ← INI YANG SALAH, harus 'string' bukan 'text'
            'status_proyek' => 'required|string|max:50',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $proyek->update($validated);

        return redirect()->route('proyek.index')
            ->with('success', 'Proyek berhasil diupdate!');
    }

    public function destroy(Proyek $proyek)
    {
        if ($proyek->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $proyek->delete();

        return redirect()->route('proyek.index')
            ->with('success', 'Proyek berhasil dihapus!');
    }
}