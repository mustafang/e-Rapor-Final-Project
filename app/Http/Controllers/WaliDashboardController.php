<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Sertifikat;
use PDF;

class WaliDashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.wali');
    }

    // ========================
    // 📄 FORM INPUT RAPOR
    // ========================
    public function formDownload()
    {
        return view('dashboard.form-download');
    }

    // ========================
    // 📥 CETAK RAPOR PDF
    // ========================
    public function downloadReport(Request $request)
    {
        $request->validate([
            'nama' => 'required',
        ]);

        $siswa = Siswa::with(['nilais.penilaian', 'kelas'])
                      ->where('nama', $request->nama)
                      ->first();

        if (!$siswa) {
            return back()->with('error', 'Siswa tidak ditemukan.');
        }

        $pdf = PDF::loadView('pdf.rapor', compact('siswa'))
                  ->setPaper('A4', 'portrait');

        return $pdf->download('rapor-' . $siswa->nama . '.pdf');
    }

    // ========================
    // 🏅 FORM INPUT SERTIFIKAT
    // ========================
    public function formSertifikat()
    {
        return view('dashboard.form-sertifikat');
    }

    // ========================
    // 🏅 CETAK SERTIFIKAT PDF
    // ========================
    public function downloadSertifikat(Request $request)
    {
        $request->validate([
            'nama' => 'required',
        ]);

        $sertifikat = Sertifikat::where('nama', $request->nama)
                                ->first();

        if (!$sertifikat) {
            return back()->with('error', 'Sertifikat tidak ditemukan.');
        }

        $pdf = PDF::loadView('pdf.sertifikat', compact('sertifikat'))
                  ->setPaper('A4', 'landscape');

        return $pdf->download('sertifikat-' . $sertifikat->nama . '.pdf');
    }
}
