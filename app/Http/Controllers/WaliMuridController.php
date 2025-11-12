<?php

namespace App\Http\Controllers;

use App\Models\WaliMurid;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class WaliMuridController extends Controller
{
    // ✅ Tampilkan semua wali murid dengan relasi siswa
    public function index()
    {
        $walis = WaliMurid::with('siswa')->get();
        return view('admin.wali.index', compact('walis'));
    }

    // ✅ Form tambah wali murid
    public function create()
    {
        $siswas = Siswa::doesntHave('walimurid')->get(); // hanya siswa yang belum punya wali
        return view('admin.wali.create', compact('siswas'));
    }

    // ✅ Simpan wali murid baru
    public function store(Request $request)
    {
        $request->validate([
            'id_siswa' => 'required|unique:wali_murids,id_siswa',
            'nama'     => 'required|string|max:50',
            'email'    => 'required|email|unique:wali_murids,email',
            'password' => 'required|string|min:6',
        ]);

        WaliMurid::create([
            'id_siswa' => $request->id_siswa,
            'nama'     => $request->nama,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.wali.index')->with('success', 'Wali murid berhasil ditambahkan.');
    }

    // ✅ Form edit wali
    public function edit($id)
    {
        $wali = WaliMurid::findOrFail($id);
        $siswas = Siswa::all();
        return view('admin.wali.edit', compact('wali', 'siswas'));
    }

    // ✅ Update wali
    public function update(Request $request, $id)
    {
        $wali = WaliMurid::findOrFail($id);

        $request->validate([
            'id_siswa' => 'required|unique:wali_murids,id_siswa,' . $id . ',id_walimurid',
            'nama'     => 'required|string|max:50',
            'email'    => 'required|email|unique:wali_murids,email,' . $id . ',id_walimurid',
        ]);

        $wali->update([
            'id_siswa' => $request->id_siswa,
            'nama'     => $request->nama,
            'email'    => $request->email,
        ]);

        return redirect()->route('admin.wali.index')->with('success', 'Wali murid berhasil diperbarui.');
    }

    // ✅ Hapus wali
    public function destroy($id)
    {
        WaliMurid::destroy($id);
        return redirect()->route('admin.wali.index')->with('success', 'Wali murid berhasil dihapus.');
    }
}
