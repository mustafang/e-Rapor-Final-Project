<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\WaliMurid;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::with('kelas', 'wali')->get();
        return view('admin.siswa.index', compact('siswas'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        $walis = WaliMurid::all(); // ✅ Ambil dari model WaliMurid

        return view('admin.siswa.create', compact('kelas', 'walis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'           => 'required|string|max:50',
            'temlahir'       => 'nullable|string|max:50',
            'tanglahir'      => 'nullable|date',
            'jenis_kelamin'  => 'nullable|in:L,P',
            'id_kelas'       => 'required|exists:kelas,id_kelas',
            'wali_id'        => 'nullable|exists:wali_murids,id_walimurid', // ✅ Fix validasi
        ]);

        Siswa::create([
            'nama'           => $request->nama,
            'temlahir'       => $request->temlahir,
            'tanglahir'      => $request->tanglahir,
            'jenis_kelamin'  => $request->jenis_kelamin,
            'id_kelas'       => $request->id_kelas,
            'wali_id'        => $request->wali_id,
        ]);

        return redirect()->route('siswas.index')->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        $kelas = Kelas::all();
        $walis = WaliMurid::all(); // ✅ Ambil dari model WaliMurid

        return view('admin.siswa.edit', compact('siswa', 'kelas', 'walis'));
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'nama'           => 'required|string|max:50',
            'temlahir'       => 'nullable|string|max:50',
            'tanglahir'      => 'nullable|date',
            'jenis_kelamin'  => 'nullable|in:L,P',
            'id_kelas'       => 'required|exists:kelas,id_kelas',
            'wali_id'        => 'nullable|exists:wali_murids,id_walimurid', // ✅ Fix validasi
        ]);

        $siswa->update([
            'nama'           => $request->nama,
            'temlahir'       => $request->temlahir,
            'tanglahir'      => $request->tanglahir,
            'jenis_kelamin'  => $request->jenis_kelamin,
            'id_kelas'       => $request->id_kelas,
            'wali_id'        => $request->wali_id,
        ]);

        return redirect()->route('siswas.index')->with('success', 'Siswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Siswa::destroy($id);
        return redirect()->route('siswas.index')->with('success', 'Siswa berhasil dihapus.');
    }
}
