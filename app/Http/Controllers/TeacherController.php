<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::with('kelas')->get();
        return view('admin.teacher.index', compact('teachers'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        return view('admin.teacher.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:50',
            'email'    => 'required|email|unique:users,email', // validasi di tabel users
            'password' => 'required|string|min:6',
            'id_kelas' => 'nullable|exists:kelas,id_kelas',
        ]);

        // 🔐 Simpan ke tabel users (buat akun login)
        $user = User::create([
            'name'     => $request->nama,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'teacher',
        ]);

        // 🧑‍🏫 Simpan ke tabel teachers (profil guru)
        Teacher::create([
            'nama'     => $request->nama,
            'email'    => $request->email,
            'password' => Hash::make($request->password), // bisa disimpan juga kalau perlu
            'id_kelas' => $request->id_kelas,
            'user_id'  => $user->id, // ⬅️ penting agar bisa dipakai Auth
        ]);

        return redirect()->route('teachers.index')->with('success', 'Guru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $teacher = Teacher::findOrFail($id);
        $kelas = Kelas::all();
        return view('admin.teacher.edit', compact('teacher', 'kelas'));
    }

    public function update(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);

        $request->validate([
            'nama'     => 'required|string|max:50',
            'email'    => 'required|email|unique:teachers,email,' . $teacher->id_teacher . ',id_teacher',
            'id_kelas' => 'nullable|exists:kelas,id_kelas',
        ]);

        $teacher->update([
            'nama'     => $request->nama,
            'email'    => $request->email,
            'id_kelas' => $request->id_kelas,
        ]);

        return redirect()->route('teachers.index')->with('success', 'Guru berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Teacher::destroy($id);
        return redirect()->route('teachers.index')->with('success', 'Guru berhasil dihapus.');
    }
}
