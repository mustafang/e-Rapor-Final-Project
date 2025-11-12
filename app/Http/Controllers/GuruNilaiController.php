<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class GuruNilaiController extends Controller
{
    
    public function index(Request $request)
    {
        $student = null;

        if ($request->filled('nama')) {
            // Cari berdasarkan nama siswa
            $student = Siswa::with(['nilais.penilaian', 'kelas'])
                            ->where('nama', $request->nama)
                            ->first();
        }

        return view('teacher.nilai.index', compact('student'));
    }
    
}
