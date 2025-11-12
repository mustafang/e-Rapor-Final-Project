<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Controllers
use App\Http\Controllers\KelasController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\WaliMuridController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\JenisNilaiController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\KomentarController;
use App\Http\Controllers\SertifikatController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Admin\WaliController;
use App\Http\Controllers\WaliNilaiController;
use App\Http\Controllers\GuruSiswaController;
use App\Http\Controllers\WaliDashboardController;
use App\Http\Controllers\TeacherDashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Auth\WaliLoginController;
use App\Http\Controllers\Auth\TeacherLoginController;
use App\Http\Controllers\Auth\AdminLoginController;


// ============================
// 🔐 Login per Role
// ============================
Route::get('/login/wali', [WaliLoginController::class, 'showLoginForm'])->name('wali.login');
Route::post('/login/wali', [WaliLoginController::class, 'login']);
Route::post('/logout/wali', [WaliLoginController::class, 'logout'])->name('wali.logout');

Route::get('/login/teacher', [TeacherLoginController::class, 'showLoginForm'])->name('teacher.login');
Route::post('/login/teacher', [TeacherLoginController::class, 'login']);
Route::post('/logout/teacher', [TeacherLoginController::class, 'logout'])->name('teacher.logout');

Route::get('/login/admin', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/login/admin', [AdminLoginController::class, 'login']);
Route::post('/logout/admin', [AdminLoginController::class, 'logout'])->name('admin.logout');

// ============================
// 🏠 Halaman Awal
// ============================
Route::get('/', function () {
    return view('pilih-login');
});

// ============================
// 🔁 Redirect Role
// ============================
Route::get('/redirect-role', function () {
    if (Auth::guard('admin')->check()) {
        return redirect()->route('admin.dashboard');
    } elseif (Auth::guard('teacher')->check()) {
        return redirect()->route('teacher.dashboard');
    } elseif (Auth::guard('wali')->check()) {
        return redirect()->route('wali.dashboard');
    } else {
        abort(403);
    }
});

// ============================
// 🛡️ Dashboard Role
// ============================
Route::middleware('auth:admin')->get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
Route::middleware('auth:teacher')->get('/teacher/dashboard', [TeacherDashboardController::class, 'index'])->name('teacher.dashboard');
Route::middleware('auth:wali')->get('/wali/dashboard', [WaliDashboardController::class, 'index'])->name('wali.dashboard');

// ============================
// 📦 Admin Routes
// ============================
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('wali', WaliController::class);
    Route::resource('sertifikats', SertifikatController::class);
    Route::get('sertifikats/download/{id}', [SertifikatController::class, 'download'])->name('sertifikats.download');
});

// ============================
// 📦 Teacher Routes
// ============================
Route::middleware(['auth:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/nilai', [NilaiController::class, 'index'])->name('nilai.index');
    Route::get('/nilai/{id_siswa}/input', [NilaiController::class, 'create'])->name('nilai.create');
    Route::post('/nilai', [NilaiController::class, 'store'])->name('nilai.store');
    Route::get('/siswa', [GuruSiswaController::class, 'index'])->name('siswa.index');
});

// ============================
// 📦 Wali Routes
// ============================
Route::middleware(['auth:wali'])->prefix('wali')->name('wali.')->group(function () {
    Route::get('/dashboard', [WaliDashboardController::class, 'index'])->name('dashboard');
    Route::get('/nilai', [WaliNilaiController::class, 'index'])->name('nilai.index');

    // 📥 FORM input ID & Nama siswa (rapor)
    Route::get('/download/report', [WaliDashboardController::class, 'formDownload'])->name('download.form');

    // 📄 Proses generate PDF Rapor
    Route::get('/download/report/cetak', [WaliDashboardController::class, 'downloadReport'])->name('download.rapor');

    // 🏅 FORM input ID & Nama siswa (sertifikat)
    Route::get('/download/sertifikat', [WaliDashboardController::class, 'formSertifikat'])->name('download.sertifikat.form');

    // 🏅 Proses generate PDF Sertifikat
    Route::get('/download/sertifikat/cetak', [WaliDashboardController::class, 'downloadSertifikat'])->name('download.sertifikat.cetak');
});



// ============================
// 📌 Register Routes
// ============================
Route::get('/register/admin', [RegisteredUserController::class, 'createAdmin'])->name('register.admin');
Route::post('/register/admin', [RegisteredUserController::class, 'storeAdmin']);

Route::get('/register/teacher', [RegisteredUserController::class, 'createTeacher'])->name('register.teacher');
Route::post('/register/teacher', [RegisteredUserController::class, 'storeTeacher']);

Route::get('/register/wali', [RegisteredUserController::class, 'createWali'])->name('register.wali');
Route::post('/register/wali', [RegisteredUserController::class, 'storeWali']);

// ============================
// 📦 Resource CRUD Global
// ============================
Route::resource('kelas', KelasController::class);
Route::resource('teachers', TeacherController::class);
Route::resource('siswas', SiswaController::class);
Route::resource('wali_murids', WaliMuridController::class);
Route::resource('programs', ProgramController::class);
Route::resource('jenis_nilais', JenisNilaiController::class);
Route::resource('komentars', KomentarController::class);
Route::resource('sertifikats', SertifikatController::class);

// ============================
// 👤 Profile
// ============================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ============================
// 📎 Laravel Auth Default
// ============================
require __DIR__.'/auth.php';
