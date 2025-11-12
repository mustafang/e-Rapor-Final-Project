<?php

namespace App\Http\Controllers;

use App\Models\Sertifikat;
use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class SertifikatController extends Controller
{
    public function index()
    {
        $sertifikats = Sertifikat::with(['siswa', 'kelas'])->get();
        return view('admin.sertifikat.index', compact('sertifikats'));
    }

    public function create()
    {
        $siswas = Siswa::all();
        $kelas = Kelas::all();
        return view('admin.sertifikat.create', compact('siswas', 'kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_siswa' => 'required|exists:siswas,id_siswa',
            'id_kelas' => 'required|exists:kelas,id_kelas',
            'nama'     => 'required|string|max:50',
        ]);

        Sertifikat::create($request->all());

        return redirect()->route('sertifikats.index')->with('success', 'Sertifikat berhasil dibuat.');
    }

    public function download($id)
    {
        $sertifikat = Sertifikat::with(['siswa', 'kelas'])->findOrFail($id);
        $pdf = Pdf::loadView('admin.sertifikat.pdf', compact('sertifikat'));
        return $pdf->download('sertifikat_' . $sertifikat->siswa->nama . '.pdf');
    }
}
