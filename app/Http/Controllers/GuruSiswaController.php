<?php

namespace App\Http\Controllers;

use App\Models\Siswa;

class GuruSiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::all(); // nanti bisa di-filter berdasarkan guru
        return view('teacher.siswa.index', compact('siswas'));
    }
}
