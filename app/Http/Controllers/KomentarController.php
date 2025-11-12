<?php

namespace App\Http\Controllers;

use App\Models\Komentar;
use Illuminate\Http\Request;

class KomentarController extends Controller
{
    // Tampilkan semua komentar
    public function index()
    {
        $komentars = Komentar::latest()->get();
        return view('komentar.index', compact('komentars'));
    }

    // Simpan komentar dari publik
    public function store(Request $request)
    {
        $request->validate([
            'nama'  => 'required|string|max:100',
            'pesan' => 'required|string|max:1000',
        ]);

        Komentar::create($request->only('nama', 'pesan'));

        return redirect()->route('komentars.index')->with('success', 'Komentar berhasil dikirim.');
    }

    // Admin melihat komentar di backend
    public function adminIndex()
    {
        $komentars = Komentar::latest()->get();
        return view('admin.komentar.index', compact('komentars'));
    }

    // Admin memberi balasan
    public function reply(Request $request, $id)
    {
        $request->validate([
            'balasan' => 'required|string|max:1000',
        ]);

        $komentar = Komentar::findOrFail($id);
        $komentar->balasan = $request->balasan;
        $komentar->save();

        return redirect()->back()->with('success', 'Balasan berhasil dikirim.');
    }
}
