<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\JenisNilai;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NilaiController extends Controller
{
    /**
     * Tampilkan daftar siswa.
     */
    public function index()
    {
        $students = Siswa::all(); // nanti bisa di-filter per guru
        return view('teacher.nilai.index', compact('students'));
    }

    /**
     * Tampilkan form input nilai untuk satu siswa.
     */
    public function create($id_siswa)
    {
        $student = Siswa::where('id_siswa', $id_siswa)->firstOrFail();
        $penilaians = JenisNilai::all(); // asumsi global jenis nilai
        return view('teacher.nilai.create', compact('student', 'penilaians'));
    }

    /**
     * Simpan nilai siswa.
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:siswas,id_siswa',
            'nilai'      => 'required|array',
            'nilai.*'    => 'required|string|in:A+,A,B+,B',
            'feedback'   => 'nullable|string', // Satu feedback untuk seluruh penilaian
        ]);

        // ✅ Ambil id_teacher berdasarkan user login
        $teacher = Teacher::where('user_id', Auth::id())->first();
        if (!$teacher) {
            return back()->withErrors(['error' => 'Guru tidak ditemukan.']);
        }

        // Simpan setiap nilai
        foreach ($request->nilai as $id_jenis => $value) {
            Nilai::updateOrCreate(
                [
                    'id_siswa'      => $request->student_id,
                    'id_jenisnilai' => $id_jenis,
                    'id_teacher'    => $teacher->id_teacher,
                ],
                [
                    'nilai' => $value,
                ]
            );
        }

        // ✅ Simpan feedback secara terpisah
        Nilai::updateOrCreate(
            [
                'id_siswa'   => $request->student_id,
                'id_teacher' => $teacher->id_teacher,
            ],
            [
                'feedback' => $request->feedback, // Feedback tunggal
            ]
        );

        return redirect()->route('teacher.nilai.index')->with('success', 'Nilai berhasil disimpan.');
    }
}