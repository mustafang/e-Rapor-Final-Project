<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WaliMurid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class WaliController extends Controller
{
    // Tampilkan semua wali murid
    public function index()
    {
        $data = WaliMurid::with('siswa')->get();
        return view('admin.wali.index', compact('data'));
    }

    // Tampilkan form tambah wali murid
    public function create()
    {
        return view('admin.wali.create');
    }

    // Simpan data wali murid baru
    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:50',
            'email'    => 'required|email|unique:wali_murids,email',
            'password' => 'required|string|min:6',
            'no_hp'    => 'nullable|string|max:20',
            'alamat'   => 'nullable|string',
        ]);

        WaliMurid::create([
            'nama'     => $request->nama,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'no_hp'    => $request->no_hp,
            'alamat'   => $request->alamat,
        ]);

        return redirect()->route('admin.wali.index')->with('success', 'Wali murid berhasil ditambahkan.');
    }

    // Tampilkan form edit wali murid
    public function edit($id)
    {
        $wali = WaliMurid::findOrFail($id);
        return view('admin.wali.edit', compact('wali'));
    }

    // Simpan perubahan data wali
    public function update(Request $request, $id)
    {
        $wali = WaliMurid::findOrFail($id);

        $request->validate([
            'nama'     => 'required|string|max:50',
            'email'    => 'required|email|unique:wali_murids,email,' . $wali->id_walimurid . ',id_walimurid',
            'password' => 'nullable|string|min:6', // optional update
            'no_hp'    => 'nullable|string|max:20',
            'alamat'   => 'nullable|string',
        ]);

        $data = [
            'nama'   => $request->nama,
            'email'  => $request->email,
            'no_hp'  => $request->no_hp,
            'alamat' => $request->alamat,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $wali->update($data);

        return redirect()->route('admin.wali.index')->with('success', 'Wali murid berhasil diperbarui.');
    }

    // Hapus wali murid
    public function destroy($id)
    {
        $wali = WaliMurid::findOrFail($id);
        $wali->delete();

        return redirect()->route('admin.wali.index')->with('success', 'Wali murid berhasil dihapus.');
    }
}
