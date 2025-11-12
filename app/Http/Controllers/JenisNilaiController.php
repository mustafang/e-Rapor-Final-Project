<?php

namespace App\Http\Controllers;

use App\Models\JenisNilai;
use App\Models\Siswa;
use Illuminate\Http\Request;

class JenisNilaiController extends Controller
{
    public function index()
    {
        $jenisNilais = JenisNilai::with('siswa')->get();
        return view('admin.nilai_jenis.index', compact('jenisNilais'));
    }

    public function create()
    {
        $jenisNilais = JenisNilai::with('siswa')->get();
        $siswas = Siswa::all();
        return view('admin.nilai_jenis.create', compact('jenisNilais', 'siswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_siswa'   => 'required|exists:siswas,id_siswa',
            'tipe'       => 'required|string|max:50',
            'keterangan' => 'nullable|string|max:100',
            'bobot'      => 'required|numeric|min:0|max:100',
        ]);

        JenisNilai::create($request->all());

        return redirect()->route('jenis_nilais.index')->with('success', 'Jenis nilai berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $jenisNilai = JenisNilai::findOrFail($id);
        $siswas = Siswa::all();
        return view('admin.nilai_jenis.edit', compact('jenisNilai', 'siswas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_siswa'   => 'required|exists:siswas,id_siswa',
            'tipe'       => 'required|string|max:50',
            'keterangan' => 'nullable|string|max:100',
            'bobot'      => 'required|numeric|min:0|max:100',
        ]);

        $jenisNilai = JenisNilai::findOrFail($id);
        $jenisNilai->update($request->all());

        return redirect()->route('jenis_nilais.index')->with('success', 'Jenis nilai berhasil diperbarui.');
    }

    public function destroy($id)
    {
        JenisNilai::destroy($id);
        return redirect()->route('jenis_nilais.index')->with('success', 'Jenis nilai berhasil dihapus.');
    }
}
